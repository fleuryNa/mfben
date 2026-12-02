<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<section class="app-content pt-4" lang="fr">
  <div class="container-fluid" data-crud-content>
    <h1 class="h3 mb-3"><?= $id === null ? 'Nouvel utilisateur' : 'Modifier l’utilisateur' ?></h1>
    <?php if ($errors = session()->getFlashdata('errors')): ?>
      <div class="alert alert-danger" role="alert"><ul class="mb-0">
        <?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?>
      </ul></div>
    <?php endif ?>
    <form class="card" action="<?= esc(site_url('admin/utilisateurs/enregistrer' . ($id === null ? '' : '/' . $id)), 'attr') ?>" method="post">
      <?= csrf_field() ?>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="name" class="form-label">Nom complet</label>
            <input id="name" name="name" class="form-control" required maxlength="150" value="<?= esc($values['name'] ?? '', 'attr') ?>">
          </div>
          <div class="col-md-6">
            <label for="username" class="form-label">Identifiant</label>
            <input id="username" name="username" class="form-control" required minlength="3" maxlength="64"
                   value="<?= esc($values['username'] ?? '', 'attr') ?>" autocomplete="off">
          </div>
          <div class="col-md-6">
            <label for="role" class="form-label">Profil</label>
            <select id="role" name="role" class="form-select">
              <?php foreach ($profiles as $key => $label): ?>
                <option value="<?= esc($key, 'attr') ?>" <?= ($values['role'] ?? 'editor') === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
              <?php endforeach ?>
            </select>
          </div>
          <div class="col-md-6">
            <label for="active" class="form-label">État</label>
            <select id="active" name="active" class="form-select">
              <option value="1" <?= (int) ($values['active'] ?? 1) === 1 ? 'selected' : '' ?>>Actif</option>
              <option value="0" <?= (int) ($values['active'] ?? 1) === 0 ? 'selected' : '' ?>>Désactivé</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="email" class="form-label">Adresse e-mail de récupération</label>
            <input type="email" id="email" name="email" class="form-control" maxlength="254"
                   value="<?= esc($values['email'] ?? '', 'attr') ?>">
          </div>
          <div class="col-md-6">
            <label for="password" class="form-label"><?= $id === null ? 'Mot de passe' : 'Nouveau mot de passe (facultatif)' ?></label>
            <input type="password" id="password" name="password" class="form-control" autocomplete="new-password"
                   minlength="12" maxlength="72" <?= $id === null ? 'required' : '' ?>>
            <div class="form-text">Au moins 12 caractères, 72 octets au maximum.</div>
          </div>
        </div>
      </div>
      <div class="card-footer d-flex gap-2">
        <button class="btn btn-primary">Enregistrer</button>
        <a data-crud-cancel class="btn btn-outline-secondary" href="<?= esc(site_url('admin/utilisateurs'), 'attr') ?>">Annuler</a>
      </div>
    </form>
  </div>
</section>
<?= $this->endSection() ?>
