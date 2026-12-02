<?php use App\Modules\Site\Models\BackOfficeUser; ?>

<?php foreach ($rows as $row): ?>
  <?php $code = rawurlencode($row['code']); ?>
  <tr>
    <td><?= esc($row['label']) ?></td>
    <td><?= esc($row['code']) ?></td>
    <td>
      <?= view('admin/components/actions', [
          'edit' => 'admin/profil/modifier/' . $code,
          'delete' => isset(BackOfficeUser::ROLES[$row['code']]) ? null : 'admin/profil/supprimer/' . $code,
          'confirmation' => 'Supprimer définitivement ce profil ?',
      ], ['saveData' => false]) ?>
    </td>
  </tr>
<?php endforeach ?>
