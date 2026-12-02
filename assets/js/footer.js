document.addEventListener("DOMContentLoaded", () => {
    const { pages } = solidStorefront;
    let footer = document.querySelector("footer.footer");

    if (!footer) {
        footer = document.createElement("footer");
        footer.className = "footer";
        document.body.append(footer);
    }

    footer.innerHTML = `
        <div class="footer-content">
            <div class="footer-brand">
                <a href="${pages.index}" class="footer-logo">SØLID</a>
                <p>Streetwear premium para quem segue o próprio caminho.</p>
            </div>
            <div>
                <h4>Institucional</h4>
                <a href="${pages.index}">Início</a>
                <a href="${pages.about}">Sobre nós</a>
                <a href="${pages.contact}">Contato</a>
            </div>
            <div>
                <h4>Loja</h4>
                <a href="${pages.shop}">Produtos</a>
                <a href="${pages.wishlist}">Favoritos</a>
                <a href="${pages.cart}">Carrinho</a>
            </div>
            <div>
                <h4>Atendimento</h4>
                <a href="https://wa.me/5531998244421" target="_blank" rel="noopener">WhatsApp</a>
                <a href="${pages.login}">Minha conta</a>
                <a href="${pages.register}">Criar conta</a>
            </div>
        </div>
        <div class="copyright">© ${new Date().getFullYear()} SØLID. Todos os direitos reservados.</div>`;
});
