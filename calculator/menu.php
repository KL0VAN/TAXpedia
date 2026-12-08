<?php
/**
 * i18n LOCALE (IT/EN) - solo per questa pagina (calculator/menu.php)
 * - Usa il bootstrap i18n globale per risolvere lingua e fallback
 * - Funzioni con prefisso dedicato + protezione anti-redeclare
 */
require_once __DIR__ . '/../i18n/i18n.php';

$TPM_LANG = tp_lang();
$TPM_I18N = array(
  'it' => array(
    'meta_title'   => 'Menu Calcolatori per Nazione - TAXpedia',
    'h1'           => 'Calcolatori per Nazione',
    'sub'          => 'Scegli un calcolatore nazionale e scopri come si divide la spesa pubblica nei diversi paesi europei.',
    'aria_select'  => 'Seleziona un calcolatore nazionale',
    'btn_conf'     => 'Confronta diversi paesi Europei',
    'open_calc'    => 'Apri calcolatore',

    'it_name'      => 'Italia',
    'fr_name'      => 'Francia',
    'de_name'      => 'Germania',
    'es_name'      => 'Spagna',
    'be_name'      => 'Belgio',
    'nl_name'      => 'Olanda',
    'lu_name'      => 'Lussemburgo',
    'at_name'      => 'Austria',
    'hr_name'      => 'Croazia',
    'pl_name'      => 'Polonia',
    'pt_name'      => 'Portogallo',
    'si_name'      => 'Slovenia',
    'bg_name'      => 'Bulgaria',
    'dk_name'      => 'Danimarca',
    'gr_name'      => 'Grecia',
    'hu_name'      => 'Ungheria',
    'ie_name'      => 'Irlanda',
    'cz_name'      => 'Cechia',
    'ro_name'      => 'Romania',
    'se_name'      => 'Svezia',
    'lv_name'      => 'Lettonia',
    'ee_name'      => 'Estonia',
    'lt_name'      => 'Lituania',
    'sk_name'      => 'Slovacchia',
    'fi_name'      => 'Finlandia',
    'cy_name'      => 'Cipro',
    'mt_name'      => 'Malta',
  ),

  'en' => array(
    'meta_title'   => 'Country Calculators Menu - TAXpedia',
    'h1'           => 'Calculators by country',
    'sub'          => 'Choose a national calculator and see how public spending is divided across European countries.',
    'aria_select'  => 'Select a national calculator',
    'btn_conf'     => 'Compare different European countries',
    'open_calc'    => 'Open calculator',

    'it_name'      => 'Italy',
    'fr_name'      => 'France',
    'de_name'      => 'Germany',
    'es_name'      => 'Spain',
    'be_name'      => 'Belgium',
    'nl_name'      => 'Netherlands',
    'lu_name'      => 'Luxembourg',
    'at_name'      => 'Austria',
    'hr_name'      => 'Croatia',
    'pl_name'      => 'Poland',
    'pt_name'      => 'Portugal',
    'si_name'      => 'Slovenia',
    'bg_name'      => 'Bulgaria',
    'dk_name'      => 'Denmark',
    'gr_name'      => 'Greece',
    'hu_name'      => 'Hungary',
    'ie_name'      => 'Ireland',
    'cz_name'      => 'Czechia',
    'ro_name'      => 'Romania',
    'se_name'      => 'Sweden',
    'lv_name'      => 'Latvia',
    'ee_name'      => 'Estonia',
    'lt_name'      => 'Lithuania',
    'sk_name'      => 'Slovakia',
    'fi_name'      => 'Finland',
    'cy_name'      => 'Cyprus',
    'mt_name'      => 'Malta',
  ),
);


$TPM_COUNTRIES = array(
  'it' => 'italia',
  'fr' => 'france',
  'de' => 'germany',
  'es' => 'spain',
  'be' => 'belgium',
  'nl' => 'netherlands',
  'lu' => 'luxembourg',
  'at' => 'austria',
  'hr' => 'croatia',
  'pl' => 'poland',
  'pt' => 'portugal',
  'si' => 'slovenia',
  'bg' => 'bulgaria',
  'cz' => 'czech',
  'dk' => 'denmark',
  'gr' => 'greece',
  'hu' => 'hungary',
  'ie' => 'ireland',
  'ro' => 'romania',
  'se' => 'sweden',
  'lv' => 'latvia',
  'ee' => 'estonia',
  'lt' => 'lithuania',
  'sk' => 'slovakia',
  'fi' => 'finland',
  'cy' => 'cyprus',
  'mt' => 'malta',
);

if (!function_exists('tpm_t')) {
  function tpm_t($key) {
    global $TPM_LANG, $TPM_I18N;

    $lang = isset($TPM_LANG) ? $TPM_LANG : 'it';
    $dict = isset($TPM_I18N) ? $TPM_I18N : array();

    if (isset($dict[$lang]) && isset($dict[$lang][$key])) return $dict[$lang][$key];
    if (isset($dict['it']) && isset($dict['it'][$key])) return $dict['it'][$key];
    return '';
  }
}

if (!function_exists('tpm_e')) {
  function tpm_e($key) {
    return htmlspecialchars(tpm_t($key), ENT_QUOTES, 'UTF-8');
  }
}

$directory = [
  'lang' => $TPM_LANG,
  'label' => tpm_t('aria_select'),
  'compare_url' => '/tools/comparison.php',
  'compare_label' => tpm_t('btn_conf'),
  'action' => tpm_t('open_calc'),
  'compare_footer' => true,
  'countries' => [],
];
foreach ($TPM_COUNTRIES as $code => $slug) {
  $path = '/calculator/' . $slug . '/';
  $flag = $code === 'it' ? 'flagitaly.png' : 'flag' . $slug . '.png';
  $directory['countries'][] = [
    'name' => tpm_t($code . '_name'),
    'href' => $path . $slug . '.php',
    'flag' => $path . $flag,
  ];
}
?>
<!doctype html>
<html lang="<?php echo htmlspecialchars($TPM_LANG, ENT_QUOTES, 'UTF-8'); ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title><?php echo tpm_e('meta_title'); ?></title>

  <link rel="icon" href="/imm/logoT.png" type="image/png" />
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;800&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="/styleIndex.css">
  <link rel="stylesheet" href="/calculator/NazioniStyle.css?v=<?php echo (int) filemtime(__DIR__ . '/NazioniStyle.css'); ?>">
  <link rel="stylesheet" href="/style/eu-profile-placeholder.css?v=<?php echo (int) filemtime(__DIR__ . '/../style/eu-profile-placeholder.css'); ?>">
</head>

<body>
  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/header.php'; ?>

  <main class="container country-directory" id="main">
    <section class="countries-head">
      <h1 class="countries-title"><?php echo tpm_e('h1'); ?></h1>
      <p class="countries-sub"><?php echo tpm_e('sub'); ?></p>
    </section>

    <?php require __DIR__ . '/../partials/country-directory.php'; ?>
  </main>

  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>

</body>
</html>
