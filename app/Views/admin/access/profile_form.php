<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<section class="app-content pt-4">
  <div class="container-fluid" data-crud-content>
    <h1 class="h3 mb-3"><?= $code === null ? 'Nouveau profil' : 'Modifier le profil' ?></h1>
    <?php foreach (session()->getFlashdata('errors') ?? [] as $error): ?>
      <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
    <?php endforeach ?>
    <form class="card" method="post" action="<?= esc(site_url('admin/profil/enregistrer' . ($code === null ? '' : '/' . rawurlencode($code))), 'attr') ?>">
      <?= csrf_field() ?>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="profile-code">Code</label>
            <input class="form-control" id="profile-code" name="code" pattern="[a-z][a-z0-9_\-]{1,19}" maxlength="20"
                   value="<?= esc($code ?? $values['code'] ?? '', 'attr') ?>" <?= $code === null ? 'required' : 'readonly' ?>>
            <?php if ($code === null): ?><div class="form-text">De 2 à 20 caractères. Commencez par une lettre minuscule.</div><?php endif ?>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="profile-label">Libellé</label>
            <input class="form-control" id="profile-label" name="label" required maxlength="100"
                   value="<?= esc($values['label'] ?? '', 'attr') ?>">
          </div>
        </div>
        <fieldset class="mt-4" <?= $code === 'admin' ? 'disabled' : '' ?>>
          <legend class="h5">Permissions</legend>
          <?php foreach ($permissions as $permission): ?>
            <?php if ($permission['code'] === 'accounts.manage' && $code !== 'admin') continue; ?>
            <label class="form-check">
              <input class="form-check-input" type="checkbox" name="permissions[]" value="<?= esc($permission['code'], 'attr') ?>"
                     <?= $code === 'admin' || in_array($permission['code'], $values['permissions'] ?? [], true) ? 'checked' : '' ?>>
              <span class="form-check-label"><?= esc($permission['label']) ?></span>
            </label>
          <?php endforeach ?>
        </fieldset>
      </div>
      <div class="card-footer d-flex gap-2">
        <button class="btn btn-primary">Enregistrer</button>
        <a data-crud-cancel class="btn btn-outline-secondary" href="<?= esc(site_url('admin/profil'), 'attr') ?>">Annuler</a>
      </div>
    </form>
  </div>
</section>
<?= $this->endSection() ?>
