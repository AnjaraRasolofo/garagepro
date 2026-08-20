
document.addEventListener('DOMContentLoaded', function () {
    const partSelect = document.getElementById('repair-part-select');
    const priceInput = document.getElementById('repair-part-price');

    if (!partSelect || !priceInput) {
        return;
    }

    partSelect.addEventListener('change', function () {
        const selectedOption =
            partSelect.options[partSelect.selectedIndex];

        priceInput.value = selectedOption.dataset.price || '0';
    });
});
