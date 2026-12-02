<?php use App\Modules\Site\Models\Content; ?>

<?php foreach ($rows as $row): ?>
  <tr>
    <td><?= esc($row['title']) ?></td>
    <td>
      <span class="badge text-bg-<?= $row['published_at'] === null ? 'secondary' : 'success' ?>">
        <?= $row['published_at'] === null ? 'Brouillon' : 'Publié' ?>
      </span>
    </td>
    <td><?= esc($row['position']) ?></td>
    <td>
      <?= view('admin/components/actions', [
          'edit' => 'admin/site/modifier/' . $row['id'] . $scopeQuery,
          'editLabel' => $row['published_at'] !== null && ! $canPublish ? 'Consulter' : 'Modifier',
          'delete' => $canPublish ? 'admin/site/supprimer/' . $row['id'] . $scopeQuery : null,
          'publicUrl' => $row['published_at'] !== null ? Content::publicUrl($row) : null,
          'confirmation' => 'Supprimer définitivement ce contenu ?',
      ], ['saveData' => false]) ?>
    </td>
  </tr>
<?php endforeach ?>
