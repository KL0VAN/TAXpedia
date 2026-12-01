<?php
// Suggested location: /opencall/europa-sotto-casa.php
$CALL_EMAIL = 'contributors@taxpedia.eu';
$siteRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
require_once $siteRoot . '/i18n/i18n.php';

if (!function_exists('tpl_article_get_lang')) {
  function tpl_article_get_lang() {
    if (function_exists('tp_lang')) {
      return tp_lang();
    }

    $lang = 'it';
    if (isset($_GET['lang'])) {
      $lang = strtolower(trim((string) $_GET['lang']));
    } elseif (isset($_COOKIE['tp_lang'])) {
      $lang = strtolower(trim((string) $_COOKIE['tp_lang']));
    }

    return in_array($lang, array('it', 'en'), true) ? $lang : 'it';
  }
}

$TPL_ARTICLE_LANG = tpl_article_get_lang();
$call_logo = $TPL_ARTICLE_LANG === 'en'
  ? ['file' => 'europe-on-your-doorstep-eng.png', 'width' => 1920, 'height' => 819]
  : ['file' => 'europa-alla-tua-porta-it.png', 'width' => 1916, 'height' => 821];

if (!function_exists('tpl_article_h')) {
  function tpl_article_h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
  }
}

$TPL_ARTICLE_I18N = array(
'it' => array(
'title' => 'L’Europa sotto casa — Open call | TAXpedia',
'meta_desc' => 'Racconta come le risorse europee trasformano il tuo territorio. La call TAXpedia per giovani contributori, studenti universitari e non.',
'h2' => 'L’Europa sotto casa',
'subtitle' => 'Storie, risorse e trasformazioni nei territori europei.',
'updated' => 'Open call per contributori',
'author' => 'A cura della redazione TAXpedia',
'body' => '<section class="article-section" id="tema"><h3>L’Europa si racconta anche da vicino</h3><p>Una linea di tram, una scuola rinnovata, un percorso di formazione, un edificio restituito alla comunità. Le risorse europee possono entrare nella vita quotidiana attraverso interventi molto diversi, spesso poco conosciuti.</p><p>Con <strong>L’Europa sotto casa</strong>, TAXpedia invita nuovi contributori a raccontare un progetto del proprio territorio: da quale bisogno nasce, come viene finanziato e che cosa cambia per le persone.</p><p>Cerchiamo storie documentate, capaci di spiegare sia i risultati sia i limiti: ritardi, difficoltà di accesso e obiettivi non raggiunti fanno parte del racconto.</p><p><strong>La domanda guida:</strong> Che cosa cambia nel tuo territorio grazie alle risorse europee? Quanto è stato finanziato, chi ne beneficia e che cosa resta da migliorare?</p></section>
<section class="article-section" id="destinatari"><h3>A chi si rivolge</h3><p>La call si rivolge soprattutto a giovani, studenti universitari e non, giovani lavoratori e persone interessate all’Europa e alla vita dei territori.</p><p>Non sono richiesti titoli di studio specifici, iscrizione universitaria o precedenti esperienze giornalistiche. Puoi proporre un articolo anche se è la prima volta che scrivi per una pubblicazione.</p><p>Puoi partecipare individualmente o insieme ad altre persone, con un singolo contributo e senza un impegno continuativo nella redazione. Non sono previsti vincoli di cittadinanza o residenza: conta la pertinenza della proposta.</p></section>
<section class="article-section" id="argomenti"><h3>Da dove puoi partire</h3><ul><li><strong>Mobilità:</strong> trasporto pubblico, ferrovie locali e percorsi ciclabili.</li><li><strong>Spazi e servizi:</strong> scuole, biblioteche e riqualificazione dei quartieri.</li><li><strong>Ambiente ed energia:</strong> recupero ambientale, efficienza energetica e prevenzione dei rischi.</li><li><strong>Formazione e lavoro:</strong> corsi, opportunità e percorsi di inserimento.</li><li><strong>Imprese e territori:</strong> innovazione, aree rurali e servizi nelle zone periferiche.</li></ul><p>Sono esempi, non categorie obbligatorie. Il caso può riguardare qualsiasi paese dell’Unione europea, purché il collegamento con risorse o programmi europei sia verificabile.</p></section>
<section class="article-section" id="candidatura"><h3>Prima fase: proponi la tua idea</h3><p>Per partecipare non serve un articolo già scritto. Prepara:</p><ol><li><strong>Un abstract di 150–250 parole</strong>, con titolo provvisorio, luogo o progetto scelto, domanda centrale e taglio dell’articolo.</li><li><strong>Una breve presentazione</strong> di te e del tuo interesse per l’argomento. Non serve un curriculum.</li><li><strong>Due o tre fonti iniziali</strong>, preferibilmente documenti, dati o pagine ufficiali, con i relativi link.</li></ol><p>Invia l’abstract nella lingua originale e in inglese. Se scrivi direttamente in inglese, è sufficiente una sola versione. Indica nome e contatto email di tutti gli autori. Le proposte saranno valutate per coerenza con il tema, chiarezza, qualità delle fonti, originalità e fattibilità.</p></section>
<section class="article-section" id="articolo"><h3>Seconda fase: dall’idea all’articolo</h3><p>Per le proposte selezionate, il percorso previsto è il seguente:</p><ol><li><strong>Confronto con la redazione.</strong> Si concordano domanda centrale, struttura, referente e termine di consegna.</li><li><strong>Stesura.</strong> Prepara e invia alla redazione un articolo indicativamente di 800–1.200 parole, escluse le fonti, nella lingua originale e in inglese. Se scrivi direttamente in inglese, è sufficiente una sola versione. Eventuali variazioni si concordano con il referente.</li><li><strong>Revisione.</strong> La redazione verifica chiarezza, dati e fonti e propone eventuali integrazioni.</li><li><strong>Versione finale.</strong> L’autore recepisce le modifiche concordate e aggiorna entrambe le versioni linguistiche.</li><li><strong>Pubblicazione.</strong> Dopo l’approvazione editoriale, l’articolo viene pubblicato sul sito e sui nostri canali social.</li></ol><p>L’accettazione dell’abstract permette di accedere alla fase di sviluppo. La pubblicazione dipende dalla valutazione del testo finale e dal completamento della revisione.</p><p><strong>Accordo editoriale.</strong> Prima dell’avvio della stesura, TAXpedia e gli autori selezionati definiranno un accordo editoriale che specificherà le modalità della collaborazione, le condizioni di pubblicazione e gli aspetti relativi all’utilizzo dei contenuti. L’accordo sarà condiviso con i contributori prima dell’inizio del lavoro.</p><p><strong>Riconoscimento degli autori.</strong> Gli articoli approvati saranno pubblicati sul sito di TAXpedia con indicazione degli autori e una breve biografia. I contributi potranno inoltre essere valorizzati attraverso i canali social del progetto.</p></section>
<section class="article-section" id="criteri"><h3>Che cosa deve raccontare l’articolo</h3><p>Parti dal bisogno del territorio, spiega l’intervento e ricostruisci l’origine delle risorse. Distingui il costo totale dalla quota europea e gli obiettivi annunciati dai risultati documentati.</p><p>Usa un linguaggio accessibile e collega le fonti ai dati citati. Quando un’informazione non è disponibile, segnalalo. Interviste e fotografie sono facoltative; le immagini devono avere crediti e autorizzazioni all’uso.</p><p>Il contributo deve essere originale. Segnala eventuali pubblicazioni precedenti, affiliazioni o interessi legati al progetto raccontato. L’autore resta responsabile dell’accuratezza di testo, traduzioni e fonti, anche quando utilizza strumenti di intelligenza artificiale.</p></section>',
'contact_title' => 'Come inviare la proposta',
'send' => 'Invia il tuo abstract',
'hero_cta' => 'Proponi il tuo articolo',
'logo_alt' => 'Logo L’Europa sotto casa — un programma TAXpedia',
'subject' => 'Open call — L’Europa sotto casa — Proposta articolo',
'nav' => 'In questa pagina',
'links' => ['tema' => 'Il tema', 'destinatari' => 'Destinatari', 'argomenti' => 'Argomenti', 'candidatura' => 'Candidatura', 'articolo' => 'Seconda fase', 'criteri' => 'Criteri editoriali'],
'contact' => 'Invia abstract, presentazione e fonti iniziali a:',
),
'en' => array(
'title' => 'Europe on Your Doorstep — Open call | TAXpedia',
'meta_desc' => 'Tell the story of European funding in your community. TAXpedia’s call for young contributors, including students and people outside higher education.',
'h2' => 'Europe on Your Doorstep',
'subtitle' => 'Stories, funding and change in European communities.',
'updated' => 'Open call for contributors',
'author' => 'By the TAXpedia editorial team',
'body' => '<section class="article-section" id="tema"><h3>Europe, seen up close</h3><p>A tram line, a renovated school, a training programme, a building brought back into community use. European funding can reach everyday life through many different projects, often with little public recognition.</p><p>With <strong>Europe on Your Doorstep</strong>, TAXpedia invites new contributors to explore a project in their area: the need behind it, how it is funded and what changes for people.</p><p>We welcome evidence-based stories covering achievements and limitations alike, including delays, barriers to access and unmet objectives.</p><p><strong>The guiding question:</strong> What changes in your area thanks to European funding? How much was allocated, who benefits and what still needs improvement?</p></section>
<section class="article-section" id="destinatari"><h3>Who can take part?</h3><p>The call is primarily aimed at young people, including university students, people outside higher education, young workers and anyone interested in Europe and local communities.</p><p>No specific qualification, university enrolment or previous journalism experience is required. You can pitch an article even if this would be your first publication.</p><p>You may contribute individually or with co-authors, submitting a single article without joining the editorial team on an ongoing basis. There are no citizenship or residency restrictions: the relevance of your proposal is what matters.</p></section>
<section class="article-section" id="argomenti"><h3>Where to start</h3><ul><li><strong>Mobility:</strong> public transport, local railways and cycling routes.</li><li><strong>Spaces and services:</strong> schools, libraries and neighbourhood regeneration.</li><li><strong>Environment and energy:</strong> environmental restoration, energy efficiency and risk prevention.</li><li><strong>Education and work:</strong> training, opportunities and employment programmes.</li><li><strong>Businesses and regions:</strong> innovation, rural areas and services in peripheral communities.</li></ul><p>These are examples, not mandatory categories. Your case may concern any EU country, provided its connection to European funding or programmes can be verified.</p></section>
<section class="article-section" id="candidatura"><h3>Stage one: pitch your idea</h3><p>You do not need a finished article to apply. Prepare:</p><ol><li><strong>A 150–250-word abstract</strong> including a working title, your chosen place or project, the central question and your proposed angle.</li><li><strong>A short introduction</strong> about yourself and your interest in the topic. A CV is not required.</li><li><strong>Two or three initial sources</strong>, preferably official documents, data or webpages, with links.</li></ol><p>Submit your abstract in its original language and in English. If you write directly in English, only one version is needed. Include the names and email contacts of all authors. Proposals will be assessed for relevance, clarity, source quality, originality and feasibility.</p></section>
<section class="article-section" id="articolo"><h3>Stage two: from idea to article</h3><p>For selected proposals, the planned process is:</p><ol><li><strong>Editorial discussion.</strong> Agree on the central question, outline, editorial contact and delivery date.</li><li><strong>Writing.</strong> Prepare an article of approximately 800–1,200 words, excluding sources, in the original language and in English, and send both versions to the editorial team. If you write directly in English, only one version is needed. Variations can be agreed with your editor.</li><li><strong>Review.</strong> The team checks clarity, data and sources and suggests any additions.</li><li><strong>Final version.</strong> The author incorporates agreed changes and updates both language versions.</li><li><strong>Publication.</strong> Following editorial approval, the article is published on our website and social media channels.</li></ol><p>Acceptance of an abstract gives access to the development stage. Publication depends on the assessment of the final text and completion of the review process.</p><p><strong>Editorial agreement.</strong> Before the writing process begins, TAXpedia and the selected contributors will establish an editorial agreement outlining the terms of collaboration, publication conditions and the use of submitted content. The agreement will be shared with contributors before work begins.</p><p><strong>Author recognition.</strong> Approved articles will be published on the TAXpedia website with author attribution and a short biography. Contributions may also be featured across the project’s social media channels.</p></section>
<section class="article-section" id="criteri"><h3>What should your article explain?</h3><p>Start with a local need, explain the project and trace its funding. Distinguish the total cost from the EU contribution, and announced objectives from documented results.</p><p>Use accessible language and link sources to the figures you cite. Identify information gaps. Interviews and photographs are optional; images must include credits and permission for use.</p><p>Your contribution must be original. Disclose previous publication, affiliations or interests connected to the project. Authors remain responsible for the accuracy of their text, translations and sources, including when using AI tools.</p></section>',
'contact_title' => 'How to submit your proposal',
'send' => 'Send your abstract',
'hero_cta' => 'Submit your proposal',
'logo_alt' => 'Europe on Your Doorstep — a TAXpedia programme logo',
'subject' => 'Open call — Europe on Your Doorstep — Article proposal',
'nav' => 'On this page',
'links' => ['tema' => 'The theme', 'destinatari' => 'Who can apply', 'argomenti' => 'Topics', 'candidatura' => 'Your proposal', 'articolo' => 'Stage two', 'criteri' => 'Editorial criteria'],
'contact' => 'Send your abstract, introduction and initial sources to:',
),
);

if (!function_exists('tpl_article_t')) {
  function tpl_article_t($key) {
    global $TPL_ARTICLE_LANG, $TPL_ARTICLE_I18N;

    if (isset($TPL_ARTICLE_I18N[$TPL_ARTICLE_LANG][$key])) {
      return $TPL_ARTICLE_I18N[$TPL_ARTICLE_LANG][$key];
    }
    if (isset($TPL_ARTICLE_I18N['it'][$key])) {
      return $TPL_ARTICLE_I18N['it'][$key];
    }

    return '';
  }
}

if (!function_exists('tpl_article_e')) {
  function tpl_article_e($key) {
    return tpl_article_h(tpl_article_t($key));
  }
}
?>
<!doctype html>
<html lang="<?php echo tpl_article_h($TPL_ARTICLE_LANG); ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?php echo tpl_article_e('title'); ?></title>
  <meta name="description" content="<?php echo tpl_article_e('meta_desc'); ?>"/>

  <link rel="icon" href="/imm/logoT.png" type="image/png">
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;800&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/styleIndex.css"/>


  <style>
    #main.call-page {
      width: 100%;
      max-width: 1200px;
      margin-inline: auto;
      padding: clamp(1.75rem, 3.8vw, 3.25rem) clamp(1.125rem, 4vw, 2.5rem) 4rem;
      text-align: left;
    }

    .call-page .call-hero {
      padding-bottom: 1.75rem;
    }

    .call-page .call-programme-logo {
      display: block;
      width: min(100%, clamp(280px, 33vw, 390px));
      height: auto;
      margin-bottom: 1.125rem;
    }

    .call-page .call-meta {
      margin: 0 0 .45rem;
      color: var(--muted);
      font-size: .875rem;
      font-weight: 800;
      letter-spacing: .07em;
      text-transform: uppercase;
    }

    .call-page .call-hero h1 {
      max-width: 20ch;
      margin: 0 0 .875rem;
      color: var(--brand);
      font-size: clamp(2.1rem, 4.4vw, 3.8rem);
      line-height: 1.12;
    }

    .call-page .call-hero h1::after,
    .call-page .article-section h3::after {
      content: "";
      display: block;
      width: 50px;
      height: 3px;
      margin-top: .65rem;
      background: var(--accent);
    }

    .call-page .call-subtitle {
      max-width: 60ch;
      margin: 0 0 1.25rem;
      color: var(--muted);
      font-size: clamp(1.05rem, 2vw, 1.3rem);
      line-height: 1.55;
    }

    .call-page .call-button {
      border-radius: 8px;
      box-shadow: none;
    }

    .call-page .call-nav {
      padding-block: 1.125rem;
      border-block: 1px solid var(--line);
    }

    .call-page .call-nav-label {
      display: block;
      margin-bottom: .65rem;
      color: var(--muted);
      font-size: .83rem;
      font-weight: 800;
    }

    .call-page .call-nav-list {
      display: flex;
      flex-wrap: wrap;
      gap: .55rem;
      margin: 0;
      padding: 0;
      list-style: none;
    }

    .call-page .call-nav a {
      display: inline-flex;
      align-items: center;
      min-height: 42px;
      padding: .5rem .85rem;
      border: 1px solid #becce0;
      border-radius: 7px;
      background: #fff;
      color: var(--brand);
      font-size: .875rem;
      font-weight: 600;
      text-decoration: none;
    }

    .call-page .call-nav a:hover {
      border-color: var(--brand);
      background: #f3f6fb;
    }

    .call-page .call-nav a:active {
      background: #e6eefb;
    }

    .call-page a:focus-visible {
      outline: 2px solid var(--brand);
      outline-offset: 3px;
    }

    .call-page .call-content {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0 clamp(1rem, 3vw, 2rem);
    }

    .call-page .article-section {
      grid-column: 1 / -1;
      min-width: 0;
      margin: 0;
      padding-block: clamp(1.6rem, 3.6vw, 2.5rem);
      border-bottom: 1px solid var(--line);
      /* The shared sticky header is about 69px tall. */
      scroll-margin-top: 6rem;
    }

    .call-page .article-section h3 {
      margin: 0 0 1.125rem;
      color: var(--brand);
      font-size: clamp(1.25rem, 2.2vw, 1.65rem);
      line-height: 1.32;
    }

    .call-page .article-section :is(p, li) {
      line-height: 1.75;
    }

    .call-page .article-section p {
      max-width: 75ch;
      margin: 0 0 .9rem;
    }

    .call-page .article-section p:last-child {
      margin-bottom: 0;
    }

    .call-page .article-section :is(ul, ol) {
      margin: 0 0 1rem;
      padding-left: 1.4rem;
    }

    .call-page .article-section li + li {
      margin-top: .65rem;
    }

    .call-page .article-section li::marker {
      color: var(--brand);
      font-weight: 800;
    }

    .call-page #tema {
      display: grid;
      grid-template-columns: minmax(0, .85fr) minmax(0, 2fr);
      column-gap: clamp(1.5rem, 4vw, 3.5rem);
      border: 0;
    }

    .call-page #tema h3 {
      grid-row: 1 / span 4;
    }

    .call-page #tema p {
      grid-column: 2;
    }

    .call-page #tema p:last-child {
      padding: .8rem 1rem;
      border-left: 3px solid var(--accent);
      background: #f8fafc;
    }

    .call-page :is(#destinatari, #argomenti) {
      grid-column: auto;
      padding: clamp(1rem, 2.4vw, 1.5rem);
      border: 1px solid var(--line);
      border-radius: 10px;
      background: #f8fafc;
    }

    .call-page #argomenti ul {
      margin-bottom: .875rem;
    }

    .call-page #candidatura ol {
      max-width: 75ch;
    }

    .call-page #articolo ol {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: .8rem;
      margin-block: 1rem 1.25rem;
      padding: 0;
      counter-reset: editorial-step;
    }

    .call-page #articolo ol > li {
      position: relative;
      margin: 0;
      padding: .85rem .95rem .95rem 3.15rem;
      border: 1px solid var(--line);
      border-radius: 8px;
      counter-increment: editorial-step;
    }

    .call-page #articolo ol > li::marker {
      content: "";
    }

    .call-page #articolo ol > li::before {
      position: absolute;
      top: .85rem;
      left: .85rem;
      display: grid;
      place-items: center;
      width: 1.65rem;
      height: 1.65rem;
      border-radius: 50%;
      background: var(--brand);
      color: #fff;
      font-size: .85rem;
      font-weight: 800;
      content: counter(editorial-step);
      content: counter(editorial-step) / "";
    }

    .call-page #articolo ol strong {
      display: block;
      margin-bottom: .18rem;
      color: var(--brand);
    }

    .call-page #criteri {
      border-bottom: 0;
    }

    .call-page #invio {
      padding: clamp(1.125rem, 3vw, 1.875rem);
      border: 1px solid var(--line);
      border-left: 3px solid var(--accent);
      border-radius: 8px;
      background: #f8fafc;
    }

    .call-page #invio strong {
      overflow-wrap: anywhere;
    }

    .call-page .call-credit {
      margin: 1rem 0 0;
      color: var(--muted);
      font-size: .85rem;
    }

    @media (max-width: 960px) {
      .call-page #articolo ol {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 700px) {
      .call-page .call-content,
      .call-page #articolo ol {
        grid-template-columns: minmax(0, 1fr);
      }

      .call-page #tema {
        display: block;
      }

      .call-page #argomenti {
        margin-top: .875rem;
      }
    }

    @media (max-width: 340px) {
      .call-page ~ .site-footer .footer-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (prefers-reduced-motion: no-preference) {
      html:has(.call-page) {
        scroll-behavior: smooth;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .call-page .call-button {
        transition: none;
      }

      .call-page .call-button:active {
        transform: none;
      }
    }
  </style>
</head>

<body>
  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/header.php'; ?>

  <main class="call-page" id="main">
    <div class="call-layout">
      <header class="call-hero">
        <img class="call-programme-logo" src="/aboutus/imm/logo/<?php echo tpl_article_h($call_logo['file']); ?>" alt="<?php echo tpl_article_e('logo_alt'); ?>" width="<?php echo $call_logo['width']; ?>" height="<?php echo $call_logo['height']; ?>" decoding="async">
        <p class="call-meta">
          <small><?php echo tpl_article_e('updated'); ?></small>
        </p>
        <h1>
          <?php echo tpl_article_e('h2'); ?>
        </h1>
        <p class="call-subtitle">
          <?php echo tpl_article_e('subtitle'); ?>
        </p>
        <a class="btn btn-primary call-button" href="#invio"><?php echo tpl_article_e('hero_cta'); ?></a>
      </header>

      <nav class="call-nav" aria-labelledby="call-nav-label">
        <span class="call-nav-label" id="call-nav-label"><?php echo tpl_article_e('nav'); ?></span>
        <ul class="call-nav-list">
          <?php foreach (tpl_article_t('links') as $section_id => $label): ?>
            <li><a href="#<?php echo tpl_article_h($section_id); ?>"><?php echo tpl_article_h($label); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <div class="call-content">
        <?php echo tpl_article_t('body'); ?>
      </div>
      <section class="article-section call-note" id="invio">
        <h3><?php echo tpl_article_e('contact_title'); ?></h3>
        <p><?php echo tpl_article_e('contact'); ?> <strong><?php echo tpl_article_h($CALL_EMAIL); ?></strong></p>
        <a class="btn btn-primary call-button" href="<?php echo tpl_article_h('mailto:' . $CALL_EMAIL . '?subject=' . rawurlencode(tpl_article_t('subject'))); ?>"><?php echo tpl_article_e('send'); ?></a>
      </section>

      <?php if (tpl_article_t('author') !== ''): ?>
        <p class="call-credit"><?php echo tpl_article_t('author'); ?></p>
      <?php endif; ?>

    </div>
  </main>

  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>

  <!-- Default Statcounter code for https://www.taxpedia.eu/ -->
  <script type="text/javascript">
  var sc_project=13170178;
  var sc_invisible=1;
  var sc_security="f093464a";
  </script>
  <script type="text/javascript" src="https://www.statcounter.com/counter/counter.js" async></script>
  <noscript><div class="statcounter"><a title="hit counter" href="https://statcounter.com/" target="_blank" rel="noopener"><img class="statcounter" src="https://c.statcounter.com/13170178/0/f093464a/1/" alt="hit counter" referrerpolicy="no-referrer-when-downgrade"></a></div></noscript>
  <!-- End of Statcounter Code -->
</body>
</html>
