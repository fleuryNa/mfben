<?php use App\Modules\Site\Models\AccessLog; ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<section class="app-content pt-4" lang="fr">
  <div class="container-fluid">
    <h1 class="h3 mb-3">Journal des accès</h1>
    <?php if (! $enabled): ?>
      <div class="alert alert-warning">Activez la base après avoir appliqué les migrations. La procédure figure dans le README.</div>
    <?php else: ?>
      <div class="card">
        <div class="card-header">
          <form class="d-flex gap-2 flex-wrap align-items-center" method="get" action="<?= esc(site_url('admin/acces/journal'), 'attr') ?>">
            <label for="event">Événement</label>
            <select class="form-select w-auto" name="event" id="event">
              <option value="">Tous les événements</option>
              <?php foreach (AccessLog::EVENTS as $key => $label): ?>
                <option value="<?= esc($key, 'attr') ?>" <?= $event === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
              <?php endforeach ?>
            </select>
            <button class="btn btn-outline-secondary">Filtrer</button>
          </form>
        </div>
        <div class="admin-grid p-3">
          <table data-admin-table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Date et heure</th>
                <th>Identifiant</th>
                <th>Événement</th>
                <th>Compte concerné</th>
              </tr>
            </thead>
            <tbody>
              <?= view('admin/access/journal_rows', compact('rows'), ['saveData' => false]) ?>
            </tbody>
          </table>
        </div>
        <div data-table-fallback><?= $pager->only(['event'])->links() ?></div>
      </div>
    <?php endif ?>
  </div>
</section>
<?= $this->endSection() ?>
