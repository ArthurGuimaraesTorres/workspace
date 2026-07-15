document.addEventListener('DOMContentLoaded', () => {
    const motorcycleSelect = document.getElementById('motorcycle_id');
    const amountDisplay = document.getElementById('amount_display');
    const amountInput = document.getElementById('amount');

    if (!motorcycleSelect || !amountDisplay || !amountInput) {
        return;
    }

    const formatter = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });

    motorcycleSelect.addEventListener('change', () => {
        const selectedOption =
            motorcycleSelect.options[motorcycleSelect.selectedIndex];

        const defaultPrice = selectedOption.dataset.defaultPrice;

        if (!defaultPrice) {
            amountDisplay.value = '';
            amountInput.value = '';
            return;
        }

        const numericPrice = Number(defaultPrice);

        amountDisplay.value = formatter.format(numericPrice);
        amountInput.value = numericPrice.toFixed(2);
    });
});