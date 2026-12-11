<?php
declare(strict_types=1);

// Unlisted preview. The article stays outside the publication registry.
header('X-Robots-Tag: noindex, nofollow');

$siteRoot = dirname(__DIR__, 2);
require_once $siteRoot . '/i18n/i18n.php';
$lang = tp_lang() === 'en' ? 'en' : 'it';
$h = static fn(string $text): string => htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

$it = [
  'title' => 'QUANTO HA GUADAGNATO LA CROAZIA CON L’ENTRATA IN UE:',
  'subtitle' => 'Fondi europei, infrastrutture e crescita economica dal 2013 a oggi',
  'paragraphs' => [
    'intro' => [
      'Dal 1 Luglio 2013 la Croazia è diventata membro dell\'Unione europea e, a distanza di oltre 10 anni, possiamo osservare grandi cambiamenti nel Paese. Dal 2013 ad oggi la Croazia ha ottenuto un surplus finanziario netto di oltre 20 miliardi di euro dal bilancio UE e ciò ha consentito una vera e propria trasformazione dell’economia e delle infrastrutture pubbliche.',
      'Oggi in Croazia tutti sono consapevoli del grande aiuto ricevuto dall’UE e la maggior parte dei cittadini ha una considerazione molto positiva dell’Unione Europea. Durante i negoziati di adesione, però, non tutti erano ottimisti: la Croazia è stata, infatti, il primo paese a sperimentare una nuova procedura d’ingresso, un iter che è durato complessivamente otto anni. Questo approccio ha reso molto dubbiosi i cittadini croati. Non a caso per il referendum sull’adesione della Croazia all’UE (gennaio 2012) solo il 43% dei cittadini aventi diritto di voto si è recato alle urne e di questi il 66% era a favore dell’adesione.',
      'In questo articolo andremo ad approfondire nel dettaglio come i fondi europei abbiano permesso alla Croazia di avere una forte crescita economica e di investire sulle proprie infrastrutture.',
      'Dall’ingresso nell’Unione Europea fino a settembre 2026, la Croazia ha ricevuto 29,17 miliardi di euro dai fondi europei e ha versato 7,64 miliardi di euro al bilancio comunitario, registrando un saldo netto positivo di circa 21,53 miliardi di euro (includendo i fondi del PNRR). Per l’attuale ciclo di riprogrammazione strategica nella gestione dei fondi fino al 2034 si punta ad avere un saldo positivo netto di oltre 30 miliardi di euro.',
      'Basandosi sui dati e considerando la popolazione e il PIL, la Croazia è il principale Stato beneficiario dei fondi europei, dato per nulla sorprendente considerando che si tratta del più giovane stato membro dell’UE.',
      'Ulteriori fattore di crescita per il Paese sono stati l’entrata nell’area Schengen e l’adozione dell’euro nel 2023, che hanno permesso alla Croazia una piena integrazione con l’Europa.',
      'L’entrata nell’area Schengen non è stata semplice per la Croazia, che condivide un confine di mille chilometri con la Bosnia-Erzegovina, in un’area che, come dimostravano all’epoca i ripetuti rinvii per Bulgaria e Romania (ammesse nell’area Schengen a pieno titolo solo nel 2025), è attraversata da traffici di persone e droga. Nonostante ciò da gennaio 2023 sono stati aboliti tutti i controlli ai confini terrestri con la Slovenia e l’Ungheria, e quelli marittimi con l’Italia.',
      'Anche la scelta di sostituire la kuna con l’euro ha apportato ulteriori vantaggi: sono diminuiti drasticamente i rischi legati al cambio (essendo già mutui, risparmi e debito pubblico calcolati in euro), è stata assicurata una maggiore stabilità economica per quanto riguarda i tassi di interesse e c’è stato un forte incentivo sul turismo e sugli investimenti esteri.',
      'Con l’ingresso nell’unione europea, e in particolare nell’area Schengen e nell’eurozona, il turismo croato è aumentato vertiginosamente. L\'ingresso nell\'Unione Europea ha trasformato il turismo croato da un settore poco sviluppato , al principale motore economico del Paese, portandolo a rappresentare oltre il 20% del PIL nazionale (il livello di dipendenza più alto d\'Europa) e facendo superare i 110 milioni di pernottamenti annui.',
      'Inoltre anche dal punto di vista occupazionale la Croazia sta diventando una meta sempre più attraente per i lavoratori stranieri grazie ad un costo della vita più basso rispetto ad altri stati membri dell’UE.',
    ],
    'gdp' => [
      'Entrando nel dettaglio della crescita economica nella TABELLA 1 possiamo osservare i dati relativi al pil croato prima e dopo l’adesione all\'Unione Europea con una particolare attenzione agli ultimi anni (dal 2023 ad oggi).',
      'Ad oltre dieci anni dall’adesione all’UE, in Croazia il Pil pro capite è aumentato passando dal 61% della media UE al 75%, le esportazioni sono raddoppiate e il tasso di disoccupazione è sceso dal 17,3% nel 2013 al 4,5 %.',
    ],
    'infrastructure' => [
      'I fondi di coesione e i piani di ripresa europei hanno coperto la stragrande maggioranza degli investimenti pubblici nel Paese.',
      'Ne è un esempio lampante la costruzione del Ponte di Pelješac: un\'opera da circa 420 milioni di euro (finanziata per l\'85% dall\'UE) che ha unito territorialmente il sud della Dalmazia e la città di Dubrovnik al resto del Paese, bypassando il corridoio costiero della Bosnia ed Erzegovina.',
      'Fondamentali, inoltre, sono stati gli aiuti europei nella ricostruzione post-sisma. Infatti per riparare i danni causati da due terremoti nel 2020 - i quali hanno danneggiato circa 65 mila edifici a Zagabria, Petrinja e nella contea di Sisak - la Croazia ha ricevuto 1 miliardo di euro dal Fondo di solidarietà dell’UE e circa 1,5 miliardi dal Dispositivo per la ripresa e la resilienza.',
      'Altri fondi europei, invece, sono stati utilizzati per il potenziamento della rete ferroviaria e stradale lungo il Corridoio Mediterraneo e per lo sviluppo dell\'area portuale di Rijeka (Fiume) consolidando il ruolo del Paese come polo energetico e marittimo nell\'Adriatico e favorendo lo sviluppo della blue economy (economia marittima).',
    ],
    'confidence' => [
      'L’ingresso nell\'Unione Europea ha influito molto sulla vita quotidiana dei cittadini croati e anche la percezione della Croazia a livello internazionale è molto cambiata. Questi anni nell’Unione hanno permesso alla Croazia di sviluppare una fiducia in se stessa: la sensazione di essere un Paese più forte e ,di conseguenza, più sicuro di quanto non lo fosse prima dell’ingresso nell’UE.',
      'Da quando è diventata membro a pieno titolo dell’UE, infatti, la Croazia partecipa ai processi decisionali all’interno del Consiglio UE su un piano di parità con gli altri stati membri ed è coinvolta in tutte le procedure fondamentali per l’elaborazione delle politiche e l’approvazione delle leggi europee. Ora l’obiettivo principale di Zagabria è quello di assumere una posizione più centrale e di integrarsi maggiormente nell’UE.',
    ],
    'challenges' => [
      'Guardando il rovescio della medaglia l’ingresso nell’UE ha portato anche alcune criticità.',
      'Tutti concordano sul fatto che le riforme intraprese dalla Croazia durante i negoziati di adesione si siano dimostrate vantaggiose per la società e per i cittadini croati. C’è però chi ritiene che dopo l’ingresso nell’UE la Croazia abbia iniziato a fare passi indietro in alcuni ambiti, soprattutto nella lotta alla corruzione, nella protezione dei giornalisti e negli sforzi per garantire l’indipendenza della magistratura; tutti ambiti in cui ha pesantemente influito la perdita di autonomia di queste istituzioni dalle pressioni politiche. .',
      'Un altro fattore negativo è il calo demografico. La libera circolazione ha spinto circa il 10% della popolazione, soprattutto giovani, a trasferirsi all’estero per stipendi migliori, svuotando così le zone dell’entroterra e creando carenza di lavoratori.',
      'Altra criticità evidente è lo squilibrio locale tra le zone costiere e le regioni dell’entroterra. La maggior parte degli aiuti e degli investimenti europei sono stati destinati alle zone costiere e alla capitale Zagabria trascurando le regioni interne.',
    ],
  ],
  'headings' => [
    'gdp' => 'PIL',
    'infrastructure' => 'INFRASTRUTTURE',
    'confidence' => 'UNA MAGGIORE FIDUCIA NEL PAESE',
    'challenges' => 'CRITICITÀ',
  ],
  'columns' => ['Indicatore Economico', 'Pre-adesione (2008–2013)', 'Post-adesione (2015–2019)', 'Fase recente (2023–2025)'],
  'rows' => [
    ['PIL Nominale', '~ 44,8 – 48,5 mld €', '~ 45,4 – 56,0 mld €', '~ 79,8 – 94,0 mld €'],
    ['Crescita reale annua (media)', '- 2,2%', '+3,1%', '+3,7% (tra le più alte nell\'UE)'],
    ['PIL pro capite (PPA vs media UE)', '61% della media UE (2013)', '~ 65–67%', '~ 75–77% della media UE'],
    ['Tasso di disoccupazione', 'Picco al 17,3% – 20,9% (2013)', 'In calo verso il 6,6%', '~ 4,5% – 6% (minimi storici)'],
  ],
  'table_caption' => '* TABELLA 1 - dati del PIL croato negli anni dal 2008 al 2025',
  'photo_caption' => 'Nella foto: Ponte di Pelješac inaugurato il 26 luglio 2022',
  'photo_alt' => 'Ponte di Pelješac sul mare, con montagne e nuvole sullo sfondo.',
];

$en = [
  'title' => 'How Much Has Croatia Gained from Joining the EU?',
  'subtitle' => 'European funding, infrastructure and economic growth since 2013',
  'paragraphs' => [
    'intro' => [
      'Croatia became a member of the European Union on 1 July 2013, and more than 10 years later we can see major changes in the country. Since 2013, Croatia has received a net financial surplus of over €20 billion from the EU budget, making possible a genuine transformation of the economy and public infrastructure.',
      'Today, everyone in Croatia is aware of the substantial help received from the EU, and most citizens have a very positive view of the European Union. During the accession negotiations, however, not everyone was optimistic: Croatia was the first country to go through a new entry procedure, a process that lasted eight years in all. This approach left Croatian citizens very doubtful. It is no coincidence that in the referendum on Croatia’s accession to the EU in January 2012, only 43% of eligible voters went to the polls, and 66% of them supported accession.',
      'This article looks in detail at how European funds enabled Croatia to achieve strong economic growth and invest in its infrastructure.',
      'From its accession to the European Union until September 2026, Croatia received €29.17 billion from European funds and paid €7.64 billion into the EU budget, recording a positive net balance of about €21.53 billion, including funding from the national Recovery and Resilience Plan. In the current cycle of strategic reprogramming of funding through 2034, the aim is to reach a positive net balance of more than €30 billion.',
      'Based on the data and taking population and GDP into account, Croatia is the largest beneficiary of European funds. This is hardly surprising given that it is the EU’s newest Member State.',
      'Joining the Schengen area and adopting the euro in 2023 were further drivers of growth, enabling Croatia to integrate fully with Europe.',
      'Joining the Schengen area was not easy for Croatia, which shares a thousand-kilometre border with Bosnia and Herzegovina in an area affected by human trafficking and drug smuggling, as the repeated delays for Bulgaria and Romania showed at the time. Both countries only became full Schengen members in 2025. Despite this, from January 2023 all checks at the land borders with Slovenia and Hungary and at the maritime borders with Italy were lifted.',
      'Replacing the kuna with the euro also brought benefits: exchange-rate risks fell sharply, since mortgages, savings and public debt were already denominated in euros. It also ensured greater economic stability in terms of interest rates and gave a strong incentive to tourism and foreign investment.',
      'Croatian tourism grew rapidly after the country joined the European Union, particularly after its entry into the Schengen area and the euro area. EU membership transformed Croatian tourism from an underdeveloped sector into the country’s main economic driver, bringing it to over 20% of national GDP, the highest level of dependence in Europe, and taking annual overnight stays above 110 million.',
      'From an employment perspective, Croatia is also becoming an increasingly attractive destination for foreign workers because its cost of living is lower than in other EU Member States.',
    ],
    'gdp' => [
      'Looking more closely at economic growth, Table 1 shows Croatia’s GDP figures before and after accession to the European Union, with particular attention to the most recent years (since 2023).',
      'More than ten years after EU accession, Croatia’s GDP per capita had risen from 61% of the EU average to 75%, exports had doubled, and unemployment had fallen from 17.3% in 2013 to 4.5%.',
    ],
    'infrastructure' => [
      'European cohesion funds and recovery plans covered the vast majority of public investment in the country.',
      'A striking example is the construction of the Pelješac Bridge, a project costing about €420 million and financed 85% by the EU. It connected southern Dalmatia and the city of Dubrovnik with the rest of the country, bypassing the coastal corridor of Bosnia and Herzegovina.',
      'European aid was also crucial to post-earthquake reconstruction. To repair the damage caused by two earthquakes in 2020, which damaged about 65,000 buildings in Zagreb, Petrinja and Sisak County, Croatia received €1 billion from the EU Solidarity Fund and around €1.5 billion from the Recovery and Resilience Facility.',
      'Other European funds were used to upgrade rail and road networks along the Mediterranean Corridor and develop the port area of Rijeka (Fiume), strengthening the country’s role as an energy and maritime hub in the Adriatic and supporting the development of the blue economy (the maritime economy).',
    ],
    'confidence' => [
      'Joining the European Union had a major impact on the everyday lives of Croatian citizens, and the way Croatia is perceived internationally has also changed greatly. Those years in the Union have helped Croatia gain confidence in itself: the sense that it is a stronger country and therefore more secure than before it joined the EU.',
      'Since becoming a full member of the EU, Croatia has taken part in decision-making in the Council of the EU on an equal footing with the other Member States and is involved in all the key procedures for developing policies and adopting European laws. Zagreb’s main objective now is to play a more central role and become more closely integrated into the EU.',
    ],
    'challenges' => [
      'On the other side of the coin, joining the EU also brought some challenges.',
      'Everyone agrees that the reforms Croatia undertook during accession negotiations proved beneficial to Croatian society and citizens. Some, however, believe that after joining the EU Croatia began to backslide in certain areas, particularly in the fight against corruption, the protection of journalists and efforts to safeguard judicial independence. All these areas were heavily affected by the institutions’ loss of independence from political pressure.',
      'Another adverse factor is demographic decline. Free movement led around 10% of the population, mainly young people, to move abroad in search of better pay, depopulating inland areas and creating labour shortages.',
      'Another obvious problem is the local imbalance between coastal areas and inland regions. Most European aid and investment has gone to coastal areas and the capital, Zagreb, leaving inland regions behind.',
    ],
  ],
  'headings' => [
    'gdp' => 'GDP',
    'infrastructure' => 'INFRASTRUCTURE',
    'confidence' => 'GREATER CONFIDENCE IN THE COUNTRY',
    'challenges' => 'CHALLENGES',
  ],
  'columns' => ['Economic indicator', 'Pre-accession (2008–2013)', 'Post-accession (2015–2019)', 'Recent period (2023–2025)'],
  'rows' => [
    ['Nominal GDP', '~ €44.8–48.5 bn', '~ €45.4–56.0 bn', '~ €79.8–94.0 bn'],
    ['Average annual real GDP growth', '−2.2%', '+3.1%', '+3.7% (among the highest in the EU)'],
    ['GDP per capita (PPP relative to the EU average)', '61% of the EU average (2013)', '~ 65–67%', '~ 75–77% of the EU average'],
    ['Unemployment rate', 'Peak of 17.3%–20.9% (2013)', 'Falling towards 6.6%', '~ 4.5%–6% (record lows)'],
  ],
  'table_caption' => '* TABLE 1 - Croatian GDP figures from 2008 to 2025',
  'photo_caption' => 'Pictured: Pelješac Bridge, inaugurated on 26 July 2022',
  'photo_alt' => 'Pelješac Bridge over the sea, with mountains and clouds in the background.',
];

$text = $lang === 'en' ? $en : $it;
?>
<!doctype html>
<html lang="<?= $h($lang) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= $h($text['title']) ?> — TAXpedia</title>
  <link rel="icon" href="/imm/logoT.png" type="image/png">
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;800&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/styleIndex.css">
  <link rel="stylesheet" href="/style/StyleTesti.css">
  <style>
    .croatia-article-page { width:100%; }
    .croatia-article-page .feature { margin:4rem auto; max-width:720px; text-align:left; }
    .croatia-article-page .section-title { margin-bottom:.35rem; }
    .croatia-article-page .article-section { margin:2rem 0; }
    .croatia-article-page .article-section h2 { font-size:1.3rem; line-height:1.35; margin:0 0 .8rem; }
    .croatia-article-page .media { margin:1.25rem 0; }
    .croatia-article-page .article-table-wrap { width:100%; max-width:100%; overflow-x:auto; margin:1rem 0; }
    .croatia-article-page .article-table { width:100%; min-width:40rem; border-collapse:collapse; font-variant-numeric:tabular-nums; }
    .croatia-article-page .article-table :is(th, td) { padding:.65rem; border-bottom:1px solid var(--line); vertical-align:top; }
    .croatia-article-page .article-table thead th { background:var(--brand); color:#fff; }
    .croatia-article-page .article-table td { text-align:right; }
    .croatia-article-page .article-table caption { color:var(--muted); caption-side:bottom; text-align:left; padding:.55rem 0; }
    .croatia-article-page .article-table-wrap:focus-visible { outline:2px solid var(--brand); outline-offset:2px; }
    @media (max-width:340px) {
      .croatia-article-page ~ .site-footer .footer-grid { grid-template-columns:1fr; }
    }
  </style>
</head>
<body>
  <?php include $siteRoot . '/partials/header.php'; ?>
  <main class="container croatia-article-page" id="main">
    <article class="feature feature--large tpl-article">
      <header>
        <h1 class="section-title"><?= $h($text['title']) ?></h1>
        <p class="subtitle"><?= $h($text['subtitle']) ?></p>
      </header>
      <?php foreach ($text['paragraphs']['intro'] as $paragraph): ?>
        <p><?= $h($paragraph) ?></p>
      <?php endforeach; ?>
      <?php foreach ($text['headings'] as $key => $heading): ?>
        <section class="article-section" data-section="<?= $h($key) ?>">
          <h2><?= $h($heading) ?></h2>
          <?php foreach ($text['paragraphs'][$key] as $index => $paragraph): ?>
            <p><?= $h($paragraph) ?></p>
            <?php if ($key === 'infrastructure' && $index === 1): ?>
              <figure class="media">
                <img src="imm/pelje-sac-bridge.png" width="1280" height="805" alt="<?= $h($text['photo_alt']) ?>" loading="lazy" decoding="async">
                <figcaption><?= $h($text['photo_caption']) ?></figcaption>
              </figure>
            <?php endif; ?>
          <?php endforeach; ?>
          <?php if ($key === 'gdp'): ?>
            <div class="article-table-wrap" role="region" aria-labelledby="economy-table-caption" tabindex="0">
              <table class="article-table">
                <caption id="economy-table-caption"><?= $h($text['table_caption']) ?></caption>
                <thead><tr><?php foreach ($text['columns'] as $column): ?><th scope="col"><?= $h($column) ?></th><?php endforeach; ?></tr></thead>
                <tbody>
                  <?php foreach ($text['rows'] as [$indicator, $before, $after, $recent]): ?>
                    <tr><th scope="row"><?= $h($indicator) ?></th><td><?= $h($before) ?></td><td><?= $h($after) ?></td><td><?= $h($recent) ?></td></tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>
    </article>
  </main>
  <?php include $siteRoot . '/partials/footer.php'; ?>
</body>
</html>
