<?php
// Render the articles already selected by the profile.
?>
<?php if (!$profile_article_cards): ?>
  <p class="article-empty"><?php echo tp_article_h($profile_article_empty); ?></p>
<?php else: ?>
  <div id="author-articles" class="author-articles-grid">
    <?php foreach ($profile_article_cards as $index => $card):
      $country = tp_article_text($card, 'country', $profile_article_lang);
      $tag = tp_article_text($card, 'tag', $profile_article_lang);
      $date = tp_article_text($card, 'date', $profile_article_lang);
      $title = tp_article_text($card, 'title', $profile_article_lang);
      $excerpt = tp_article_text($card, 'excerpt', $profile_article_lang);
      $title_id = 'author-article-title-' . $index;
      $cover = $card['archive_cover'] ?? [];
      $cover_x = max(0, min(100, (int) ($cover['x'] ?? 50)));
      $cover_y = max(0, min(100, (int) ($cover['y'] ?? 50)));
    ?>
      <a class="archive-card" href="<?php echo tp_article_h($card['link']); ?>"
         aria-labelledby="<?php echo tp_article_h($title_id); ?>"
         <?php if (isset($cover['tone'])): ?>data-cover-tone="<?php echo tp_article_h($cover['tone']); ?>"<?php endif; ?>>
        <?php if ($card['thumb'] !== ''): ?>
          <img class="archive-card-cover<?php if (($cover['fit'] ?? '') === 'contain') echo ' archive-card-cover--contain'; ?>"
               src="<?php echo tp_article_h($card['thumb']); ?>" alt="" loading="lazy" decoding="async" onerror="this.remove()"
               <?php if (isset($cover['x']) || isset($cover['y'])): ?>style="object-position: <?php echo $cover_x; ?>% <?php echo $cover_y; ?>%"<?php endif; ?>>
        <?php endif; ?>
        <div class="archive-card-body">
          <?php if ($country !== ''): ?><p class="archive-card-country"><?php echo tp_article_h($country); ?></p><?php endif; ?>
          <h3 class="archive-card-title" id="<?php echo tp_article_h($title_id); ?>"><?php echo tp_article_h($title); ?></h3>
          <?php if ($excerpt !== ''): ?><p class="archive-card-excerpt"><?php echo tp_article_h($excerpt); ?></p><?php endif; ?>
          <div class="archive-card-meta">
            <?php if ($tag !== ''): ?><span class="archive-card-tag"><?php echo tp_article_h($tag); ?></span><?php endif; ?>
            <?php if ($date !== ''): ?><time datetime="<?php echo tp_article_h($card['date_iso']); ?>"><?php echo tp_article_h($date); ?></time><?php endif; ?>
          </div>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<a class="profile-all-articles" href="<?php echo tp_article_h(tp_article_archive_url([], $profile_article_lang)); ?>">
  <?php echo $profile_article_lang === 'en' ? 'See more articles →' : 'Vedi gli altri articoli →'; ?>
</a>
