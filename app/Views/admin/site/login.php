<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion | MFBEN</title>
  <link rel="stylesheet" href="<?= esc(base_url('assets/dist/css/adminlte.css'), 'attr') ?>">
</head>
<body class="login-page bg-body-tertiary">
  <main class="login-box">
    <div class="card shadow-sm">
      <div class="card-body">
        <img class="d-block mx-auto mb-3" src="<?= esc(base_url('assets/portail/armoiries-burundi.png'), 'attr') ?>"
             width="81" height="100" alt="Armoiries de la République du Burundi">
        <h1 class="h4 mb-3 text-center">Administration du portail</h1>
        <?php if ($error = session()->getFlashdata('error')): ?>
          <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
        <?php endif ?>
        <?php if ($success = session()->getFlashdata('success')): ?>
          <div class="alert alert-success" role="status"><?= esc($success) ?></div>
        <?php endif ?>
        <form method="post" action="<?= esc(site_url('admin/login'), 'attr') ?>">
          <?= csrf_field() ?>
          <label class="form-label" for="username">Identifiant</label>
          <input class="form-control mb-3" id="username" name="username" maxlength="64" autocomplete="username" required>
          <label class="form-label" for="password">Mot de passe</label>
          <input class="form-control mb-3" type="password" id="password" name="password" autocomplete="current-password" required>
          <button class="btn btn-primary w-100" type="submit">Se connecter</button>
        </form>
        <a class="d-block mt-3" href="<?= esc(site_url('admin/mot-de-passe-oublie'), 'attr') ?>">Mot de passe oublié ?</a>
        <a class="d-block mt-2" href="<?= esc(site_url(), 'attr') ?>">Retour au portail</a>
      </div>
    </div>
  </main>
</body>
</html>
