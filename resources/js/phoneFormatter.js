// Função para formatar telefone
function formatPhone(input) {
    let phone = input.value.replace(/\D/g, '').slice(0, 11);

    if (phone.length <= 2) {
        input.value = phone.replace(/^(\d{2})/, '($1');
    } else if (phone.length <= 6) {
        input.value = phone.replace(/^(\d{2})(\d{1,5})/, '($1) $2');
    } else {
        input.value = phone.replace(/^(\d{2})(\d{1,5})(\d{4})/, '($1) $2-$3');
    }
}

// Aplicar a formatação nos inputs com data-phone-format
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[data-phone-format]').forEach(input => {
        input.addEventListener('input', () => formatPhone(input));
    });
});
