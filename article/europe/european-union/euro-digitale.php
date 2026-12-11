<?php
$root = dirname(__DIR__, 3);
require_once $root . '/i18n/i18n.php';
require_once $root . '/article/article_helpers.php';

$lang = tp_lang();
$article = array_column(tp_article_registry(), null, 'id')['article_eu_euro_digitale'] ?? null;
if ($article === null) {
  http_response_code(404);
  exit;
}

$title = tp_article_text($article, 'title', $lang);
$description = tp_article_text($article, 'excerpt', $lang);
$date = tp_article_text($article, 'date', $lang);
$author = tp_article_authors()[$article['authors'][0]];
$paymentsChart = $lang === 'en'
  ? ['src' => '/article/thumbs/beyond-cash-TAXpedia_eurozone-payments_2016_2026-en.png', 'width' => 1774, 'height' => 887]
  : ['src' => '/article/thumbs/beyond-cash-TAXpedia_pagamenti_Eurozona_2016_2026.png', 'width' => 2400, 'height' => 1350];
$text = [
  'it' => [
    'date' => 'Pubblicato il',
    'sources' => 'Fonti',
    'payments_caption' => 'Quote delle transazioni nei punti vendita dell’area euro per metodo di pagamento, 2016–2026.',
    'payments_source' => 'Fonte: BCE, SPACE 2026, grafico 5a.',
    'payments_alt' => 'Grafico a linee: dal 2016 al 2026 i contanti passano dal 79% al 44% e le carte dal 19% al 45%. I pagamenti mobile passano dall’1% del 2019 al 9% del 2026.',
    'payments_open' => 'Apri l’infografica a grandezza originale',
    'sections' => [
      ['Dal contante ai pagamenti digitali', <<<'TEXT'
Se possiamo già pagare con carte, bonifici e smartphone, perché abbiamo bisogno di un euro digitale? Ormai è da oltre sei anni che si parla di questa nuova valuta, spesso però senza veramente riuscire a comprendere il suo funzionamento e le ragioni della sua introduzione. Negli ultimi anni abbiamo assistito ad un progressivo cambiamento nel metodo dei pagamenti effettuati in Europa, con una riduzione del contante nei pagamenti quotidiani nel periodo compreso dal 2016 al 2026 pari al 35% e un aumento del 26% nell’adozione della carta come metodo preferito dai cittadini. Possiamo quindi intuire che il trend negli ultimi anni è stato quello della digitalizzazione, con la conseguente problematica di dover dipendere da sistemi di carte internazionali spesso gestiti da infrastrutture di paesi terzi.
TEXT, <<<'TEXT'
Prima di addentrarci nel fulcro del discorso, è opportuno fare una piccola digressione sul significato di “moneta della banca centrale”, ovvero la moneta pubblica che viene emessa da una banca centrale disponibile al pubblico attraverso banconote e monete per i pagamenti in contanti. In contrapposizione a questo vi è il concetto di “moneta privata”, creata dalle banche commerciali comprendente l’ammontare complessivo dei depositi dei conti correnti. Quotidianamente nei pagamenti vi è una costante conversione di queste due diverse monete, che permettono ai cittadini di compiere le diverse transazioni.
TEXT
      ],
      ["Cos'è l'euro digitale?", <<<'TEXT'
Ma effettivamente cos'è l’euro digitale? Seguendo la definizione del Consiglio europeo, sarebbe una forma digitale di "moneta della banca centrale" emessa dalla Banca centrale europea per essere utilizzata nei pagamenti al dettaglio accanto al contante fisico. Ciò sarebbe infatti una forma digitale di contante che permette al cittadino nel momento del pagamento di scegliere la modalità preferita. L’euro digitale inoltre funzionerebbe anche in contesti offline, permettendo a chiunque di usufruirne in contesti di blackout o problematiche legate alla connessione, permettendo una facile circolazione di questa moneta virtuale in qualsiasi contesto, con corso legale. Un altro aspetto fondamentale è il suo valore, che viene strettamente garantito dalla Banca centrale europea con un valore di scambio pari a quello dell’euro, rendendolo a tutti gli effetti paragonabile ad esso e distaccandosi totalmente dal concetto di criptovaluta. Per comprendere meglio questa distinzione facciamo un piccolo excursus sul significato di ciò. Le criptovalute sono valute digitali che utilizzano tecnologie crittografiche per garantire la sicurezza delle transazioni e che, generalmente, non vengono emesse né garantite da una banca centrale. Il loro valore quindi è determinato principalmente dall'incontro tra domanda e offerta sul mercato, risultando quindi soggetto a oscillazioni soventemente significative. L'euro digitale, al contrario, sarebbe emesso direttamente dall'Eurosistema e rappresenterebbe una forma di moneta pubblica, mantenendo sempre lo stesso valore dell'euro tradizionale.
TEXT
      ],
      ['Perché l’Europa vuole introdurlo?', <<<'TEXT'
Avendo affrontato la definizione, adesso capiamo perché effettivamente l’Unione Europea lo vuole introdurre. Essa infatti punta a creare un sistema di pagamento paneuropeo, utilizzabile in tutta l’area euro, con l’obiettivo di ridurre al minimo la dipendenza dei singoli stati da infrastrutture esterne alla zona euro. Infatti ad oggi la situazione nei singoli stati è che oltre il 60% di essi non ha un sistema nazionale di pagamento, dovendo spesso fare affidamento a sistemi come Mastercard o VISA (entrambe società statunitensi). Esempi di sistemi nazionali possono essere Bancomat, per l’Italia, o Bizum, utilizzato prevalentemente come metodo di trasferimento da due conti differenti in Spagna. Questi sistemi risultano essere utili, ma la problematica legata ad essi è che risultano essere adottati nei singoli stati o con accordi fra queste realtà, eliminando parzialmente il problema a livello nazionale, ma non fornendo una soluzione definitiva a livello europeo. Ma effettivamente perché tutto ciò è un problema? Possiamo scomporre il quesito in due tematiche principali: la prima è la dipendenza da un sistema di terzi esterno alla zona euro, già trattato nella parte antecedente, la seconda è relativa alle commissioni che vengono richieste, con un conseguente peso economico. Infatti per ogni pagamento effettuato le società che gestiscono i relativi pagamenti richiedono spesso una piccola percentuale sulla transazione. Essa, pur sembrando abbastanza esigua, risulta avere un peso abbastanza importante considerando tutta la zona euro. Infatti come affermato da Piero Cipollone, membro del Comitato esecutivo della BCE, in un discorso affrontato nella Banca nazionale slovena a luglio 2025, ogni anno vengono spesi più di tre miliardi di euro per processare i pagamenti con carte di debito internazionali. Ciò evidenzia un’importante fuoriuscita di denaro dal panorama europeo.
TEXT
      ],
      ['Quali vantaggi per cittadini e commercianti?', <<<'TEXT'
Ma effettivamente tutto ciò come funzionerebbe nella vita quotidiana e che vantaggi porterebbe per i cittadini? Il punto fondamentale è da riconoscere per i piccoli commercianti, che ad oggi sono tenuti a pagare delle commissioni in costante crescita per i metodi di pagamenti digitali attualmente utilizzati. Con l’introduzione dell’euro digitale uno degli obiettivi individuati dall’Ue sarebbe quello di ridurre le attuali commissioni pagate dai commercianti imponendo dei “tetti” più flessibili e bassi rispetto a quelli attuali. Questo risparmio sulle commissioni per i commercianti è stato stimato pari alla metà di quelle che ne pagano attualmente, come affermato sempre da Piero Cipollone durante un discorso svoltosi a Roma il 19/02/2026.
TEXT
      ],
      ['A che punto siamo?', <<<'TEXT'
Analizzato tutto il progetto, ad oggi effettivamente in che fase siamo? Il 2 dicembre la BCE ha pubblicato il suo ultimo rapporto sullo stato di avanzamento del progetto. Sul piano legislativo attualmente siamo nella fase dei triloghi, ovvero dei negoziati interistituzionali con il fine di trovare un accordo dal punto di vista del testo legislativo, con l’obiettivo di raggiungere un testo definitivo entro fine 2026. Dal punto di vista operativo invece si prevede di cominciare un progetto pilota della durata di 12 mesi entro la metà del 2027, con un numero ristretto di commercianti ed enti bancari coinvolti, con la possibilità di sperimentare tutto il sistema. Momentaneamente il programma è di completare la sperimentazione entro il 2028 con la conseguente possibile prima emissione dell’euro digitale rivolta a tutti i cittadini per il 2029. Queste date risultano indicative e non vincolanti, con possibili modifiche legate all’evoluzione dell’iter legislativo e dello sviluppo tecnico.
TEXT
      ],
    ],
  ],
  'en' => [
    'date' => 'Published on',
    'sources' => 'Sources',
    'payments_caption' => 'Shares of transactions at physical points of sale in the euro area by payment method, 2016–2026.',
    'payments_source' => 'Source: ECB, SPACE 2026, chart 5a.',
    'payments_alt' => 'Line chart: from 2016 to 2026, cash falls from 79% to 44% and cards rise from 19% to 45%. Mobile payments rise from 1% in 2019 to 9% in 2026.',
    'payments_open' => 'Open the full-size infographic',
    'sections' => [
      ['From cash to digital payments', <<<'TEXT'
If we can already pay with cards, bank transfers and smartphones, why do we need a digital euro? This new currency has been discussed for more than six years, yet how it would work and why it would be introduced are often poorly understood. In recent years, payment habits in Europe have gradually shifted: between 2016 and 2026, the use of cash for everyday payments fell by 35%, and the adoption of cards as consumers’ preferred payment method rose by 26%. The trend in recent years has therefore been towards digitalisation, raising the problem of reliance on international card schemes often run on payment infrastructure in third countries.
TEXT, <<<'TEXT'
Before getting to the heart of the matter, it is useful to clarify what “central bank money” means: public money issued by a central bank and available to the public in the form of banknotes and coins for cash payments. By contrast, “private money”, or commercial bank money, is created by commercial banks and comprises the total deposits held in current accounts. In everyday payments, these two forms of money are constantly converted into one another, enabling people to carry out different transactions.
TEXT
      ],
      ['What is the digital euro?', <<<'TEXT'
So what exactly is the digital euro? According to the European Council’s definition, it would be a digital form of “central bank money” issued by the European Central Bank for use in retail payments alongside physical cash. It would therefore be a digital form of cash that allows people to choose how they want to pay at the point of payment. The digital euro would also work offline, allowing anyone to use it during power outages or when there are connectivity problems. As legal tender, this digital money would be able to circulate easily in any context. Another key aspect is its value, which would be guaranteed by the European Central Bank at parity with the euro. This would make it equivalent to the euro in practice and clearly distinguish it from cryptocurrency. To understand the distinction, it helps to look briefly at what cryptocurrencies are. They are digital currencies that use cryptographic techniques to secure transactions and are generally neither issued nor guaranteed by a central bank. Their value is therefore determined primarily by supply and demand in the market and is often subject to significant fluctuations. The digital euro, by contrast, would be issued directly by the Eurosystem and would be a form of public money, always retaining the same value as the conventional euro.
TEXT
      ],
      ['Why does Europe want to introduce it?', <<<'TEXT'
Having established what the digital euro is, we can now look at why the European Union wants to introduce it. The EU aims to create a pan-European payment system that can be used throughout the euro area, with the goal of minimising individual countries’ reliance on infrastructure outside it. More than 60% of euro area countries currently lack a national payment scheme and often rely on schemes such as Mastercard or Visa, both US companies. Examples of national schemes include Bancomat in Italy and Bizum in Spain, primarily used to transfer money between different bank accounts. These systems are useful, but they operate within individual countries or through agreements between schemes. They therefore address part of the problem nationally without providing a lasting European solution. Why is that a problem? There are two main issues. The first is dependence on third-party systems outside the euro area, as discussed above. The second is the financial cost of the fees those providers charge. Payment companies often charge a small percentage on each transaction. It may seem insignificant, but it adds up across the euro area. As Piero Cipollone, a member of the ECB’s Executive Board, said in a speech at the Bank of Slovenia in July 2025, more than €3 billion is spent each year on processing payments made with international debit cards. This points to a significant outflow of money from Europe’s payment system.
TEXT
      ],
      ['What would citizens and merchants gain?', <<<'TEXT'
How would this work in everyday life, and what benefits would it bring to citizens? The main point concerns small merchants, who currently face rising fees for the digital payment methods in use today. One of the EU’s objectives in introducing the digital euro would be to reduce merchant fees by imposing more flexible and lower caps than those in force today. The estimated saving would amount to half of what merchants currently pay, as Piero Cipollone also said in a speech in Rome on 19/02/2026.
TEXT
      ],
      ['Where do things stand?', <<<'TEXT'
Having considered the project as a whole, what stage has it reached? On 2 December, the ECB published its latest progress report on the project. On the legislative side, the process is currently at the trilogue stage, the interinstitutional negotiations aimed at reaching agreement on the legislative text, with the aim of securing a final text by the end of 2026. On the operational side, a 12-month pilot project is expected to begin by mid-2027. A limited number of merchants and banks would take part and have the opportunity to test the entire system. The current plan is to complete the pilot by 2028, with a possible first issuance of the digital euro to all citizens in 2029. These dates are indicative and non-binding and could change depending on legislative and technical developments.
TEXT
      ],
    ],
  ],
][$lang];

$sources = [
  ['BCE — Domande frequenti sull’euro digitale', 'ECB — FAQs on the digital euro',
    'https://www.ecb.europa.eu/euro/digital_euro/faqs/html/ecb.faq_digital_euro.en.html'],
  ['Consiglio dell’Unione europea — L’euro digitale', 'Council of the European Union — The digital euro explained',
    'https://www.consilium.europa.eu/en/policies/digital-euro/'],
  ['BCE — Studio SPACE, comunicato del 25/11/2026', 'ECB — SPACE survey, press release of 25/11/2026',
    'https://www.ecb.europa.eu/press/pr/date/2026/html/ecb.pr261125~26d1ade228.en.html'],
  ['Piero Cipollone — Audizione parlamentare in Italia, 19/02/2026', 'Piero Cipollone — Italian parliamentary hearing, 19/02/2026',
    'https://www.ecb.europa.eu/press/key/date/2026/html/ecb.sp260219~e9f59ca8c0.en.html'],
  ['Piero Cipollone — Intervento alla Banka Slovenije, 10/07/2025', 'Piero Cipollone — Speech at Banka Slovenije, 10/07/2025',
    'https://www.ecb.europa.eu/press/key/date/2025/html/ecb.sp250710~7d5aeae662.en.html'],
  ['BCE — Rapporto sullo stato di avanzamento dell’euro digitale, 02/12/2026', 'ECB — Digital euro progress report, 02/12/2026',
    'https://www.ecb.europa.eu/euro/digital_euro/progress/html/ecb.depro261202.en.html'],
];
?>
<!doctype html>
<html lang="<?php echo tp_article_h($lang); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo tp_article_h($title); ?> - TAXpedia</title>
  <meta name="description" content="<?php echo tp_article_h($description); ?>">
  <meta name="author" content="<?php echo tp_article_h($author); ?>">
  <link rel="icon" href="/imm/logoT.png" type="image/png">
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;800&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/styleIndex.css">
  <link rel="stylesheet" href="/style/StyleTesti.css">
  <style>
    .tpl-article .article-section { margin: 2rem 0; }
    .tpl-article .article-section h2 { font-size: 1.3rem; line-height: 1.35; margin: 0 0 .8rem; }
    .tpl-article .payments-chart { margin: 1.5rem auto; }
    .tpl-article .article-sources a { color: inherit; text-decoration: underline; text-underline-offset: 2px; overflow-wrap: anywhere; }
    .tpl-article .article-sources li + li { margin-top: .5rem; }
  </style>
</head>
<body>
  <?php include $root . '/partials/header.php'; ?>
  <main class="container" id="main">
    <article class="feature feature--large tpl-article" style="margin:4rem auto; max-width:720px; text-align:left;">
      <header style="margin-bottom:1.25rem;">
        <h1 class="section-title" style="margin-bottom:.35rem;"><?php echo tp_article_h($title); ?></h1>
        <p class="subtitle" style="margin:.25rem 0 0;"><?php echo tp_article_h($description); ?></p>
        <p class="meta" style="margin:.5rem 0 0;">
          <small>
            <?php echo tp_article_byline('article_eu_euro_digitale', $lang); ?>
            <?php echo tp_article_h($text['date']); ?>
            <time datetime="<?php echo tp_article_h($article['date_iso']); ?>"><?php echo tp_article_h($date); ?></time>
          </small>
        </p>
      </header>

      <?php foreach ($text['sections'] as $section): [$heading, $paragraph] = $section; ?>
        <section class="article-section">
          <h2><?php echo tp_article_h($heading); ?></h2>
          <p><?php echo tp_article_h($paragraph); ?></p>
          <?php if (isset($section[2])): ?>
            <figure class="media payments-chart">
              <img src="<?php echo tp_article_h($paymentsChart['src']); ?>" width="<?php echo $paymentsChart['width']; ?>" height="<?php echo $paymentsChart['height']; ?>"
                alt="<?php echo tp_article_h($text['payments_alt']); ?>" loading="lazy" decoding="async">
              <figcaption>
                <?php echo tp_article_h($text['payments_caption']); ?>
                <?php echo tp_article_h($text['payments_source']); ?>
                <a href="<?php echo tp_article_h($paymentsChart['src']); ?>"><?php echo tp_article_h($text['payments_open']); ?></a>
              </figcaption>
            </figure>
            <p><?php echo tp_article_h($section[2]); ?></p>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>

      <hr style="margin:2rem 0; opacity:.25;">
      <section class="article-sources" aria-labelledby="sources-heading">
        <h2 id="sources-heading" style="font-size:1.2rem;"><?php echo tp_article_h($text['sources']); ?></h2>
        <ul>
          <?php foreach ($sources as [$italian, $english, $url]): ?>
            <li><a href="<?php echo tp_article_h($url); ?>"><?php echo tp_article_h($lang === 'en' ? $english : $italian); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </section>
    </article>
  </main>
  <?php include $root . '/partials/footer.php'; ?>
</body>
</html>
