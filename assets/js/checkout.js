document.addEventListener("DOMContentLoaded", () => {
    const { formatPrice: format, getCart } = solidProducts;
    const { digits, formatCpf, formatPhone, formatZip } = solidFormFormat;
    const content = document.querySelector("#checkout-content");
    const form = document.querySelector("#checkout-form");
    const itemsContainer = document.querySelector("#checkout-items");
    const totalElement = document.querySelector("#checkout-total");
    const checkoutCoupon = document.querySelector("#checkout-coupon");
    const phoneInput = document.querySelector("#customer-phone");
    const cpfInput = document.querySelector("#customer-cpf");
    const zipInput = document.querySelector("#customer-zip");
    const emailInput = document.querySelector("#customer-email");
    const notesInput = document.querySelector("#customer-notes");
    const notesCount = document.querySelector("#checkout-notes-count");
    const checkoutMessage = document.querySelector("#checkout-message");
    const submitButton = form?.querySelector(".checkout-submit");
    const confirmation = document.querySelector("#checkout-confirmation");

    function isValidCpf(value) {
        const valueDigits = digits(value, 11);
        if (valueDigits.length !== 11 || /^(\d)\1{10}$/.test(valueDigits)) return false;

        const calculateDigit = length => {
            const sum = valueDigits.slice(0, length).split("").reduce((total, digit, index) => total + Number(digit) * (length + 1 - index), 0);
            const remainder = (sum * 10) % 11;
            return remainder === 10 ? 0 : remainder;
        };

        return calculateDigit(9) === Number(valueDigits[9]) && calculateDigit(10) === Number(valueDigits[10]);
    }

    phoneInput.addEventListener("input", () => {
        phoneInput.value = formatPhone(phoneInput.value);
        phoneInput.setCustomValidity([10, 11].includes(digits(phoneInput.value, 11).length) ? "" : "Digite um WhatsApp válido com DDD.");
    });

    cpfInput.addEventListener("input", () => {
        cpfInput.value = formatCpf(cpfInput.value);
        cpfInput.setCustomValidity(!cpfInput.value || isValidCpf(cpfInput.value) ? "" : "Digite um CPF válido.");
    });

    zipInput.addEventListener("input", () => {
        zipInput.value = formatZip(zipInput.value);
        zipInput.setCustomValidity(digits(zipInput.value, 8).length === 8 ? "" : "Digite um CEP válido.");
    });

    emailInput.addEventListener("input", () => {
        const isValidEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value);
        emailInput.setCustomValidity(isValidEmail ? "" : "Digite um e-mail válido, como nome@exemplo.com.");
    });

    function updateNotesCount() {
        if (notesCount) notesCount.textContent = `${notesInput.value.length} / ${notesInput.maxLength} caracteres`;
    }
    notesInput.addEventListener('input', updateNotesCount);
    updateNotesCount();
    window.addEventListener('pageshow', updateNotesCount);

    const cart = getCart().filter(item => item.selected !== false);

    if (cart.length === 0) {
        content.innerHTML = `
            <div class="checkout-empty">
                <h2>Seu carrinho está vazio</h2>
                <p>Adicione produtos antes de finalizar a compra.</p>
                <a href="${solidStorefront.pages.shop}" class="btn-primary">Ir para a loja</a>
            </div>`;
        return;
    }

    const lineTotals = cart.map(item => Math.round(Number(item.price) * 100) * Number(item.quantity));
    const subtotalCents = lineTotals.reduce((sum, cents) => sum + cents, 0);
    if (lineTotals.some(cents => !Number.isSafeInteger(cents) || cents < 0) || !Number.isSafeInteger(subtotalCents)) {
        checkoutMessage.textContent = 'Confira os preços no carrinho antes de finalizar o pedido.';
        submitButton.disabled = true;
        return;
    }
    const couponApplied = localStorage.getItem("solid-coupon") === "SOLID10" && localStorage.getItem("solid-first-purchase-used") !== "true";
    const discountCents = couponApplied ? Math.round(subtotalCents * 0.1) : 0;
    itemsContainer.innerHTML = cart.map((item, index) => `
        <div class="checkout-item">
            <img src="${item.image}" alt="${item.name}">
            <div><strong>${item.quantity}x ${item.name}</strong><small>Tam. ${item.size} · ${item.color}</small></div>
            <span>${format(lineTotals[index] / 100)}</span>
        </div>`).join("");
    checkoutCoupon.innerHTML = couponApplied
        ? `<span>Cupom SOLID10</span><strong>− ${format(discountCents / 100)}</strong>`
        : "";
    totalElement.textContent = format((subtotalCents - discountCents) / 100);

    const addressKeys = ['address', 'number', 'complement', 'neighborhood', 'city'];
    const addressFields = addressKeys.map(key => document.querySelector(`#customer-${key}`));
    let addressReady = false;
    let confirmedZip = '';
    let fillingSavedAddress = false;
    function revealAddress(show) {
        addressReady = show;
        addressFields.forEach(input => {
            input.closest('label').hidden = !show;
            input.disabled = !show;
        });
    }
    revealAddress(false);
    zipInput.addEventListener('input', () => {
        if (fillingSavedAddress) return;
        if (digits(zipInput.value, 8) !== confirmedZip) {
            revealAddress(false);
            addressFields.forEach(input => { input.value = ''; });
            zipInput.setCustomValidity('Informe o CEP e aguarde a consulta do endereço.');
        }
    });
    zipInput.addEventListener('solid:address-result', event => {
        if (digits(zipInput.value, 8).length === 8) {
            confirmedZip = digits(zipInput.value, 8);
            revealAddress(true);
            zipInput.setCustomValidity('');
            document.querySelector(event.detail.found ? '#customer-number' : '#customer-address').focus();
        }
    });
    const changeAddress = document.createElement('button');
    changeAddress.type = 'button';
    changeAddress.className = 'checkout-change-address';
    changeAddress.textContent = 'Escolher endereço de entrega';
    zipInput.closest('label').before(changeAddress);
    function chooseAddress(user) {
        const saved = digits(user.zip || '', 8).length === 8 && ['address', 'number', 'neighborhood', 'city'].every(key => user[key]);
        const dialog = document.createElement('dialog');
        dialog.className = 'purchase-auth-modal';
        dialog.setAttribute('aria-labelledby', 'delivery-choice-title');
        dialog.innerHTML = `<h2 id="delivery-choice-title">Endereço de entrega</h2><p>${saved ? 'Quer receber seu pedido no endereço salvo na sua conta?' : 'Sua conta ainda não tem um endereço completo. Vamos informar o CEP da entrega?'}</p><p class="checkout-saved-address"></p>${saved ? '<button type="button" class="btn-primary" data-saved>Sim, usar endereço salvo</button>' : ''}<button type="button" class="btn-primary" data-new>${saved ? 'Não, usar outro endereço' : 'Informar CEP'}</button>`;
        if (saved) dialog.querySelector('.checkout-saved-address').textContent = `${user.address}, ${user.number}${user.complement ? ' — ' + user.complement : ''} · ${user.neighborhood} · ${user.city} · CEP ${user.zip}`;
        dialog.querySelector('[data-saved]')?.addEventListener('click', () => {
            fillingSavedAddress = true;
            zipInput.value = formatZip(user.zip);
            confirmedZip = digits(zipInput.value, 8);
            addressKeys.forEach(key => { document.querySelector(`#customer-${key}`).value = user[key] || ''; });
            revealAddress(true);
            zipInput.setCustomValidity('');
            fillingSavedAddress = false;
            dialog.close();
        });
        dialog.querySelector('[data-new]').addEventListener('click', () => {
            confirmedZip = '';
            zipInput.value = '';
            zipInput.dispatchEvent(new Event('input', { bubbles: true }));
            addressFields.forEach(input => { input.value = ''; });
            revealAddress(false);
            dialog.close();
            zipInput.focus();
        });
        dialog.addEventListener('close', () => dialog.remove(), { once: true });
        document.body.append(dialog);
        dialog.showModal();
    }
    document.addEventListener('solid:checkout-user', event => {
        const user = event.detail;
        ['name', 'phone', 'email', 'cpf'].forEach(key => {
            const input = document.querySelector(`#customer-${key}`);
            input.value = user[key] || '';
            input.dispatchEvent(new Event('input'));
        });
        changeAddress.addEventListener('click', () => chooseAddress(user));
        chooseAddress(user);
    }, { once: true });

    form.addEventListener('invalid', event => {
        checkoutMessage.textContent = event.target.validationMessage;
    }, true);

    form.addEventListener("submit", async event => {
        event.preventDefault();
        if (submitButton.disabled) return;

        checkoutMessage.textContent = "";
        // Browser autofill and saved addresses can set values longer than maxlength.
        const longField = Array.from(form.querySelectorAll('[maxlength]')).find(field =>
            !field.disabled && field.value.length > field.maxLength
        );
        if (longField) {
            const label = longField.labels[0].firstChild.textContent.trim();
            checkoutMessage.textContent = `O campo "${label}" aceita até ${longField.maxLength} caracteres.`;
            longField.focus();
            return;
        }

        submitButton.disabled = true;
        try {
            if (!await window.solidPurchaseAuth.requireLogin()) return;
        } catch (error) {
            checkoutMessage.textContent = error.message;
            return;
        } finally {
            submitButton.disabled = false;
        }


        [phoneInput, cpfInput, zipInput, emailInput].forEach(input =>
            input.dispatchEvent(new Event("input"))
        );

        if (!form.reportValidity()) return;
        if (!addressReady) {
            checkoutMessage.textContent = 'Informe o CEP e complete o endereço de entrega antes de continuar.';
            zipInput.focus();
            return;
        }

        const customer = {
            name: document.querySelector("#customer-name").value.trim(),
            phone: document.querySelector("#customer-phone").value.trim(),
            email: document.querySelector("#customer-email").value.trim(),
            cpf: document.querySelector("#customer-cpf").value.trim(),
            address: document.querySelector("#customer-address").value.trim(),
            number: document.querySelector("#customer-number").value.trim(),
            complement: document.querySelector("#customer-complement").value.trim(),
            neighborhood: document.querySelector("#customer-neighborhood").value.trim(),
            zip: document.querySelector("#customer-zip").value.trim(),
            city: document.querySelector("#customer-city").value.trim(),
            delivery: document.querySelector("#delivery-method").value,
            payment: document.querySelector("#payment-method").value,
            paymentDetails: document.querySelector("#payment-details").value.trim(),
            notes: document.querySelector("#customer-notes").value.trim()
        };

        let savedOrder;
        submitButton.disabled = true;
        submitButton.textContent = 'Registrando pedido...';
        try {
            const ordersUrl = `${solidStorefront.root}api/orders.php`;
            const tokenResponse = await fetch(ordersUrl, { credentials: 'same-origin' });
            const tokenData = await tokenResponse.json();
            if (!tokenResponse.ok || !tokenData.ok) throw new Error(tokenData.message || 'Faça login para continuar.');
            const signature = JSON.stringify({ customer, cart, couponApplied });
            if (sessionStorage.getItem('solid-order-signature') !== signature) sessionStorage.removeItem('solid-order-request');
            sessionStorage.setItem('solid-order-signature', signature);
            const requestKey = sessionStorage.getItem('solid-order-request') || (crypto.randomUUID?.() ??
                Array.from(crypto.getRandomValues(new Uint8Array(16)), byte => byte.toString(16).padStart(2, '0')).join(''));
            sessionStorage.setItem('solid-order-request', requestKey);
            const response = await fetch(ordersUrl, {
                method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ token: tokenData.token, requestKey, customer, items: cart.map(({ id, quantity, size, color }) => ({ id, quantity, size, color })), coupon: couponApplied ? 'SOLID10' : '' })
            });
            const data = await response.json();
            if (!response.ok || !data.ok) throw new Error(data.message || 'Não foi possível registrar o pedido.');
            savedOrder = data.order;
        } catch (error) {
            checkoutMessage.textContent = error.message;
            submitButton.disabled = false;
            submitButton.textContent = 'Confirmar e enviar pedido pelo WhatsApp';
            return;
        }
        const orderCode = savedOrder.code;
        const orderItems = savedOrder.items.map(item =>
            `• ${item.quantity}x ${item.name} (Tam: ${item.size} | Cor: ${item.color}) — ${format(item.priceCents * item.quantity / 100)}`
        ).join("\n");

        const discountLine = savedOrder.discount > 0 ? `\nCupom SOLID10: − ${format(savedOrder.discount)}` : "";
        const message = `Olá! Quero confirmar meu pedido na SØLID.\n\n*PEDIDO ${orderCode}*\nData: ${new Date().toLocaleString("pt-BR")}\n\n*DADOS DO CLIENTE*\nNome: ${customer.name}\nWhatsApp: ${customer.phone}\nE-mail: ${customer.email}${customer.cpf ? `\nCPF: ${customer.cpf}` : ""}\n\n*ENDEREÇO*\n${customer.address}, ${customer.number}${customer.complement ? ` - ${customer.complement}` : ""}\nBairro: ${customer.neighborhood}\nCEP: ${customer.zip}\nCidade/UF: ${customer.city}\n\n*RECEBIMENTO E PAGAMENTO*\nRecebimento: ${customer.delivery}\nFrete: a confirmar pela loja\nPagamento: ${customer.payment}${customer.paymentDetails ? `\nDetalhes do pagamento: ${customer.paymentDetails}` : ""}\n\n*ITENS DO PEDIDO*\n${orderItems}\n\nSubtotal: ${format(savedOrder.subtotal)}${discountLine}\n*TOTAL DOS PRODUTOS: ${format(savedOrder.total)}*\n\n${customer.notes ? `*OBSERVAÇÕES*\n${customer.notes}\n\n` : ""}Aguardo a confirmação do pedido, disponibilidade e valor do frete.`;
        if (couponApplied) {
            localStorage.removeItem("solid-coupon");
        }
        localStorage.removeItem('solid-cart');
        sessionStorage.removeItem('solid-order-request');
        submitButton.hidden = true;
        const whatsappLink = confirmation.querySelector('a');
        whatsappLink.href = 'https://wa.me/5531998244421?text=' + encodeURIComponent(message);
        confirmation.querySelector('p').textContent = `Pedido ${orderCode} registrado. Abra o WhatsApp para combinar o pagamento e a entrega.`;
        confirmation.hidden = false;
        confirmation.focus();
        window.open(whatsappLink.href, '_blank', 'noopener');
    });
});
