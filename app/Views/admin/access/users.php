<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<section class="app-content pt-4" lang="fr">
  <div class="container-fluid">
    <h1 class="h3 mb-3">Utilisateurs et droits d’accès</h1>
    <?php if ($message = session()->getFlashdata('success')): ?>
      <div class="alert alert-success" role="status"><?= esc($message) ?></div>
    <?php endif ?>
    <?php foreach (session()->getFlashdata('errors') ?? [] as $error): ?>
      <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
    <?php endforeach ?>
    <?php if ($owner !== ''): ?>
      <p>Compte de secours configuré dans l’environnement <strong><?= esc($owner) ?></strong>.</p>
    <?php endif ?>
    <?php if (! $enabled): ?>
      <div class="alert alert-warning">Activez la base après avoir appliqué les migrations. La procédure figure dans le README.</div>
    <?php else: ?>
      <div class="card">
        <div class="card-header d-flex flex-wrap gap-2 align-items-center">
          <form data-table-fallback class="d-flex gap-2" method="get" action="<?= esc(site_url('admin/utilisateurs'), 'attr') ?>">
            <input type="search" name="q" aria-label="Chercher un utilisateur" placeholder="Nom ou identifiant"
                   class="form-control" value="<?= esc($query, 'attr') ?>">
            <button class="btn btn-outline-secondary">Rechercher</button>
          </form>
          <a data-crud-modal class="btn btn-primary ms-auto" href="<?= esc(site_url('admin/utilisateurs/nouveau'), 'attr') ?>">Nouvel utilisateur</a>
        </div>
        <div class="admin-grid p-3">
          <table data-admin-table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th>Nom</th>
                <th>Identifiant</th>
                <th>Profil</th>
                <th>État</th>
                <th data-no-sort>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?= view('admin/access/user_rows', compact('rows', 'profiles', 'actorId'), ['saveData' => false]) ?>
            </tbody>
          </table>
        </div>
        <div data-table-fallback><?= $pager->only(['q'])->links() ?></div>
      </div>
    <?php endif ?>
  </div>
</section>
<?= $this->endSection() ?>
