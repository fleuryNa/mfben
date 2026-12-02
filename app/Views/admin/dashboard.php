<?php

use App\Modules\Site\Services\BackOfficeAccess;

$account = BackOfficeAccess::current();
$sections = [
    ['portal.edit', 'admin/site', 'bi-globe', 'Gestion du portail'],
    ['accounts.manage', 'admin/utilisateurs', 'bi-person', 'Utilisateurs'],
    ['accounts.manage', 'admin/profil', 'bi-shield', 'Profils'],
    ['audit.read', 'admin/acces/journal', 'bi-journal-text', 'Journal des accès'],
];
?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<section class="app-content pt-4">
  <div class="container-fluid">
    <h1 class="h3 mb-4">Tableau de bord</h1>
    <div class="row g-3">
      <?php foreach ($sections as [$permission, $route, $icon, $label]): ?>
        <?php if (BackOfficeAccess::allows($account, $permission)): ?>
          <div class="col-sm-6 col-xl-3">
            <a class="card h-100 text-decoration-none" href="<?= esc(site_url($route), 'attr') ?>">
              <span class="card-body d-flex align-items-center gap-3">
                <i class="bi <?= esc($icon, 'attr') ?> fs-4" aria-hidden="true"></i>
                <span class="fw-semibold"><?= esc($label) ?></span>
              </span>
            </a>
          </div>
        <?php endif ?>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
