<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="app-content pt-4" lang="fr">
  <div class="container-fluid">
    <h1 class="h3 mb-3"><?= esc($title) ?></h1>
    <?php foreach (['success', 'error'] as $messageType): ?>
      <?php if ($message = session()->getFlashdata($messageType)): ?>
        <div role="alert" class="alert alert-<?= $messageType === 'success' ? 'success' : 'danger' ?>"><?= esc($message) ?></div>
      <?php endif ?>
    <?php endforeach ?>
    <?php if (! $enabled): ?>
      <div class="alert alert-warning" role="status">Activez la base du portail après avoir exécuté les migrations. Les étapes figurent dans le README.</div>
    <?php endif ?>

    <?php if ($enabled): ?>
      <div class="card">
        <div class="card-header d-flex align-items-center gap-2 flex-wrap justify-content-between">
          <form data-table-fallback class="d-flex gap-2" method="get" action="<?= esc(site_url('admin/site/liste/' . $kind), 'attr') ?>">
            <?php if ($scope !== ''): ?><input type="hidden" name="rubrique" value="<?= esc($scope, 'attr') ?>"><?php endif ?>
            <input class="form-control" type="search" name="q" aria-label="Rechercher un contenu" value="<?= esc($query, 'attr') ?>" placeholder="Rechercher">
            <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
          </form>
          <a data-crud-modal class="btn btn-primary ms-auto" href="<?= esc(site_url('admin/site/nouveau/' . $kind . $scopeQuery), 'attr') ?>">Nouveau</a>
        </div>
        <div class="admin-grid p-3">
          <table data-admin-table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th scope="col">Titre</th>
                <th scope="col">Statut</th>
                <th scope="col">Rang</th>
                <th scope="col" data-no-sort>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?= view('admin/site/rows', compact('rows', 'canPublish', 'scopeQuery'), ['saveData' => false]) ?>
            </tbody>
          </table>
        </div>
        <?php if ($pager !== null): ?>
          <div data-table-fallback class="card-footer"><?= $pager->only(['q', 'rubrique'])->links() ?></div>
        <?php endif ?>
      </div>
    <?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>
