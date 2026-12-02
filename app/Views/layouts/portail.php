<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= esc(($fiche['summary'] ?? '') !== '' ? $fiche['summary'] : $this->renderSection('description'), 'attr') ?>">
  <meta name="theme-color" content="#103c2c">
  <title><?= isset($fiche) ? esc($fiche['title']) . ' | Ministère des Finances' : $this->renderSection('title') ?></title>
  <link rel="icon" href="<?= esc(base_url('assets/portail/favicon.ico'), 'attr') ?>">
  <link rel="stylesheet" href="<?= esc(base_url('assets/portail/style.css'), 'attr') ?>">
  <script src="<?= esc(base_url('assets/portail/search-index.js'), 'attr') ?>" defer></script>
  <script id="portal-script" data-search-url="<?= esc(site_url('recherche/contenus'), 'attr') ?>" data-site-root="<?= esc(rtrim(site_url(), '/') . '/', 'attr') ?>" src="<?= esc(base_url('assets/portail/script.js'), 'attr') ?>" defer></script>
</head>
<body>
  <?= $this->include('portail/header') ?>
  <main id="contenu" tabindex="-1">
    <?= $this->renderSection('content') ?>
    <?php if (! empty($archive)): ?>
      <?= view('portail/archive', $archive) ?>
    <?php endif ?>
    <?php if (! empty($pageResources)): ?>
      <section class="section container" aria-labelledby="page-resources">
        <h2 id="page-resources">Ressources associées</h2>
        <ul>
          <?php foreach ($pageResources as $resource): ?>
            <li><a class="text-link" href="<?= esc(\App\Modules\Site\Models\Content::publicUrl($resource), 'attr') ?>"><?= esc($resource['title']) ?></a></li>
          <?php endforeach ?>
        </ul>
      </section>
    <?php endif ?>
  </main>
  <?= $this->include('portail/footer') ?>
  <?= $this->renderSection('afterFooter') ?>
</body>
</html>
