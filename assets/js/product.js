const container = document.querySelector("#product-container");
const id = Number(container?.dataset.productId ?? new URLSearchParams(window.location.search).get("id"));

const productCatalogAvailable = typeof PRODUCTS !== "undefined" && Array.isArray(PRODUCTS);
const product = productCatalogAvailable ? PRODUCTS.find(item => item.id === id) : null;

if (!container) {

    console.error("Elemento #product-container não encontrado.");

} else if (!product) {

    const title = document.createElement("h1");
    title.textContent = productCatalogAvailable ? "Produto não encontrado." : "Não foi possível carregar o produto.";
    container.replaceChildren(title);

} else {

    container.innerHTML = `

        <div class="product-layout">

            <div class="product-gallery"></div>

            <div class="product-info">

                <span class="badge">

                    ${product.badge}

                </span>

                <h1>

                    ${product.name}

                </h1>

                <h2>

                    ${solidProducts.formatPrice(product.price)}

                </h2>

                <p>

                    ${product.description}

                </p>

                <h4>Tamanho</h4>

                <select id="size">

                    ${product.sizes.map(size => `

                        <option value="${size}">${size}</option>

                    `).join("")}

                </select>

                <h4>Cor</h4>

                <select id="color">

                    ${product.colors.map(color => `

                        <option value="${color}">${color}</option>

                    `).join("")}

                </select>

                <button id="add-cart" ${product.stock <= 0 ? "disabled" : ""}>

                    ${product.stock <= 0 ? "Produto esgotado" : "Adicionar ao Carrinho"}

                </button>

                <button id="add-wishlist" type="button">

                    <i class="fa-regular fa-heart"></i> Adicionar aos Favoritos

                </button>

            </div>

        </div>

    `;
}

const addWishlistButton = document.getElementById("add-wishlist");

if (addWishlistButton) {

    addWishlistButton.addEventListener("click", () => {

        const size = document.getElementById("size").value;
        const color = document.getElementById("color").value;
        const wishlist = solidProducts.getWishlist();

        const alreadySaved = wishlist.some(item => item.id === product.id);

        if (!alreadySaved) {
            wishlist.push({
                id: product.id,
                name: product.name,
                price: product.price,
                image: product.images[0],
                size,
                color
            });
            solidProducts.saveWishlist(wishlist);
        }

        addWishlistButton.innerHTML = '<i class="fa-solid fa-heart"></i> Produto favoritado';
        addWishlistButton.disabled = true;
    });
}
/* =====================================================
   CARRINHO
===================================================== */

const addCartButton = document.getElementById("add-cart");

if (addCartButton) {

    addCartButton.addEventListener("click", () => {

        const size = document.getElementById("size").value;

        const color = document.getElementById("color").value;

        solidProducts.addToCart({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.images[0],
            size,
            color
        });

        addCartButton.innerHTML = "✔ Produto Adicionado";

        addCartButton.disabled = true;

        setTimeout(() => {

            addCartButton.innerHTML = "Adicionar ao Carrinho";

            addCartButton.disabled = false;

        }, 2000);

    });

}
