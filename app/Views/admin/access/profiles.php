<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<section class="app-content pt-4">
  <div class="container-fluid">
    <h1 class="h3 mb-3">Profils d’accès</h1>
    <?php if ($success = session()->getFlashdata('success')): ?>
      <div class="alert alert-success" role="status"><?= esc($success) ?></div>
    <?php endif ?>
    <?php foreach (session()->getFlashdata('errors') ?? [] as $error): ?>
      <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
    <?php endforeach ?>
    <?php if (! $enabled): ?>
      <div class="alert alert-warning">Activez la base de données pour gérer les profils.</div>
    <?php else: ?>
      <div class="card">
        <div class="card-header text-end">
          <a data-crud-modal class="btn btn-primary" href="<?= esc(site_url('admin/profil/nouveau'), 'attr') ?>">Nouveau profil</a>
        </div>
        <div class="admin-grid p-3">
          <table data-admin-table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th>Profil</th>
                <th>Code</th>
                <th data-no-sort>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?= view('admin/access/profile_rows', compact('rows'), ['saveData' => false]) ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif ?>
  </div>
</section>
<?= $this->endSection() ?>
