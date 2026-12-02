<!doctype html>
<html lang="fr">
<head>
  <?= $this->include('admin/partials/header') ?>
  <link rel="stylesheet" href="<?= esc(base_url('assets/admin/dataTables.bootstrap5.min.css'), 'attr') ?>">
  <link rel="stylesheet" href="<?= esc(base_url('assets/admin/back-office.css'), 'attr') ?>">
  <?= $this->renderSection('styles') ?>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper">
    <?= $this->include('admin/partials/navbar') ?>
    <?= $this->include('admin/partials/sidebar') ?>
    <main class="app-main">
      <?= $this->renderSection('content') ?>
    </main>
    <?= $this->include('admin/partials/footer') ?>
  </div>
  <?= $this->include('admin/components/crud_modal') ?>
  <?= $this->include('admin/partials/scripts') ?>
  <?php foreach (['jquery.min.js', 'dataTables.min.js', 'dataTables.bootstrap5.min.js', 'back-office.js'] as $script): ?>
    <script src="<?= esc(base_url('assets/admin/' . $script), 'attr') ?>" defer></script>
  <?php endforeach ?>
  <?= $this->renderSection('scripts') ?>
</body>
</html>
