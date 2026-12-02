<div class="dropdown">
  <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
          data-bs-toggle="dropdown" aria-expanded="false">Actions</button>
  <ul class="dropdown-menu dropdown-menu-end">
    <li><a class="dropdown-item" data-crud-modal href="<?= esc(site_url($edit), 'attr') ?>"><?= esc($editLabel ?? 'Modifier') ?></a></li>
    <?php if (isset($publicUrl)): ?>
      <li><a class="dropdown-item" href="<?= esc($publicUrl, 'attr') ?>">Voir sur le portail</a></li>
    <?php endif ?>
    <?php if (isset($delete)): ?>
      <li><hr class="dropdown-divider"></li>
      <li>
        <form method="post" action="<?= esc(site_url($delete), 'attr') ?>" data-crud-delete="<?= esc($confirmation, 'attr') ?>">
          <?= csrf_field() ?>
          <button class="dropdown-item text-danger" type="submit">Supprimer</button>
        </form>
      </li>
    <?php endif ?>
  </ul>
</div>
