const container = document.querySelector("#products");
const projectRoot = new URL("../../", document.currentScript.src).pathname;
const catalogAvailable = typeof PRODUCTS !== "undefined" && Array.isArray(PRODUCTS);
const featuredOnly = container?.hasAttribute("data-featured-only");
let visibleProducts = [];
if (catalogAvailable) {
    visibleProducts = featuredOnly ? PRODUCTS.filter(product => product.featured) : PRODUCTS;
}

if (container && visibleProducts.length === 0) {
    const status = document.createElement("p");
    status.setAttribute("role", "status");
    if (catalogAvailable) {
        status.textContent = featuredOnly ? "Nenhum produto em destaque no momento." : "Nenhum produto disponível no momento.";
    } else {
        status.textContent = "Não foi possível carregar os produtos. Tente novamente em instantes.";
    }
    container.replaceChildren(status);
}

if (container && visibleProducts.length > 0) {
    container.innerHTML = visibleProducts.map(product => `

            <div class="card">

                <div class="card-image">

                    <span class="badge">${product.badge}</span>

                    <img alt="${product.name}">

                </div>

                <div class="card-content">

                    <h3 class="card-title">

                        ${product.name}

                    </h3>

                    <p class="card-price">

                        ${product.price.toLocaleString("pt-BR", { style: "currency", currency: "BRL" })}

                    </p>

                    <button
                        onclick="window.location.href='${projectRoot}pages/product.php?id=${product.id}'">

                        Ver Produto

                    </button>

                </div>

            </div>

    `).join("");

    const print = `${projectRoot}assets/images/products/estampa.jpeg`;
    const placeholder = `${projectRoot}assets/images/logo/logo.png`;
    container.querySelectorAll(".card-image img").forEach((image, index) => {
        const { images, fallbackImages = [] } = visibleProducts[index];
        const [cover, ...gallery] = images;
        const sources = new Set([
            cover,
            ...gallery.filter(source => source !== print),
            ...fallbackImages,
            ...gallery,
            placeholder
        ]).values();

        function loadNextImage() {
            const { value, done } = sources.next();
            if (!done) image.src = value;
        }

        image.addEventListener("error", loadNextImage);
        loadNextImage();
    });

}
