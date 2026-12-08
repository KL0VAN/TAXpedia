<?php
require_once __DIR__ . '/../i18n/i18n.php';

if (!function_exists('itlp_get_lang')) {
  function itlp_get_lang() {
    if (function_exists('tp_lang')) return tp_lang();

    $lang = 'it';
    if (isset($_GET['lang'])) {
      $lang = strtolower(trim((string) $_GET['lang']));
    } elseif (isset($_COOKIE['tp_lang'])) {
      $lang = strtolower(trim((string) $_COOKIE['tp_lang']));
    }
    return in_array($lang, array('it','en'), true) ? $lang : 'it';
  }
}
$ITLP_LANG = itlp_get_lang();

if (!function_exists('itlp_h')) {
  function itlp_h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}

$ITLP_I18N = array(
  'it' => array(
    'meta_title' => 'Programma Educazione Fiscale UE - TAXpedia',
    'program-lede' => 'EU Youth Tax Literacy Program è un’iniziativa educativa di TAXpedia che rende accessibili i concetti fondamentali di tassazione e finanza pubblica, collegandoli alla cittadinanza europea e alla partecipazione democratica.',
    'program-overview' => 'Attraverso lezioni brevi e basate su fonti ufficiali, il programma aiuta i giovani a interpretare imposte su reddito e consumi, comprendere il ruolo dei contributi, e leggere in modo critico come vengono finanziati servizi e politiche pubbliche, a livello nazionale ed europeo.',
    'update' => 'Ultimo aggiornamento:',
    'resources' => 'Risorse didattiche',
    'explore' => 'Esplora le lezioni',
    'download_p' => 'Ogni lezione è pensata per essere letta individualmente. Contengono definizioni, concetti essenziali e un recap finale.',
    'download_pdf' => 'Scarica il PDF',
    'download_pdf_it' => 'Scarica il PDF in italiano',
    'download_pdf_en' => 'Scarica il PDF in inglese',
    'soon' => 'In preparazione',
  
    'Starter-title' => 'Starter Pack: Tasse 101',
    'Starter-description' => 'Tipi di tasse, a cosa servono, chi le paga (legale vs reale), differenze chiave tra imposte e contributi.',
    'feature1' => 'Livello:',
    'feature2' => ' Base',
    'feature3' => 'Lingua:',

    'IRPEF-title' => 'IRPEF e imposte sul reddito',
    'IRPEF-description' => 'Cos’è l’IRPEF, come funzionano le imposte sul reddito.',
    
    'IVA-title' => 'IVA e tasse sui consumi',
    'IVA-description' => 'Cos’è l’IVA, perché è diversa dalle imposte sul reddito, e perché “chi la versa” non è sempre “chi la paga”.',
    'IVA-feature' => ' Base',

    'EU-title' => 'Bilancio UE',
    'EU-description' => 'Cos’è il bilancio dell’Unione Europea e come funziona.',
    'EU-feature' => ' Base',

    'DEBT-title' => 'Debito pubblico e deficit',
    'DEBT-description' => 'Cosa sono il debito pubblico e il deficit, come si formano e perché sono importanti per l’economia di uno Stato.',
    'DEBT-feature' => ' Base',

    'STATE-BUDGET-title' => 'Il bilancio dello Stato',
    'STATE-BUDGET-description' => 'Come è strutturato il bilancio dello Stato, da dove provengono le entrate e come vengono programmate le spese.',
    'STATE-BUDGET-feature' => ' Base',

    'PUBLIC-SPENDING-title' => 'Spesa pubblica',
    'PUBLIC-SPENDING-description' => 'Come vengono utilizzate le risorse pubbliche, quali sono le principali voci di spesa e come incidono sulla vita dei cittadini.',
    'PUBLIC-SPENDING-feature' => ' Base',

    'LOCAL-FINANCE-title' => 'Finanza locale',
    'LOCAL-FINANCE-description' => 'Come Comuni e Regioni raccolgono e utilizzano le risorse per finanziare servizi e investimenti sul territorio.',
    'LOCAL-FINANCE-feature' => ' Base',

    'EU-FUNDS-title' => 'Fondi europei',
    'EU-FUNDS-description' => 'Cosa sono i fondi europei, da dove provengono e come finanziano progetti e investimenti negli Stati membri.',
    'EU-FUNDS-feature' => ' Base',

    'ECONOMIC-DATA-title' => 'Leggere i dati economici',
    'ECONOMIC-DATA-description' => 'Come interpretare indicatori, grafici e statistiche economiche per comprendere meglio l’economia e le notizie.',
    'ECONOMIC-DATA-feature' => ' Base',

    'disclaimer' => 'Materiale educativo: non è consulenza fiscale. Le regole possono cambiare, controlla sempre le fonti ufficiali.',
  ),
  'en' => array(
    'meta_title' => 'EU Youth Tax Literacy Program - TAXpedia',
    'program-lede' => 'The EU Youth Tax Literacy Program is an educational initiative by TAXpedia that makes the fundamental concepts of taxation and public finance accessible, connecting them to European citizenship and democratic participation.',
    'program-overview' => 'Through short lessons based on official sources, the program helps young people interpret income and consumption taxes, understand the role of contributions, and critically analyze how public services and policies are financed at the national and European levels.',
    'update' => 'Last update:', 
    'resources' => 'Educational resources',
    'explore' => 'Explore the lessons',
    'download_p' => 'Each lesson is designed to be read individually. They contain definitions, key concepts, and a final summary.',
    'download_pdf' => 'Download PDF',
    'download_pdf_it' => 'Download the PDF in Italian',
    'download_pdf_en' => 'Download the PDF in English',
    'soon' => 'In preparation',

    'Starter-title' => 'Starter Pack: Taxes 101',
    'Starter-description' => 'Types of taxes, what they are for, who pays them (legal vs. real), key differences between taxes and contributions.',
    'feature1' => 'Level:',
    'feature2' => ' Basic',
    'feature3' => 'Language:',

    'IRPEF-title' => 'IRPEF and income taxes',
    'IRPEF-description' => 'What is IRPEF, how do income taxes work?',
  
    'IVA-title' => 'VAT and consumption taxes',
    'IVA-description' => 'What is VAT, why is it different from income taxes, and why “the one who pays it” is not always “the one who pays it”.',
    'IVA-feature' => ' Basic',

    'EU-title' => 'EU budget',
    'EU-description' => 'What is the European Union budget and how does it work?',
    'EU-feature' => ' Basic',

    'DEBT-title' => 'Public debt and deficit',
    'DEBT-description' => 'What public debt and deficit are, how they arise, and why they matter for a country’s economy.',
    'DEBT-feature' => ' Basic',

    'STATE-BUDGET-title' => 'The State budget',
    'STATE-BUDGET-description' => 'How the State budget is structured, where public revenue comes from, and how expenditure is planned.',
    'STATE-BUDGET-feature' => ' Basic',

    'PUBLIC-SPENDING-title' => 'Public spending',
    'PUBLIC-SPENDING-description' => 'How public resources are used, the main areas of expenditure, and how they affect citizens’ lives.',
    'PUBLIC-SPENDING-feature' => ' Basic',

    'LOCAL-FINANCE-title' => 'Local public finance',
    'LOCAL-FINANCE-description' => 'How local and regional governments raise and use resources to fund services and investments.',
    'LOCAL-FINANCE-feature' => ' Basic',

    'EU-FUNDS-title' => 'European funds',
    'EU-FUNDS-description' => 'What European funds are, where they come from, and how they finance projects and investments across Member States.',
    'EU-FUNDS-feature' => ' Basic',

    'ECONOMIC-DATA-title' => 'Understanding economic data',
    'ECONOMIC-DATA-description' => 'How to interpret economic indicators, charts, and statistics to better understand the economy and the news.',
    'ECONOMIC-DATA-feature' => ' Basic',

    'disclaimer' => 'Educational materials: This is not tax advice. Rules may change, always check official sources.',
  ),
);
if (!function_exists('itlp_t')) {
  function itlp_t($key) {
    global $ITLP_LANG, $ITLP_I18N;
    if (isset($ITLP_I18N[$ITLP_LANG][$key])) return $ITLP_I18N[$ITLP_LANG][$key];
    if (isset($ITLP_I18N['it'][$key])) return $ITLP_I18N['it'][$key];
    return '';
  }
}

if (!function_exists('itlp_e')) {
  function itlp_e($key) {
    return itlp_h(itlp_t($key));
  }
};
?>
<!doctype html>
<html class="education-document" lang="<?php echo itlp_h($ITLP_LANG); ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title><?php echo itlp_e('meta_title'); ?></title>
  <link rel="icon" href="/imm/logoT.png" type="image/png">

  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;800&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/styleIndex.css" />
  <link rel="stylesheet" href="/style/StyleTesti.css" />

  <style>
    @media (prefers-reduced-motion: no-preference) {
      .education-document { scroll-behavior: smooth; }
    }

    .program-page {
      --program-surface: #eff4fc;
      background: #fff;
    }
    .program-page .program-hero {
      padding-block: clamp(1.75rem, 4vw, 3.25rem);
      background: var(--brand);
      color: #fff;
    }
    .program-page .program-kicker {
      margin: 0 0 .65rem;
      color: var(--accent);
      font-size: .8125rem;
      font-weight: 800;
      letter-spacing: .12em;
    }
    .program-page .program-hero h1 {
      margin: 0;
      font-size: clamp(1.875rem, 4vw, 3rem);
    }
    .program-page .program-hero h1::after {
      content: "";
      display: block;
      width: 3rem;
      height: 3px;
      margin-block: 1rem;
      background: var(--accent);
    }
    .program-page .program-lede {
      max-width: 74ch;
      margin-bottom: 1.4rem;
      color: #f1f5ff;
    }
    .program-page .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: .45rem;
      min-height: 44px;
      padding: .55rem .85rem;
      border-radius: .55rem;
      box-shadow: none;
      font-size: .9rem;
      line-height: 1.35;
    }
    .program-page .program-hero .btn:focus-visible { outline-color: #fff; }

    .program-page .program-content {
      max-width: 1100px;
      padding-block: clamp(1.75rem, 4vw, 3rem);
    }
    .program-page .program-header {
      display: flex;
      flex-wrap: wrap;
      align-items: flex-start;
      justify-content: space-between;
      gap: .5rem 1.25rem;
      margin-bottom: 1.25rem;
    }
    .program-page .program-header h2 {
      color: var(--brand);
      scroll-margin-top: 6rem;
    }
    .program-page .program-resources-copy,
    .program-page .program-overview {
      max-width: 74ch;
      margin: 0;
      color: var(--muted);
    }
    .program-page .program-overview { margin-bottom: .6rem; }
    .program-page .program-updated {
      margin: .25rem 0 0;
      color: var(--muted);
      font-size: .8125rem;
    }

    .program-page .lessons {
      counter-reset: lesson;
      display: grid;
      gap: 1rem;
      margin: 0;
      padding: 0;
      list-style: none;
    }
    .program-page .lesson-card {
      display: flex;
      min-width: 0;
      flex-direction: column;
      border: 1px solid var(--line);
      border-radius: .875rem;
      background: #fff;
    }
    .program-page .lesson-card:not(.lesson-card--starter) { counter-increment: lesson; }
    .program-page .lesson-cover {
      display: flex;
      min-height: 5rem;
      align-items: center;
      justify-content: space-between;
      gap: .5rem;
      padding: .75rem 1rem;
      border-bottom: 1px solid var(--line);
      border-radius: calc(.875rem - 1px) calc(.875rem - 1px) 0 0;
      background: var(--program-surface);
      color: var(--brand);
    }
    .program-page .lesson-cover::before,
    .program-page .lesson-cover > span {
      padding-bottom: .35rem;
      border-bottom: 3px solid var(--accent);
      font: 800 2rem/1 "Merriweather", Georgia, serif;
    }
    .program-page .lesson-card:not(.lesson-card--starter) .lesson-cover::before {
      content: counter(lesson, decimal-leading-zero);
    }
    .program-page .lesson-cover > span { font-size: 1.15rem; }
    .program-page .lesson-cover::after,
    .program-page .lesson-download::before {
      content: "";
      flex: 0 0 auto;
      background: currentColor;
      mask: center / contain no-repeat;
    }
    .program-page .lesson-cover::after {
      width: 1.5rem;
      height: 1.5rem;
      mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 6a5 5 0 0 0-5-3H3v16h4a5 5 0 0 1 5 3 5 5 0 0 1 5-3h4V3h-4a5 5 0 0 0-5 3v16'/%3E%3C/svg%3E");
    }
    .program-page .lesson-body {
      display: flex;
      flex: 1;
      flex-direction: column;
      padding: 1rem;
    }
    .program-page .lesson-body h3 {
      color: var(--brand);
      font-size: 1.1875rem;
      line-height: 1.35;
    }
    .program-page .lesson-description {
      margin: 0 0 .8rem;
      font-size: .9375rem;
    }
    .program-page .lesson-meta {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: .3rem .6rem;
      margin: 0 0 1rem;
      color: var(--muted);
      font-size: .8125rem;
    }
    .program-page .lesson-format {
      padding: .05rem .35rem;
      border-radius: .25rem;
      background: var(--program-surface);
      color: var(--brand);
      font-weight: 800;
    }
    .program-page .lesson-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: .4rem;
      margin-top: auto;
    }
    .program-page .lesson-actions--bilingual {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      align-items: stretch;
    }
    .program-page .lesson-actions--bilingual .btn {
      gap: .3rem;
      padding-inline: .5rem;
      font-size: .8125rem;
    }
    .program-page .lesson-download {
      border-color: var(--brand);
      background: var(--brand);
      color: #fff;
      text-align: center;
    }
    .program-page .lesson-download:hover {
      border-color: #002875;
      background: #002875;
    }
    .program-page .lesson-download::before {
      width: 1rem;
      height: 1rem;
      mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4'/%3E%3C/svg%3E");
    }
    .program-page .lesson-status {
      padding: .25rem .55rem;
      border-radius: .25rem;
      background: var(--program-surface);
      color: var(--muted);
      font-size: .8125rem;
      font-weight: 600;
    }
    .program-page .program-disclaimer {
      margin-top: 1.75rem;
      padding-top: 1rem;
      border-top: 1px solid var(--line);
      color: var(--muted);
      font-size: .875rem;
    }
    .program-page .program-disclaimer h3 {
      color: var(--brand);
      font-size: 1rem;
    }
    .program-page .program-disclaimer p { margin: 0; }

    @media (max-width: 340px) {
      .program-page ~ .site-footer .footer-grid { grid-template-columns: 1fr; }
    }
    @media (min-width: 40rem) {
      .program-page .lessons { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (min-width: 60rem) {
      .program-page .lessons { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (prefers-reduced-motion: reduce) {
      .program-page .btn { transition: none; }
      .program-page .btn:active { transform: none; }
    }
  </style>

</head>
<body>
  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/header.php'; ?>

<main id="main" class="program-page">

  <section class="program-hero" aria-labelledby="program-title">
    <div class="container">
      <p class="program-kicker">EDUCATION · TAXPEDIA</p>
      <h1 id="program-title">EU Youth Tax Literacy Program</h1>
      <p class="program-lede"><?php echo itlp_e('program-lede'); ?></p>
      <a class="btn btn-primary" href="#tutte-le-lezioni">
        <?php echo itlp_e('explore'); ?> <span aria-hidden="true">↓</span>
      </a>
    </div>
  </section>

  <section class="container program-content" aria-labelledby="tutte-le-lezioni">
    <header class="program-header">
      <div>
        <h2 id="tutte-le-lezioni" tabindex="-1"><?php echo itlp_e('resources'); ?></h2>
        <p class="program-overview"><?php echo itlp_e('program-overview'); ?></p>
        <p class="program-resources-copy"><?php echo itlp_e('download_p'); ?></p>
      </div>
      <p class="program-updated"><strong><?php echo itlp_e('update'); ?></strong> <time datetime="2026-12-08"> 08/12/2026</time></p>
    </header>

    <ul class="lessons" role="list">
      <li class="lesson-card lesson-card--starter">
        <div class="lesson-cover" aria-hidden="true"><span>Starter Pack</span></div>
        <div class="lesson-body">
          <h3 id="lesson-starter"><?php echo itlp_e('Starter-title'); ?></h3>
          <p class="lesson-description"><?php echo itlp_e('Starter-description'); ?></p>
          <p class="lesson-meta">
            <span><strong><?php echo itlp_e('feature1'); ?></strong><?php echo itlp_e('feature2'); ?></span>
            <span><strong><?php echo itlp_e('feature3'); ?></strong> IT</span>
            <span class="lesson-format">PDF</span>
          </p>
          <div class="lesson-actions">
            <a class="btn lesson-download" href="/tools/downloads/TAXpedia_Tasse101.pdf" hreflang="it" download aria-describedby="lesson-starter"><?php echo itlp_e('download_pdf'); ?></a>
          </div>
        </div>
      </li>

      <li class="lesson-card">
        <div class="lesson-cover" aria-hidden="true"></div>
        <div class="lesson-body">
          <h3 id="lesson-irpef"><?php echo itlp_e('IRPEF-title'); ?></h3>
          <p class="lesson-description">
            <?php echo itlp_e('IRPEF-description'); ?>
          </p>
          <p class="lesson-meta">
            <span><strong><?php echo itlp_e('feature1'); ?></strong><?php echo itlp_e('feature2'); ?></span>
            <span><strong><?php echo itlp_e('feature3'); ?></strong> IT</span>
            <span class="lesson-format">PDF</span>
          </p>
          <div class="lesson-actions">
            <a class="btn lesson-download" href="/tools/downloads/TAXpedia_IRPEF.pdf" hreflang="it" download aria-describedby="lesson-irpef"><?php echo itlp_e('download_pdf'); ?></a>
          </div>
        </div>
      </li>

      <li class="lesson-card">
        <div class="lesson-cover" aria-hidden="true"></div>
        <div class="lesson-body">
          <h3 id="lesson-iva"><?php echo itlp_e('IVA-title'); ?></h3>
          <p class="lesson-description">
            <?php echo itlp_e('IVA-description'); ?>
          </p>
          <p class="lesson-meta">
            <span><strong><?php echo itlp_e('feature1'); ?></strong><?php echo itlp_e('feature2'); ?></span>
            <span><strong><?php echo itlp_e('feature3'); ?></strong> IT</span>
            <span class="lesson-format">PDF</span>
          </p>
          <div class="lesson-actions">
            <a class="btn lesson-download" href="/tools/downloads/TAXpedia_IVA.pdf" hreflang="it" download aria-describedby="lesson-iva"><?php echo itlp_e('download_pdf'); ?></a>
          </div>
        </div>
      </li>

      <li class="lesson-card">
        <div class="lesson-cover" aria-hidden="true"></div>
        <div class="lesson-body">
          <h3 id="lesson-eu"><?php echo itlp_e('EU-title'); ?></h3>
          <p class="lesson-description">
            <?php echo itlp_e('EU-description'); ?>
          </p>
          <p class="lesson-meta">
            <span><strong><?php echo itlp_e('feature1'); ?></strong><?php echo itlp_e('feature2'); ?></span>
            <span><strong><?php echo itlp_e('feature3'); ?></strong> IT, EN</span>
            <span class="lesson-format">PDF</span>
          </p>
          <div class="lesson-actions lesson-actions--bilingual">
            <a class="btn lesson-download" href="/tools/downloads/TAXpedia_Bilancio_UE.pdf" hreflang="it" aria-label="<?php echo itlp_e('download_pdf_it'); ?>" download aria-describedby="lesson-eu"><span><?php echo itlp_e('download_pdf'); ?> <span aria-hidden="true">· IT</span></span></a>
            <a class="btn lesson-download" href="/tools/downloads/TAXpedia_EU_Budget.pdf" hreflang="en" aria-label="<?php echo itlp_e('download_pdf_en'); ?>" download aria-describedby="lesson-eu"><span><?php echo itlp_e('download_pdf'); ?> <span aria-hidden="true">· EN</span></span></a>
          </div>
        </div>
      </li>

      <li class="lesson-card">
        <div class="lesson-cover" aria-hidden="true"></div>
        <div class="lesson-body">
          <h3 id="lesson-debt"><?php echo itlp_e('DEBT-title'); ?></h3>
          <p class="lesson-description">
            <?php echo itlp_e('DEBT-description'); ?>
          </p>
          <p class="lesson-meta">
            <span><strong><?php echo itlp_e('feature1'); ?></strong><?php echo itlp_e('DEBT-feature'); ?></span>
            <span><strong><?php echo itlp_e('feature3'); ?></strong> IT</span>
            <span class="lesson-format">PDF</span>
          </p>
          <div class="lesson-actions">
            <a class="btn lesson-download" href="/tools/downloads/TAXpedia_Debito_Pubblico.pdf" hreflang="it" download aria-describedby="lesson-debt"><?php echo itlp_e('download_pdf'); ?></a>
          </div>
        </div>
      </li>

      <li class="lesson-card">
        <div class="lesson-cover" aria-hidden="true"></div>
        <div class="lesson-body">
          <h3 id="lesson-state-budget"><?php echo itlp_e('STATE-BUDGET-title'); ?></h3>
          <p class="lesson-description">
            <?php echo itlp_e('STATE-BUDGET-description'); ?>
          </p>
          <p class="lesson-meta">
            <span><strong><?php echo itlp_e('feature1'); ?></strong><?php echo itlp_e('STATE-BUDGET-feature'); ?></span>
            <span><strong><?php echo itlp_e('feature3'); ?></strong> IT</span>
            <span class="lesson-format">PDF</span>
          </p>
          <div class="lesson-actions">
            <a class="btn lesson-download" href="/tools/downloads/TAXpedia_Bilancio_Stato.pdf" hreflang="it" download aria-describedby="lesson-state-budget"><?php echo itlp_e('download_pdf'); ?></a>
          </div>
        </div>
      </li>

      <li class="lesson-card">
        <div class="lesson-cover" aria-hidden="true"></div>
        <div class="lesson-body">
          <h3 id="lesson-public-spending"><?php echo itlp_e('PUBLIC-SPENDING-title'); ?></h3>
          <p class="lesson-description">
            <?php echo itlp_e('PUBLIC-SPENDING-description'); ?>
          </p>
          <p class="lesson-meta">
            <span><strong><?php echo itlp_e('feature1'); ?></strong><?php echo itlp_e('PUBLIC-SPENDING-feature'); ?></span>
            <span><strong><?php echo itlp_e('feature3'); ?></strong> IT</span>
            <span class="lesson-format">PDF</span>
          </p>
          <div class="lesson-actions">
            <a class="btn lesson-download" href="/tools/downloads/TAXpedia_Spesa_pubblica.pdf" hreflang="it" download aria-describedby="lesson-public-spending"><?php echo itlp_e('download_pdf'); ?></a>
          </div>
        </div>
      </li>

      <li class="lesson-card">
        <div class="lesson-cover" aria-hidden="true"></div>
        <div class="lesson-body">
          <h3 id="lesson-local-finance"><?php echo itlp_e('LOCAL-FINANCE-title'); ?></h3>
          <p class="lesson-description">
            <?php echo itlp_e('LOCAL-FINANCE-description'); ?>
          </p>
          <p class="lesson-meta">
            <span><strong><?php echo itlp_e('feature1'); ?></strong><?php echo itlp_e('LOCAL-FINANCE-feature'); ?></span>
            <span><strong><?php echo itlp_e('feature3'); ?></strong> IT</span>
            <span class="lesson-format">PDF</span>
          </p>
          <div class="lesson-actions">
            <a class="btn lesson-download" href="/tools/downloads/TAXpedia_FinanzaLocale.pdf" hreflang="it" download aria-describedby="lesson-local-finance"><?php echo itlp_e('download_pdf'); ?></a>
          </div>
        </div>
      </li>

      <li class="lesson-card">
        <div class="lesson-cover" aria-hidden="true"></div>
        <div class="lesson-body">
          <h3 id="lesson-eu-funds"><?php echo itlp_e('EU-FUNDS-title'); ?></h3>
          <p class="lesson-description">
            <?php echo itlp_e('EU-FUNDS-description'); ?>
          </p>
          <p class="lesson-meta">
            <span><strong><?php echo itlp_e('feature1'); ?></strong><?php echo itlp_e('EU-FUNDS-feature'); ?></span>
            <span><strong><?php echo itlp_e('feature3'); ?></strong> IT</span>
          </p>
          <div class="lesson-actions">
            <span class="lesson-status"><?php echo itlp_e('soon'); ?></span>
          </div>
        </div>
      </li>

      <li class="lesson-card">
        <div class="lesson-cover" aria-hidden="true"></div>
        <div class="lesson-body">
          <h3 id="lesson-economic-data"><?php echo itlp_e('ECONOMIC-DATA-title'); ?></h3>
          <p class="lesson-description">
            <?php echo itlp_e('ECONOMIC-DATA-description'); ?>
          </p>
          <p class="lesson-meta">
            <span><strong><?php echo itlp_e('feature1'); ?></strong><?php echo itlp_e('ECONOMIC-DATA-feature'); ?></span>
            <span><strong><?php echo itlp_e('feature3'); ?></strong> IT</span>
          </p>
          <div class="lesson-actions">
            <span class="lesson-status"><?php echo itlp_e('soon'); ?></span>
          </div>
        </div>
      </li>
    </ul>

    <aside class="program-disclaimer" aria-labelledby="program-disclaimer-title">
      <h3 id="program-disclaimer-title">Disclaimer</h3>
      <p><?php echo itlp_e('disclaimer'); ?></p>
    </aside>
  </section>
</main>

  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
</body>
</html>
