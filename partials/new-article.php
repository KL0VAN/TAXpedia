<?php
require_once __DIR__ . '/../i18n/i18n.php';

require_once __DIR__ . '/../article/article_helpers.php';
$na_cards = tp_article_public_cards(null, tp_lang());
$na_lang = tp_lang();
$na_is_en = ($na_lang === 'en');

$na_t = static function (string $it, string $en) use ($na_is_en): string {
  return $na_is_en ? $en : $it;
};

$na_h = static function (string $s): string {
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
};

/*
 * La homepage mostra automaticamente gli ultimi cinque contenuti pubblicati.
 * article_data.php resta la fonte unica: non occorre più aggiornare a mano
 * in_homepage e home_order quando viene pubblicato un nuovo articolo.
 */
$home_cards = array_values(array_filter($na_cards, static function (array $card): bool {
  return !empty($card['in_archive']);
}));

usort($home_cards, static function (array $a, array $b): int {
  return strcmp($b['date_iso'], $a['date_iso'])
    ?: (($a['archive_order'] ?? 9999) <=> ($b['archive_order'] ?? 9999));
});

$home_cards = array_slice($home_cards, 0, 5);
?>

<section class="posts" aria-labelledby="posts-title">
  <div class="container">
    <div class="section-head">
      <h2 id="posts-title"><?php echo $na_h($na_t('I nostri articoli', 'Our articles')); ?></h2>
      <p class="section-sub">
        <?php echo $na_h($na_t(
          'Approfondimenti chiari e verificati su tasse, spesa pubblica e bilancio dello Stato.',
          'Clear, verified insights on taxes, public spending, and the State budget.'
        )); ?>
      </p>
    </div>

    <div class="posts-grid posts-grid--editorial"
         role="list"
         aria-label="<?php echo $na_h($na_t('Ultimi cinque articoli', 'Latest five articles')); ?>">
      <?php foreach ($home_cards as $index => $card):
        $tag = $na_is_en ? ($card['tag_en'] ?? '') : ($card['tag_it'] ?? '');
        $date_iso = $card['date_iso'];
        $date = tp_article_display_date($date_iso);
        $title = $na_is_en ? ($card['title_en'] ?? '') : ($card['title_it'] ?? '');
        $excerpt = $na_is_en ? ($card['excerpt_en'] ?? '') : ($card['excerpt_it'] ?? '');
        $country = tp_article_text($card, 'country', $na_lang);
        $thumb = trim((string) ($card['thumb'] ?? ''));
        $title_id = 'home-post-title-' . $index;
        $cover = $card['archive_cover'] ?? [];
        $cover_x = max(0, min(100, (int) ($cover['x'] ?? 50)));
        $cover_y = max(0, min(100, (int) ($cover['y'] ?? 50)));
      ?>
      <div class="home-editorial-slide" role="listitem">
        <a class="archive-card"
           href="<?php echo $na_h((string) ($card['link'] ?? '#')); ?>"
           aria-labelledby="<?php echo $na_h($title_id); ?>"
           <?php if (isset($cover['tone'])): ?>data-cover-tone="<?php echo $na_h($cover['tone']); ?>"<?php endif; ?>>
          <?php if ($thumb !== ''): ?>
          <img class="archive-card-cover<?php if (($cover['fit'] ?? '') === 'contain') echo ' archive-card-cover--contain'; ?>"
               src="<?php echo $na_h($thumb); ?>" alt="" loading="lazy" decoding="async" fetchpriority="low" onerror="this.remove()"
               <?php if (isset($cover['x']) || isset($cover['y'])): ?>style="object-position: <?php echo $cover_x; ?>% <?php echo $cover_y; ?>%"<?php endif; ?>>
          <?php endif; ?>
          <div class="archive-card-body">
            <?php if ($country !== ''): ?>
            <p class="archive-card-country"><?php echo $na_h($country); ?></p>
            <?php endif; ?>
            <h3 class="archive-card-title" id="<?php echo $na_h($title_id); ?>"><?php echo $na_h((string) $title); ?></h3>
            <p class="archive-card-excerpt"><?php echo $na_h((string) $excerpt); ?></p>
            <div class="archive-card-meta">
              <?php if ($tag !== ''): ?>
              <span class="archive-card-tag"><?php echo $na_h((string) $tag); ?></span>
              <?php endif; ?>
              <time datetime="<?php echo $na_h($date_iso); ?>"><?php echo $na_h((string) $date); ?></time>
            </div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="cta-center" style="margin-top:1.25rem">
      <a class="btn btn-outline" href="/article/articoli.php"><?php echo $na_h($na_t('Tutti gli articoli', 'All articles')); ?></a>
    </div>
  </div>
</section>
