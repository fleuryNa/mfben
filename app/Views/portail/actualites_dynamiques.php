<?php use App\Modules\Site\Models\Content; ?>

<?php foreach ($articles as $article): ?>
  <?php
    $url = Content::publicUrl($article);
    $image = $article['image'];
    $src = str_starts_with($image, 'assets/') ? base_url($image) : $image;
  ?>
  <article class="news-card" data-record data-kind="<?= esc($article['category'], 'attr') ?>">
    <?php if ($src !== ''): ?>
      <div class="news-image">
        <img src="<?= esc($src, 'attr') ?>" width="840" height="480" loading="lazy" alt="">
        <span class="category"><?= esc($article['category']) ?></span>
      </div>
    <?php endif ?>
    <div class="news-body">
      <?php if ($src === ''): ?><p class="doc-kind"><?= esc($article['category']) ?></p><?php endif ?>
      <time datetime="<?= esc(substr($article['published_at'], 0, 10), 'attr') ?>"><?= esc(date('d/m/Y', strtotime($article['published_at']))) ?></time>
      <h3><a href="<?= esc($url, 'attr') ?>"><?= esc($article['title']) ?></a></h3>
      <p><?= esc($article['summary']) ?></p>
      <a class="read-link" href="<?= esc($url, 'attr') ?>">Lire la suite <span aria-hidden="true">→</span></a>
    </div>
  </article>
<?php endforeach ?>
