document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('publicationSearchInput');
  const form = document.getElementById('publicationSearchForm');
  if (input && form) {
    input.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        form.submit();
      }
    });
  }
});
