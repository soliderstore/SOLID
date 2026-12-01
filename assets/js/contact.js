document.addEventListener("DOMContentLoaded", () => {
    const { formatPhone } = solidFormFormat;
    const form = document.querySelector("#contact-form");
    const phoneInput = document.querySelector("#contact-phone");

    [["#contact-name", 30], ["#contact-message", 150]].forEach(([selector, limit]) => {
        const input = document.querySelector(selector);
        input.addEventListener("input", () => { input.value = input.value.slice(0, limit); });
    });

    phoneInput.addEventListener("input", () => {
        phoneInput.value = formatPhone(phoneInput.value);
        const phoneDigits = phoneInput.value.replace(/\D/g, "");
        phoneInput.setCustomValidity(phoneDigits.length === 11 ? "" : "Digite um WhatsApp válido com DDD.");
    });

    form.addEventListener("submit", event => {
        event.preventDefault();
        phoneInput.dispatchEvent(new Event("input"));

        if (!form.reportValidity()) return;

        const name = document.querySelector("#contact-name").value.trim().slice(0, 30);
        const subject = document.querySelector("#contact-subject").value;
        const message = document.querySelector("#contact-message").value.trim().slice(0, 150);
        const text = `Olá, SØLID! Tenho uma dúvida pelo site.\n\n*DADOS DE CONTATO*\nNome: ${name}\nWhatsApp: ${phoneInput.value}\n\n*ASSUNTO*\n${subject}\n\n*DÚVIDA*\n${message}\n\nAguardo o retorno. Obrigado!`;

        window.open(`https://wa.me/5531998244421?text=${encodeURIComponent(text)}`, "_blank", "noopener");
    });
});
