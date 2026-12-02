document.addEventListener("DOMContentLoaded", () => {
    const { root, pages } = solidStorefront;
    const adminUrl = `${root}admin/index.php`;
    let header = document.querySelector(".header");

    if (!header) {
        if (!document.querySelector('link[href*="font-awesome"]')) {
            const icons = document.createElement("link");
            icons.rel = "stylesheet";
            icons.href = "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css";
            document.head.append(icons);
        }

        header = document.createElement("header");
        header.className = "header";
        header.innerHTML = `
            <div class="container">
                <a href="${pages.index}" class="logo"><span>SØLID</span></a>
                <nav class="menu">
                    <a href="${pages.index}">Home</a>
                    <a href="${pages.shop}">Shop</a>
                    <a href="${pages.collections}">Coleções</a>
                    <a href="${pages.about}">Sobre</a>
                    <a href="${pages.contact}">Contato</a>
                </nav>
                <div class="actions">
                    <a href="${pages.wishlist}" aria-label="Favoritos"><i class="fa-regular fa-heart"></i></a>
                    <a href="${pages.cart}" aria-label="Carrinho"><i class="fa-solid fa-bag-shopping"></i></a>
                    <a href="${pages.login}" data-account-link aria-label="Entrar"><i class="fa-regular fa-user"></i></a>
                </div>
            </div>`;
        document.body.prepend(header);
    }

    const menu = header.querySelector(".menu");
    const actions = header.querySelector(".actions");

    function legacyPageUrl(link) {
        const href = link.getAttribute("href");
        const parts = href?.match(/^([^?#]+)([?#].*)?$/);
        if (!parts) return;
        const [, path, suffix = ""] = parts;
        const localPath = path.startsWith(root) ? path.slice(root.length) : path.replace(/^(?:\.{1,2}\/)+/, "");
        const page = localPath.match(/^(?:pages\/)?([a-z]+)(?:\.(?:html|php))?$/i)?.[1].toLowerCase();
        const destination = pages[page];
        if (typeof destination === "string") return `${destination}${suffix}`;
    }

    header.querySelectorAll('a[href]').forEach(link => {
        const href = legacyPageUrl(link);
        if (href) link.setAttribute("href", href);
    });

    // Protege também links criados dinamicamente por carrinho, favoritos e checkout.
    document.addEventListener("click", event => {
        if (event.defaultPrevented || event.button || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const link = event.target.closest("a[href]");
        if (!link || link.target === "_blank") return;
        const correctUrl = legacyPageUrl(link);
        if (correctUrl && link.href !== new URL(correctUrl, window.location.origin).href) {
            event.preventDefault();
            window.location.assign(correctUrl);
        }
    });

    const accountLink = actions?.querySelector('[data-account-link]') || actions?.children[2];
    if (accountLink) {
        accountLink.dataset.accountLink = '';
        accountLink.href = `${pages.login}?next=account`;
    }

    try {
        const account = JSON.parse(localStorage.getItem("solid-account"));
        const isLoggedIn = localStorage.getItem("solid-session") === "active" && account;

        if (isLoggedIn && accountLink) {
            accountLink.href = pages.profile;
            accountLink.setAttribute("aria-label", "Minha conta");
            if (account.isAdmin && menu && !menu.querySelector('[data-admin-link]')) {
                const adminLink = document.createElement('a');
                adminLink.href = adminUrl;
                adminLink.textContent = 'Admin';
                adminLink.dataset.adminLink = '';
                menu.append(adminLink);
            }

            if (typeof account.profileImage === "string" && account.profileImage.startsWith("data:image/")) {
                accountLink.classList.add("account-avatar-link");
                accountLink.innerHTML = `<img src="${account.profileImage}" alt="Foto de perfil">`;
            }
        }
    } catch {
        // Mantém o link de entrada caso os dados locais estejam indisponíveis.
    }

    if (!menu || !actions || header.querySelector(".menu-toggle")) return;

    const toggle = document.createElement("button");
    toggle.className = "menu-toggle";
    toggle.type = "button";
    toggle.setAttribute("aria-label", "Abrir menu");
    toggle.setAttribute("aria-expanded", "false");
    toggle.innerHTML = "<span></span><span></span><span></span>";
    actions.before(toggle);

    const mobileActions = document.createElement("div");
    mobileActions.className = "mobile-menu-actions";
    const avatarImage = accountLink?.querySelector("img");
    const mobileAccount = avatarImage
        ? `<img class="mobile-account-avatar" src="${avatarImage.src}" alt=""> Minha conta`
        : '<i class="fa-regular fa-user"></i> Minha conta';
    mobileActions.innerHTML = `
        <a href="${actions.children[0]?.getAttribute("href") || pages.wishlist}"><i class="fa-regular fa-heart"></i> Favoritos</a>
        <a href="${actions.children[1]?.getAttribute("href") || pages.cart}"><i class="fa-solid fa-bag-shopping"></i> Carrinho</a>
        <a href="${accountLink?.getAttribute("href") || pages.login}" data-account-link>${mobileAccount}</a>`;
    menu.append(mobileActions);

    // A navegação móvel usa os mesmos destinos do menu principal.
    const mobileNav = document.createElement('nav');
    mobileNav.className = 'mobile-dock';
    mobileNav.id = 'mobile-navigation';
    mobileNav.style.display = 'none';
    mobileNav.setAttribute('aria-label', 'Navegação no celular');
    const dockItems = [
        { page: 'index', label: 'Início', icon: 'fa-house' },
        { page: 'shop', label: 'Loja', icon: 'fa-bag-shopping' },
        { page: 'login', label: 'Minha conta', icon: 'fa-user', account: true },
        { page: 'cart', label: 'Carrinho', icon: 'fa-cart-shopping' },
        { page: 'contact', label: 'Contato', icon: 'fa-envelope' }
    ];
    const currentPath = window.location.pathname.replace(/\/index\.php$/, '/');
    dockItems.forEach(item => {
        const link = document.createElement('a');
        link.href = item.account ? accountLink?.href || pages.login : pages[item.page];
        if (item.account) {
            link.classList.add('mobile-dock-account');
            link.dataset.accountLink = '';
        }
        const icon = document.createElement('span');
        icon.className = 'mobile-dock-icon';
        icon.innerHTML = `<i class="fa-solid ${item.icon}" aria-hidden="true"></i>`;
        const avatar = item.account ? avatarImage : null;
        if (avatar) {
            const dockAvatar = avatar.cloneNode(true);
            dockAvatar.width = 40;
            dockAvatar.height = 40;
            dockAvatar.alt = '';
            icon.replaceChildren(dockAvatar);
        }
        const text = document.createElement('span');
        text.className = 'mobile-dock-label';
        text.textContent = item.label;
        link.append(icon, text);
        if (new URL(link.href).pathname.replace(/\/index\.php$/, '/') === currentPath) {
            link.classList.add('is-current');
            link.setAttribute('aria-current', 'page');
        }
        mobileNav.append(link);
    });
    document.body.append(mobileNav);
    const dockLinks = [...mobileNav.querySelectorAll('a')];
    function positionDock(link) {
        const index = dockLinks.indexOf(link);
        if (index < 0) return;
        mobileNav.style.setProperty('--dock-x', `${(index + .5) * 100 / dockLinks.length}%`);
        mobileNav.classList.add('has-selection');
    }
    positionDock(mobileNav.querySelector('.is-current'));
    toggle.setAttribute('aria-controls', mobileNav.id);

    function closeMenu() {
        header.classList.remove("menu-open");
        toggle.setAttribute("aria-expanded", "false");
        toggle.setAttribute("aria-label", "Abrir menu");
    }

    toggle.addEventListener("click", () => {
        const isOpen = header.classList.toggle("menu-open");
        toggle.setAttribute("aria-expanded", String(isOpen));
        toggle.setAttribute("aria-label", isOpen ? "Fechar menu" : "Abrir menu");
    });

    menu.addEventListener("click", event => {
        if (event.target.closest("a")) closeMenu();
    });
    mobileNav.addEventListener('click', event => {
        const link = event.target.closest('a');
        if (!link) return;
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
        event.preventDefault();
        mobileNav.querySelectorAll('a').forEach(item => item.classList.remove('is-current'));
        link.classList.add('is-current');
        positionDock(link);
        closeMenu();
        const delay = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 300;
        window.setTimeout(() => window.location.assign(link.href), delay);
    });
    document.addEventListener('click', event => {
        if (!header.contains(event.target)) closeMenu();
    });

    document.addEventListener("keydown", event => {
        if (event.key === "Escape" && header.classList.contains('menu-open')) {
            closeMenu();
            toggle.focus();
        }
    });

    window.addEventListener("resize", () => {
        if (window.innerWidth > 1100) closeMenu();
    });
});
