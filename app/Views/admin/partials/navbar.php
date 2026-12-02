<?php

use App\Modules\Site\Services\BackOfficeAccess;

$account = BackOfficeAccess::current();
?>
<nav class="app-header navbar navbar-expand bg-body">
  <div class="container-fluid">
    <ul class="navbar-nav align-items-center">
      <li class="nav-item">
        <button class="nav-link btn btn-link" type="button" data-lte-toggle="sidebar" aria-label="Afficher ou masquer le menu">
          <i class="bi bi-list" aria-hidden="true"></i>
        </button>
      </li>
      <li class="nav-item d-none d-md-block">
        <a href="<?= esc(site_url(), 'attr') ?>" class="nav-link">
          <i class="bi bi-globe me-1" aria-hidden="true"></i> Portail public
        </a>
      </li>
    </ul>
    <?php if ($account !== null): ?>
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <span class="navbar-text me-2"><i class="bi bi-person-circle me-1" aria-hidden="true"></i><?= esc($account['username']) ?></span>
        </li>
        <li class="nav-item">
          <form method="post" action="<?= esc(site_url('admin/logout'), 'attr') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="nav-link btn btn-link">Déconnexion</button>
          </form>
        </li>
      </ul>
    <?php endif ?>
  </div>
</nav>
