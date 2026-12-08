<?php
$directoryText = static fn(string $it, string $en): string => $directory['lang'] === 'en' ? $en : $it;
$directoryEscape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$searchLabel = $directoryText('Cerca un Paese', 'Search for a country');
$countries = $directory['countries'];
// The current IT/EN country names use the unaccented Latin alphabet.
usort($countries, static fn(array $a, array $b): int => strcasecmp($a['name'], $b['name']));

require __DIR__ . '/eu-profile-placeholder.php';
?>
    <section aria-label="<?php echo $directoryEscape($directory['label']); ?>">
      <div class="country-controls">
        <div class="country-search" hidden>
          <label for="country-search"><?php echo $directoryEscape($searchLabel); ?></label>
          <input type="search" id="country-search" placeholder="<?php echo $directoryEscape($searchLabel); ?>..."
            autocomplete="off" aria-controls="directory-countries">
        </div>
        <a class="btn btn-primary" href="<?php echo $directoryEscape($directory['compare_url']); ?>"><?php echo $directoryEscape($directory['compare_label']); ?></a>
      </div>

      <p class="country-results" role="status" data-empty-message="<?php echo $directoryEscape($directoryText('Nessun Paese trovato.', 'No countries found.')); ?>"></p>

      <div class="country-grid" id="directory-countries">
        <?php foreach ($countries as $country): ?>
          <a class="nation-card" href="<?php echo $directoryEscape($country['href']); ?>">
            <span class="nation-flag">
              <img src="<?php echo $directoryEscape($country['flag']); ?>" alt="" decoding="async">
            </span>
            <h2 class="nation-name"><?php echo $directoryEscape($country['name']); ?></h2>
            <span class="nation-action">
              <?php echo $directoryEscape($directory['action']); ?>
              <span aria-hidden="true">&rarr;</span>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <?php if (!empty($directory['compare_footer'])): ?>
    <div class="country-compare-footer">
      <a class="btn btn-primary" href="<?php echo $directoryEscape($directory['compare_url']); ?>"><?php echo $directoryEscape($directory['compare_label']); ?></a>
    </div>
    <?php endif; ?>

    <script src="/calculator/NazioniController.js?v=<?php echo (int) filemtime(__DIR__ . '/../calculator/NazioniController.js'); ?>" defer></script>
