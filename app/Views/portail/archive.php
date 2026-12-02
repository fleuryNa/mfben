<?php
use App\Modules\Site\Models\Content;

$route = site_url('pages/' . $page . '.html');
$url = static fn (int $index): string => $route . '?' . http_build_query([
    'archive_q' => $search, 'archive_page' => $index,
]) . '#archives-wordpress';
?>
<section class="section container" id="archives-wordpress" aria-labelledby="titre-archives">
  <div class="section-heading"><h2 id="titre-archives">Archives du ministère</h2></div>
  <form class="search-form" action="<?= esc($route, 'attr') ?>#archives-wordpress">
    <label for="archive-q">Titre, mot-clé ou catégorie</label>
    <div>
      <input id="archive-q" name="archive_q" type="search" maxlength="150" value="<?= esc($search, 'attr') ?>">
      <button class="btn btn-primary">Rechercher dans les archives</button>
    </div>
  </form>
  <p><?= (int) $total ?> résultat(s)</p>
  <ul class="document-list">
    <?php foreach ($rows as $item): ?>
      <li class="document-item"><div>
        <h3><a href="<?= esc(Content::publicUrl($item), 'attr') ?>"><?= esc($item['title']) ?></a></h3>
        <p><?= esc($item['summary']) ?></p>
      </div></li>
    <?php endforeach ?>
  </ul>
  <?php if ($last > 1): ?>
    <nav aria-label="Pagination des archives">
      <?php if ($number > 1): ?><a class="text-link" href="<?= esc($url($number - 1), 'attr') ?>">← Précédente</a><?php endif ?>
      <span>Page <?= $number ?> sur <?= $last ?></span>
      <?php if ($number < $last): ?><a class="text-link" href="<?= esc($url($number + 1), 'attr') ?>">Suivante →</a><?php endif ?>
    </nav>
  <?php endif ?>
</section>
