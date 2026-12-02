<?php

use App\Modules\Site\Models\Content;
use App\Modules\Site\Services\BackOfficeAccess;

$identity = BackOfficeAccess::current();
$path = trim(service('uri')->getRoutePath(), '/');
$segments = explode('/', $path);
$section = $segments[1] ?? '';
$portalKind = ($segments[2] ?? '') === 'liste' ? ($segments[3] ?? '') : '';
$portalScope = service('request')->getGet('rubrique') ?? '';
$portalOpen = $section === 'site';
$pagesOpen = $portalOpen && $portalKind === 'page';
$canManage = BackOfficeAccess::allows($identity, 'accounts.manage');
$canAudit = BackOfficeAccess::allows($identity, 'audit.read');
$adminOpen = in_array($section, ['profil', 'users', 'utilisateurs', 'acces'], true);
?>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <div class="sidebar-brand">
    <a href="<?= esc(site_url('admin'), 'attr') ?>" class="brand-link">
      <img src="<?= esc(base_url('assets/portail/embleme-burundi.png'), 'attr') ?>" alt="" class="brand-image me-2">
      <span class="brand-text fw-semibold">MFBEN</span>
    </a>
  </div>
  <div class="sidebar-wrapper">
    <nav class="mt-2" aria-label="Navigation du back-office">
      <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
        <li class="nav-item">
          <a href="<?= esc(site_url('admin'), 'attr') ?>" class="nav-link<?= $section === '' ? ' active' : '' ?>">
            <i class="nav-icon bi bi-speedometer"></i><p>Tableau de bord</p>
          </a>
        </li>
        <?php if ($canManage || $canAudit): ?>
          <li class="nav-item<?= $adminOpen ? ' menu-open' : '' ?>">
            <a href="#" class="nav-link<?= $adminOpen ? ' active' : '' ?>">
              <i class="nav-icon bi bi-gear-fill"></i>
              <p>Administration <i class="nav-arrow bi bi-chevron-right"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <?php if ($canManage): ?>
                <li class="nav-item">
                  <a href="<?= esc(site_url('admin/profil'), 'attr') ?>" class="nav-link<?= $section === 'profil' ? ' active' : '' ?>">
                    <i class="nav-icon bi bi-shield"></i><p>Profils</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?= esc(site_url('admin/utilisateurs'), 'attr') ?>" class="nav-link<?= in_array($section, ['users', 'utilisateurs'], true) ? ' active' : '' ?>">
                    <i class="nav-icon bi bi-person"></i><p>Utilisateurs</p>
                  </a>
                </li>
              <?php endif ?>
              <?php if ($canAudit): ?>
                <li class="nav-item">
                  <a href="<?= esc(site_url('admin/acces/journal'), 'attr') ?>" class="nav-link<?= $section === 'acces' ? ' active' : '' ?>">
                    <i class="nav-icon bi bi-journal-text"></i><p>Journal des accès</p>
                  </a>
                </li>
              <?php endif ?>
            </ul>
          </li>
        <?php endif ?>
        <?php if (BackOfficeAccess::allows($identity, 'portal.edit')): ?>
          <li class="nav-item<?= $portalOpen ? ' menu-open' : '' ?>">
            <a href="#" class="nav-link<?= $portalOpen ? ' active' : '' ?>">
              <i class="nav-icon bi bi-globe"></i>
              <p>Gestion du portail <i class="nav-arrow bi bi-chevron-right"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item<?= $pagesOpen ? ' menu-open' : '' ?>">
                <a href="#" class="nav-link<?= $pagesOpen ? ' active' : '' ?>">
                  <i class="nav-icon bi bi-file-earmark-text"></i>
                  <p>Pages du site <i class="nav-arrow bi bi-chevron-right"></i></p>
                </a>
                <ul class="nav nav-treeview ps-2">
                  <?php foreach (Content::PAGES + ['complementaires' => 'Pages complémentaires'] as $slug => $label): ?>
                    <?php $active = $pagesOpen && $portalScope === $slug; ?>
                    <li class="nav-item">
                      <a href="<?= esc(site_url('admin/site/liste/page?rubrique=' . $slug), 'attr') ?>"
                         class="nav-link<?= $active ? ' active' : '' ?>" <?= $active ? 'aria-current="page"' : '' ?>>
                        <i class="nav-icon bi bi-file-earmark"></i><p><?= esc($label) ?></p>
                      </a>
                    </li>
                  <?php endforeach ?>
                </ul>
              </li>
              <?php foreach (Content::TYPES as $kind => $label): ?>
                <?php if ($kind === 'page') continue; ?>
                <?php $active = $portalOpen && ($portalKind === $kind || ($path === 'admin/site' && $kind === 'actualite')); ?>
                <li class="nav-item">
                  <a href="<?= esc(site_url('admin/site/liste/' . $kind), 'attr') ?>"
                     class="nav-link<?= $active ? ' active' : '' ?>" <?= $active ? 'aria-current="page"' : '' ?>>
                    <i class="nav-icon bi bi-circle"></i><p><?= esc($label) ?></p>
                  </a>
                </li>
              <?php endforeach ?>
            </ul>
          </li>
        <?php endif ?>
      </ul>
    </nav>
  </div>
</aside>
