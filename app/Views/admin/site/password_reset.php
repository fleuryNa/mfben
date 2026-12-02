<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Récupération du mot de passe | MFBEN</title>
  <link rel="stylesheet" href="<?= esc(base_url('assets/dist/css/adminlte.css'), 'attr') ?>">
</head>
<body class="login-page bg-body-tertiary">
  <main class="login-box">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 mb-3"><?= $token === null ? 'Mot de passe oublié' : 'Nouveau mot de passe' ?></h1>
        <?php if ($success = session()->getFlashdata('success')): ?>
          <div class="alert alert-success" role="status"><?= esc($success) ?></div>
        <?php endif ?>
        <?php if ($error = session()->getFlashdata('error')): ?>
          <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
        <?php endif ?>
        <?php if ($token === null): ?>
          <form method="post" action="<?= esc(site_url('admin/mot-de-passe-oublie'), 'attr') ?>">
            <?= csrf_field() ?>
            <label class="form-label" for="username">Identifiant</label>
            <input class="form-control mb-3" id="username" name="username" maxlength="64" autocomplete="username" required>
            <button class="btn btn-primary w-100">Envoyer le lien</button>
          </form>
          <p class="form-text mt-3">Si votre compte n’a pas d’adresse de récupération, contactez votre administrateur.</p>
        <?php elseif ($valid): ?>
          <form method="post" action="<?= esc(site_url('admin/reinitialiser/' . $token), 'attr') ?>">
            <?= csrf_field() ?>
            <label class="form-label" for="password">Nouveau mot de passe</label>
            <input class="form-control mb-3" id="password" name="password" type="password" minlength="12" maxlength="72" autocomplete="new-password" required>
            <label class="form-label" for="confirmation">Confirmer le mot de passe</label>
            <input class="form-control mb-3" id="confirmation" name="confirmation" type="password" minlength="12" maxlength="72" autocomplete="new-password" required>
            <button class="btn btn-primary w-100">Modifier le mot de passe</button>
          </form>
        <?php else: ?>
          <div class="alert alert-warning" role="alert">Ce lien est invalide, expiré ou déjà utilisé.</div>
          <a href="<?= esc(site_url('admin/mot-de-passe-oublie'), 'attr') ?>">Demander un nouveau lien</a>
        <?php endif ?>
        <a class="d-block mt-3" href="<?= esc(site_url('admin/login'), 'attr') ?>">Retour à la connexion</a>
      </div>
    </div>
  </main>
</body>
</html>
