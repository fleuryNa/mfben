<?php foreach ($videos as $video): ?>
  <?php
    $url = 'https://www.youtube.com/watch?v=' . $video['target'];
    $image = $video['image'];
    $src = str_starts_with($image, 'assets/') ? base_url($image) : $image;
  ?>
  <article class="video-card">
    <?php if ($src !== ''): ?>
      <a class="video-cover" href="<?= esc($url, 'attr') ?>" data-video="<?= esc($video['target'], 'attr') ?>"
         data-title="<?= esc($video['title'], 'attr') ?>" aria-label="<?= esc('Lire : ' . $video['title'], 'attr') ?>">
        <img src="<?= esc($src, 'attr') ?>" width="480" height="270" loading="lazy" alt="">
        <span class="video-play" aria-hidden="true">▶</span>
      </a>
    <?php endif ?>
    <div class="video-copy">
      <p class="doc-kind">YouTube</p>
      <h3><?= esc($video['title']) ?></h3>
      <p><?= esc($video['summary']) ?></p>
      <a class="btn btn-primary" href="<?= esc($url, 'attr') ?>" data-video="<?= esc($video['target'], 'attr') ?>"
         data-title="<?= esc($video['title'], 'attr') ?>">Regarder la vidéo</a>
    </div>
  </article>
<?php endforeach ?>
