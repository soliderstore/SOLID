const solidFormFormat = (() => {
    function digits(value, limit) {
        return value.replace(/\D/g, "").slice(0, limit);
    }

    function formatPhone(value) {
        const number = digits(value, 11);
        if (number.length <= 2) return number ? `(${number}` : "";
        if (number.length <= 7) return `(${number.slice(0, 2)}) ${number.slice(2)}`;
        return `(${number.slice(0, 2)}) ${number.slice(2, 7)}-${number.slice(7)}`;
    }

    function formatCpf(value) {
        return digits(value, 11)
            .replace(/(\d{3})(\d)/, "$1.$2")
            .replace(/(\d{3})(\d)/, "$1.$2")
            .replace(/(\d{3})(\d{1,2})$/, "$1-$2");
    }

    function formatZip(value) {
        return digits(value, 8).replace(/(\d{5})(\d)/, "$1-$2");
    }

    return { digits, formatCpf, formatPhone, formatZip };
})();
