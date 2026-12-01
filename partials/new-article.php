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

$na_date = static function (array $card): ?DateTimeImmutable {
  $raw = trim((string) ($card['date_it'] ?? ''));
  $date = DateTimeImmutable::createFromFormat('!d/m/Y', $raw);

  if (!$date || $date->format('d/m/Y') !== $raw) {
    return null;
  }

  return $date;
};

/*
 * La homepage mostra automaticamente gli ultimi cinque contenuti pubblicati.
 * article_data.php resta la fonte unica: non occorre più aggiornare a mano
 * in_homepage e home_order quando viene pubblicato un nuovo articolo.
 */
$home_cards = array_values(array_filter($na_cards, static function (array $card): bool {
  return !empty($card['in_archive']);
}));

usort($home_cards, static function (array $a, array $b) use ($na_date): int {
  $a_date = $na_date($a);
  $b_date = $na_date($b);
  $a_timestamp = $a_date ? $a_date->getTimestamp() : 0;
  $b_timestamp = $b_date ? $b_date->getTimestamp() : 0;

  if ($a_timestamp !== $b_timestamp) {
    return $b_timestamp <=> $a_timestamp;
  }

  return ($a['archive_order'] ?? 9999) <=> ($b['archive_order'] ?? 9999);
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
        $date = $na_is_en ? ($card['date_en'] ?? '') : ($card['date_it'] ?? '');
        $title = $na_is_en ? ($card['title_en'] ?? '') : ($card['title_it'] ?? '');
        $excerpt = $na_is_en ? ($card['excerpt_en'] ?? '') : ($card['excerpt_it'] ?? '');
        $country = tp_article_text($card, 'country', $na_lang);
        $thumb = trim((string) ($card['thumb'] ?? ''));
        $title_id = 'home-post-title-' . $index;
        $cover = $card['archive_cover'] ?? [];
        $cover_x = max(0, min(100, (int) ($cover['x'] ?? 50)));
        $cover_y = max(0, min(100, (int) ($cover['y'] ?? 50)));
        $card_date = $na_date($card);
        $date_iso = $card_date
          ? $card_date->format('Y-m-d')
          : (string) ($card['date_iso'] ?? '');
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
