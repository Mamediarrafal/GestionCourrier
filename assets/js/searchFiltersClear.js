document.addEventListener('DOMContentLoaded', function () {
  const clearBtn = document.getElementById('clearFilters');
  const form = document.getElementById('searchForm');

  clearBtn.addEventListener('click', function () {
    form.querySelectorAll('input[type="text"], input[type="date"]').forEach(input => {
      input.value = '';
    });
    form.querySelector('select[name="type"]').value = 'all';
  });
});
