document.addEventListener('DOMContentLoaded', () => {
    const currencyFormatter = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });

    document.querySelectorAll('[data-currency-input]').forEach((displayInput) => {
        const targetSelector = displayInput.dataset.target;
        const amountInput = document.querySelector(targetSelector);

        if (!amountInput) {
            return;
        }

        displayInput.addEventListener('input', () => {
            const digits = displayInput.value.replace(/\D/g, '');

            if (digits === '') {
                displayInput.value = '';
                amountInput.value = '';
                return;
            }

            const amount = Number(digits) / 100;

            displayInput.value = currencyFormatter.format(amount);
            amountInput.value = amount.toFixed(2);
        });

        if (amountInput.value !== '' && !Number.isNaN(Number(amountInput.value))) {
            displayInput.value = currencyFormatter.format(
                Number(amountInput.value)
            );
        }
    });
});