<?php
require_once __DIR__ . '/../../i18n/i18n.php';
require_once __DIR__ . '/../../article/article_helpers.php';

$lang = tp_lang();
$copy = [
  'it' => [
    'meta_title' => 'Lorenzo Oliva — Redattore | TAXpedia',
    'back' => "Torna all'About us",
    'role' => 'Redattore',
    'lead' => 'Si occupa della redazione degli articoli per TAXpedia.',
    'profile' => 'Profilo',
    'bio_education' => 'Nato a Novate Milanese, ha frequentato il Liceo Classico Alessandro Manzoni di Milano. Studia Giurisprudenza presso l’Università Bocconi di Milano.',
    'bio_work' => 'Ha fondato Union Stories, una pagina Instagram di divulgazione dedicata alla politica statunitense, e scrive di attualità americana per Jefferson – Lettere sull’America.',
    'bio_taxpedia' => 'In TAXpedia si occupa della redazione degli articoli.',
    'details' => 'Informazioni',
    'birthplace_label' => 'Città di nascita',
    'birthplace' => 'Novate Milanese, Italia',
    'university_label' => 'Percorso universitario',
    'university' => 'Giurisprudenza — Università Bocconi, Milano',
    'role_label' => 'Ruolo in TAXpedia',
    'external_links' => 'Link esterni',
    'articles' => 'Articoli pubblicati',
    'articles_intro' => 'Gli articoli e i contributi pubblicati da Lorenzo Oliva su TAXpedia.',
    'articles_empty' => 'Nessun articolo pubblicato per ora.',
  ],
  'en' => [
    'meta_title' => 'Lorenzo Oliva — Editorial Contributor | TAXpedia',
    'back' => 'Back to About us',
    'role' => 'Editorial Contributor',
    'lead' => 'Writes articles for TAXpedia.',
    'profile' => 'Profile',
    'bio_education' => 'Born in Novate Milanese, he attended the Alessandro Manzoni Classical High School in Milan. He studies Law at Bocconi University in Milan.',
    'bio_work' => 'He founded Union Stories, an Instagram page dedicated to explaining United States politics, and writes about current American affairs for Jefferson – Lettere sull’America.',
    'bio_taxpedia' => 'At TAXpedia, he contributes to the editorial content by writing articles.',
    'details' => 'Information',
    'birthplace_label' => 'Place of birth',
    'birthplace' => 'Novate Milanese, Italy',
    'university_label' => 'University studies',
    'university' => 'Law — Bocconi University, Milan',
    'role_label' => 'Role at TAXpedia',
    'external_links' => 'External links',
    'articles' => 'Published articles',
    'articles_intro' => 'Articles and contributions published by Lorenzo Oliva on TAXpedia.',
    'articles_empty' => 'No articles published yet.',
  ],
];

$profile_text = static fn(string $key): string => tp_article_h($copy[$lang][$key]);
$union_url = 'https://www.instagram.com/union.stories/';
$jefferson_url = 'https://www.letteretj.it/';

$author_filters = tp_article_filters(['authors' => 'lorenzo-oliva']);
$author_articles = array_slice(tp_article_select(tp_article_registry(), $author_filters, $lang), 0, 6);
?>
<!doctype html>
<html lang="<?php echo tp_article_h($lang); ?>">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $profile_text('meta_title'); ?></title>
  <link rel="icon" href="/imm/logoT.png" type="image/png">
  <meta name="description" content="<?php echo $profile_text('lead'); ?>">

  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;800&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/styleIndex.css" />
  <link rel="stylesheet" href="../AboutUs.css?v=<?php echo filemtime(__DIR__ . '/../AboutUs.css'); ?>" />
  <link rel="stylesheet" href="/article/stylearticoli.css" />

  <style>
    .founder-profile {
      max-width: 1040px;
      margin: 2.25rem auto 3rem;
    }

    .profile-back {
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      margin-bottom: 1rem;
      color: var(--brand);
      font-weight: 700;
      text-decoration: none;
    }

    .profile-back:hover,
    .profile-back:focus {
      text-decoration: underline;
    }

    .profile-hero {
      display: grid;
      grid-template-columns: minmax(220px, 310px) 1fr;
      gap: clamp(1.5rem, 4vw, 3rem);
      align-items: center;
      padding: clamp(1.25rem, 4vw, 2.5rem);
      border: 1px solid rgba(15, 23, 42, .08);
      border-radius: 28px;
      background: #fff;
      box-shadow: 0 18px 45px rgba(15, 23, 42, .08);
    }


    .profile-title {
      margin: 0;
      color: var(--brand);
      font-family: Merriweather, serif;
      font-size: clamp(2rem, 5vw, 3.4rem);
      line-height: 1.05;
    }

    .profile-role {
      display: inline-flex;
      margin: 1rem 0 .75rem;
      padding: .45rem .85rem;
      border-radius: 999px;
      background: rgba(35, 91, 160, .10);
      color: var(--brand);
      font-weight: 700;
    }

    .profile-lead {
      max-width: 640px;
      margin: 0;
      color: var(--muted);
      font-size: 1.08rem;
      line-height: 1.65;
    }

    .profile-socials {
      display: flex;
      flex-wrap: wrap;
      gap: .75rem;
      margin-top: 1.35rem;
    }

    .profile-socials a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 42px;
      padding: .65rem 1rem;
      border-radius: 999px;
      border: 1px solid rgba(35, 91, 160, .24);
      color: var(--brand);
      font-weight: 700;
      text-decoration: none;
    }

    .profile-socials a:hover,
    .profile-socials a:focus {
      text-decoration: underline;
    }

    .profile-content {
      display: grid;
      grid-template-columns: minmax(0, 1.1fr) minmax(280px, .9fr);
      gap: 1.25rem;
      margin-top: 1.25rem;
    }

    .profile-section {
      padding: 1.35rem;
      border: 1px solid rgba(15, 23, 42, .08);
      border-radius: 22px;
      background: #fff;
    }

    .profile-section h2 {
      margin: 0 0 .75rem;
      color: var(--brand);
      font-family: Merriweather, serif;
    }

    .profile-section p {
      margin: 0;
      color: var(--muted);
      line-height: 1.75;
    }

    .profile-section p + p {
      margin-top: .75rem;
    }

    .profile-details {
      display: grid;
      gap: .9rem;
      margin: 0;
    }

    .profile-details div {
      padding-bottom: .9rem;
      border-bottom: 1px solid rgba(15, 23, 42, .08);
    }

    .profile-details div:last-child {
      padding-bottom: 0;
      border-bottom: 0;
    }

    .profile-details dt {
      margin: 0 0 .25rem;
      color: var(--brand);
      font-weight: 700;
    }

    .profile-details dd {
      margin: 0;
      color: var(--muted);
      line-height: 1.55;
    }


    .profile-articles {
      margin-top: 1.25rem;
    }

    .profile-articles p {
      max-width: 720px;
    }

    .article-empty {
      margin-top: 1rem;
      padding: 1rem;
      border-radius: 16px;
      background: rgba(248, 250, 252, .9);
      color: var(--muted);
      font-weight: 700;
    }

    .profile-all-articles {
      display: inline-flex;
      align-items: center;
      margin-top: 1rem;
      color: var(--brand);
      font-weight: 800;
      text-decoration: none;
    }

    .profile-all-articles:hover,
    .profile-all-articles:focus {
      text-decoration: underline;
    }

    @media (max-width: 780px) {
      .profile-hero,
      .profile-content {
        grid-template-columns: 1fr;
      }

      .profile-copy,
      .profile-title,
      .profile-lead {
        text-align: center;
      }

      .profile-role,
      .profile-socials,
      .profile-back {
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/../../partials/header.php'; ?>

  <main class="container" id="main" role="main">
    <article class="founder-profile" aria-labelledby="founder-title">
      <a class="profile-back" href="/aboutus/aboutus.php?lang=<?php echo rawurlencode($lang); ?>">
        <span aria-hidden="true">&larr;</span>
        <?php echo $profile_text('back'); ?>
      </a>

      <section class="profile-hero" aria-label="Lorenzo Oliva">
        <div class="profile-photo-wrap">
          <img src="../imm/people/lorenzo.jpg" alt="Lorenzo Oliva" class="profile-photo" style="--profile-photo-position: 50% 25%">
        </div>

        <div class="profile-copy">
          <h1 class="profile-title" id="founder-title">Lorenzo Oliva</h1>
          <p class="profile-role"><?php echo $profile_text('role'); ?></p>
          <p class="profile-lead"><?php echo $profile_text('lead'); ?></p>

          <div class="profile-socials" aria-label="<?php echo $profile_text('external_links'); ?>">
            <a href="<?php echo tp_article_h($union_url); ?>" target="_blank" rel="noopener">Union Stories</a>
            <a href="<?php echo tp_article_h($jefferson_url); ?>" target="_blank" rel="noopener">Jefferson</a>
          </div>
        </div>
      </section>

      <div class="profile-content">
        <section class="profile-section" aria-labelledby="profile-heading">
          <h2 id="profile-heading"><?php echo $profile_text('profile'); ?></h2>
          <p><?php echo $profile_text('bio_education'); ?></p>
          <p><?php echo $profile_text('bio_work'); ?></p>
          <p><?php echo $profile_text('bio_taxpedia'); ?></p>
        </section>

        <section class="profile-section" aria-labelledby="details-heading">
          <h2 id="details-heading"><?php echo $profile_text('details'); ?></h2>
          <dl class="profile-details">
            <div>
              <dt><?php echo $profile_text('birthplace_label'); ?></dt>
              <dd><?php echo $profile_text('birthplace'); ?></dd>
            </div>
            <div>
              <dt><?php echo $profile_text('university_label'); ?></dt>
              <dd><?php echo $profile_text('university'); ?></dd>
            </div>
            <div>
              <dt><?php echo $profile_text('role_label'); ?></dt>
              <dd><?php echo $profile_text('role'); ?></dd>
            </div>
          </dl>
        </section>
      </div>

      <section class="profile-section profile-articles" aria-labelledby="articles-heading">
        <h2 id="articles-heading"><?php echo $profile_text('articles'); ?></h2>
        <p><?php echo $profile_text('articles_intro'); ?></p>

        <?php
        $profile_article_cards = $author_articles;
        $profile_article_lang = $lang;
        $profile_article_empty = $copy[$lang]['articles_empty'];
        require __DIR__ . '/../../partials/profile-articles.php';
        ?>
      </section>
    </article>
  </main>

  <?php include __DIR__ . '/../../partials/footer.php'; ?>
</body>
</html>
