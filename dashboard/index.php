<?php
declare(strict_types=1);
require_once __DIR__ . '/shared/bootstrap.php';
$dashboardTitle = dash_t('Paesi dell’Unione Europea', 'European Union countries');
$dashboardDirectory = true;
$directory = [
  'lang' => $DASH_LANG,
  'label' => dash_t('Seleziona un Paese', 'Select a country'),
  'action' => dash_t('Consulta la scheda', 'View country profile'),
  'compare_url' => dash_url('/tools/comparison.php'),
  'compare_label' => dash_t('Confronta i Paesi', 'Compare countries'),
  'countries' => [],
];
foreach ($DASH_DATA['countries'] as $country) {
  $directory['countries'][] = [
    'name' => dash_name($country),
    'href' => dash_url($DASH_BASE . '/countries/' . $country['slug'] . '/index.php'),
    'flag' => $country['flag_path'],
  ];
}
require __DIR__ . '/shared/page-top.php';
?>
  <main class="container country-directory" id="main">
    <header class="countries-head">
      <h1 class="countries-title"><?php echo dash_h($dashboardTitle); ?></h1>
      <p class="countries-sub"><?php echo dash_h(dash_t('Scegli un Paese per consultare la sua scheda e accedere al calcolatore nazionale.', 'Choose a country to explore its profile and access the national calculator.')); ?></p>
    </header>
    <?php require __DIR__ . '/../partials/country-directory.php'; ?>
  </main>
<?php require __DIR__ . '/shared/page-bottom.php'; ?>
