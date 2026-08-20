document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-dependent-vehicles]').forEach(form => {
    const customer = form.querySelector('[data-customer-select]');
    const vehicle = form.querySelector('[data-vehicle-select]');
    if (!customer || !vehicle) return;
    const filter = () => {
      [...vehicle.options].forEach((option, index) => {
        if (index === 0) return;
        option.hidden = Boolean(customer.value) && option.dataset.customer !== customer.value;
        option.disabled = option.hidden;
      });
      if (vehicle.selectedOptions[0]?.disabled) vehicle.value = '';
    };
    customer.addEventListener('change', filter); filter();
  });

  document.querySelectorAll('[data-quote-form]').forEach(form => {
    const lines = form.querySelector('[data-quote-lines]');
    const add = form.querySelector('[data-add-quote-row]');
    if (!lines || !add) return;
    const bind = row => row.querySelector('[data-remove-row]')?.addEventListener('click', () => {
      if (lines.children.length > 1) row.remove();
    });
    [...lines.children].forEach(bind);
    add.addEventListener('click', () => {
      const row = lines.firstElementChild.cloneNode(true);
      row.querySelectorAll('input').forEach(input => input.value = input.name === 'quantity[]' ? '1' : input.name === 'unitPrice[]' ? '0' : '');
      bind(row); lines.appendChild(row); row.querySelector('input[name="description[]"]')?.focus();
    });
  });
});
