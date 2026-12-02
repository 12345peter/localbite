document.addEventListener('DOMContentLoaded', () => {
  const dateInput = document.querySelector('input[name="reservation_date"]');
  if (dateInput) {
    const today = new Date();
    const localDate = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
      .toISOString().slice(0, 10);
    dateInput.min = localDate;
  }

  document.querySelectorAll('.order-option').forEach((row) => {
    const checkbox = row.querySelector('input[type="checkbox"]');
    const quantity = row.querySelector('input[type="number"]');
    if (checkbox && quantity) {
      quantity.addEventListener('focus', () => { checkbox.checked = true; });
      checkbox.addEventListener('change', () => {
        row.classList.toggle('selected', checkbox.checked);
      });
    }
  });
});
