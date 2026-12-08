(() => {
  'use strict';

  const directory = document.querySelector('.country-directory');
  if (!directory) return;

  const input = directory.querySelector('#country-search');
  const results = directory.querySelector('.country-results');
  const normalize = value => value.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase().trim();

  const countries = Array.from(directory.querySelectorAll('.nation-card'), card => ({
    card,
    name: normalize(card.querySelector('.nation-name').textContent)
  }));

  const filter = () => {
    const query = normalize(input.value);
    let matches = 0;

    for (const { card, name } of countries) {
      card.hidden = !name.includes(query);
      if (!card.hidden) matches++;
    }

    results.textContent = matches ? '' : results.dataset.emptyMessage;
  };

  input.addEventListener('input', filter);
  filter();
  input.closest('.country-search').hidden = false;
})();
