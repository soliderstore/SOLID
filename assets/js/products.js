const solidProducts = (() => {
    const cartKey = "solid-cart";
    const wishlistKey = "solid-wishlist";

    function saveList(key, items) {
        localStorage.setItem(key, JSON.stringify(items));
    }

    function readList(key) {
        try {
            const items = JSON.parse(localStorage.getItem(key));
            return Array.isArray(items) ? items : null;
        } catch {
            return null;
        }
    }

    const getCart = () => readList(cartKey) ?? [];
    const saveCart = items => saveList(cartKey, items);
    const getWishlist = () => readList(wishlistKey) ?? [];
    const saveWishlist = items => saveList(wishlistKey, items);

    function addToCart(item) {
        const cart = getCart();
        const existing = cart.find(entry => entry.id === item.id && entry.size === item.size && entry.color === item.color);
        if (existing) {
            existing.quantity++;
        } else {
            cart.push({ ...item, quantity: 1 });
        }
        saveCart(cart);
    }

    function formatPrice(value) {
        return value.toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
    }

    // Atualiza também produtos que já estavam salvos no carrinho ou favoritos.
    if (typeof PRODUCTS !== "undefined" && Array.isArray(PRODUCTS)) {
        for (const key of [cartKey, wishlistKey]) {
            try {
                const items = readList(key);
                if (!items) continue;
                saveList(key, items.flatMap(item => {
                    const current = PRODUCTS.find(product => String(product.id) === String(item.id));
                    return current ? [{ ...item, name: current.name, price: current.price, image: current.images[0] }] : [];
                }));
            } catch { /* A loja continua disponível quando o armazenamento está bloqueado. */ }
        }
    }

    return { addToCart, formatPrice, getCart, getWishlist, saveCart, saveWishlist };
})();
