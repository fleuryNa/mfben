<?= $this->extend('layouts/portail') ?>
<?= $this->section('title') ?><?= esc($content['title']) ?> | Ministère des Finances<?= $this->endSection() ?>
<?= $this->section('description') ?><?= $content['summary'] ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page-hero"><div class="container">
  <nav class="breadcrumbs" aria-label="Fil d’Ariane">
    <a href="<?= esc(site_url(), 'attr') ?>">Accueil</a> /
    <a href="<?= esc(site_url('pages/' . $page . '.html'), 'attr') ?>"><?= $page === 'actualites' ? 'Actualités' : 'Publications' ?></a>
  </nav>
  <h1><?= esc($content['title']) ?></h1>
  <p><?= esc($content['summary']) ?></p>
</div></section>
<article class="section container">
  <?php if ($content['image'] !== ''): ?>
    <?php $src = str_starts_with($content['image'], 'assets/') ? base_url($content['image']) : $content['image']; ?>
    <img src="<?= esc($src, 'attr') ?>" width="840" height="480" style="max-width:100%;height:auto" alt="">
  <?php endif ?>
  <?php if (! empty($archiveCategories)): ?>
    <p>Classement d’origine · <?= esc(implode(' · ', array_column($archiveCategories, 'label'))) ?></p>
  <?php endif ?>
  <p><?= nl2br(esc($content['body'])) ?></p>
</article>
<?= $this->endSection() ?>
