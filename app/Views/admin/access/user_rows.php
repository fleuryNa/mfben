<?php foreach ($rows as $row): ?>
  <tr>
    <td><?= esc($row['name']) ?></td>
    <td><?= esc($row['username']) ?></td>
    <td><?= esc($profiles[$row['role']] ?? $row['role']) ?></td>
    <td>
      <span class="badge text-bg-<?= $row['active'] ? 'success' : 'secondary' ?>">
        <?= $row['active'] ? 'Actif' : 'Désactivé' ?>
      </span>
    </td>
    <td>
      <?= view('admin/components/actions', [
          'edit' => 'admin/utilisateurs/modifier/' . $row['id'],
          'delete' => (int) $row['id'] !== $actorId ? 'admin/utilisateurs/supprimer/' . $row['id'] : null,
          'confirmation' => 'Supprimer définitivement cet utilisateur ?',
      ], ['saveData' => false]) ?>
    </td>
  </tr>
<?php endforeach ?>
