/* Preview only: no network calls or database writes. */
document.addEventListener('DOMContentLoaded', () => {
    const output = document.getElementById('acodink-module-count');
    if (!output) return;
    document.querySelectorAll('input[name="acodink_preview_profile"]').forEach(input => {
        input.addEventListener('change', () => { if (input.checked) output.textContent = input.dataset.count; });
    });
});
