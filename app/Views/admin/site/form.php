<?php
use App\Modules\Site\Models\Content;

$editing = isset($row['id']);
$action = 'admin/site/enregistrer/' . $kind . ($editing ? '/' . $row['id'] : '');
$readOnly = ! $canPublish && ! empty($row['published_at']);
$status = $values['status'] ?? (isset($values['published_at']) ? 'published' : 'draft');
?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="app-content pt-4" lang="fr">
  <div class="container-fluid" data-crud-content>
    <h1 class="h3"><?= $editing ? 'Modifier un contenu' : 'Nouveau contenu' ?></h1>
    <p><?= esc(Content::TYPES[$kind]) ?></p>
    <?php if ($errors = session()->getFlashdata('errors')): ?>
      <div class="alert alert-danger" role="alert"><ul class="mb-0">
        <?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?>
      </ul></div>
    <?php endif ?>
    <form class="card" method="post" action="<?= esc(site_url($action . $scopeQuery), 'attr') ?>">
      <?= csrf_field() ?>
      <?php if ($readOnly): ?><p class="alert alert-info m-3">Un responsable habilité doit retirer ce contenu de la publication avant modification.</p><?php endif ?>
      <fieldset class="card-body" <?= $readOnly ? 'disabled' : '' ?>>
        <label class="form-label" for="title"><?= $kind === 'portrait' ? 'Nom du ministre' : 'Titre' ?></label>
        <input class="form-control mb-3" id="title" name="title" required maxlength="200" value="<?= esc($values['title'] ?? '', 'attr') ?>">
        <label class="form-label" for="summary"><?= $kind === 'portrait' ? 'Intitulé de la fonction' : 'Résumé' ?></label>
        <textarea class="form-control mb-3" id="summary" name="summary" rows="3" maxlength="1000"><?= esc($values['summary'] ?? '') ?></textarea>
        <?php if (in_array($kind, ['actualite', 'page', 'portrait'], true)): ?>
          <label class="form-label" for="body"><?= $kind === 'portrait' ? 'Missions du ministère' : 'Contenu' ?></label>
          <textarea class="form-control mb-3" id="body" name="body" rows="10" required><?= esc($values['body'] ?? '') ?></textarea>
        <?php endif ?>
        <?php if ($kind === 'actualite'): ?>
          <label class="form-label" for="category">Catégorie</label>
          <select class="form-select mb-3" name="category" id="category" required>
            <?php foreach (Content::CATEGORIES as $category): ?>
              <option <?= ($values['category'] ?? '') === $category ? 'selected' : '' ?>><?= esc($category) ?></option>
            <?php endforeach ?>
          </select>
        <?php endif ?>
        <?php if (in_array($kind, ['document', 'video', 'lien'], true)): ?>
          <label class="form-label" for="target"><?= $kind === 'video' ? 'Identifiant YouTube (11 caractères)' : 'Adresse du document ou du lien' ?></label>
          <input class="form-control mb-3" type="<?= $kind === 'video' ? 'text' : 'url' ?>" id="target" name="target"
                 required maxlength="<?= $kind === 'video' ? '11' : '2048' ?>" value="<?= esc($values['target'] ?? '', 'attr') ?>">
        <?php endif ?>
        <?php if (in_array($kind, ['actualite', 'video', 'slide', 'portrait'], true)): ?>
          <label class="form-label" for="image">Adresse de l’image<?= in_array($kind, ['slide', 'portrait'], true) ? '' : ' (facultative)' ?></label>
          <input class="form-control mb-3" id="image" name="image" <?= in_array($kind, ['slide', 'portrait'], true) ? 'required' : '' ?> maxlength="2048" value="<?= esc($values['image'] ?? '', 'attr') ?>">
        <?php endif ?>
        <?php if ($kind === 'page'): ?>
          <?php if ($scope !== ''): ?>
            <p class="mb-3"><strong>Page</strong> <?= esc(Content::PAGES[$scope] ?? 'Page complémentaire') ?></p>
          <?php else: ?>
            <label class="form-label" for="legacy_slug">Page du portail</label>
            <select class="form-select mb-3" id="legacy_slug" name="legacy_slug">
              <option value="">Page complémentaire avec sa propre adresse</option>
              <?php foreach (Content::PAGES as $slug => $label): ?>
                <option value="<?= esc($slug, 'attr') ?>" <?= ($values['legacy_slug'] ?? '') === $slug ? 'selected' : '' ?>><?= esc($label) ?></option>
              <?php endforeach ?>
            </select>
          <?php endif ?>
          <label class="form-label" for="resources">Ressources associées</label>
          <select class="form-select mb-3" name="resources[]" id="resources" multiple size="5" aria-describedby="resources-help">
            <?php foreach ($related as $resource): ?>
              <option value="<?= (int) $resource['id'] ?>" <?= in_array((int) $resource['id'], array_map('intval', $values['resources'] ?? []), true) ? 'selected' : '' ?>>
                <?= esc(Content::TYPES[$resource['kind']] . ' · ' . $resource['title']) ?>
              </option>
            <?php endforeach ?>
          </select>
          <p id="resources-help" class="form-text">Seules les ressources publiées s’affichent sur le portail.</p>
        <?php endif ?>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label" for="position">Rang d’affichage</label>
            <input class="form-control" type="number" min="0" max="99999" id="position" name="position" value="<?= esc($values['position'] ?? 0, 'attr') ?>" required>
            <div class="form-text">Les rangs les plus petits s’affichent en premier.</div>
          </div>
          <div class="col-md-4"><label class="form-label" for="status">Statut</label>
            <select class="form-select" id="status" name="status">
              <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Brouillon</option>
              <option value="published" <?= $canPublish ? '' : 'disabled' ?> <?= $status === 'published' ? 'selected' : '' ?>>Publié</option>
            </select>
          </div>
        </div>
      </fieldset>
      <div class="card-footer d-flex gap-2">
        <?php if (! $readOnly): ?><button class="btn btn-primary" type="submit">Enregistrer</button><?php endif ?>
        <a data-crud-cancel class="btn btn-outline-secondary" href="<?= esc(site_url('admin/site/liste/' . $kind . $scopeQuery), 'attr') ?>">Annuler</a>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
