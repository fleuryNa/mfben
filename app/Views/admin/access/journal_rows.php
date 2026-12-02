<?php use App\Modules\Site\Models\AccessLog; ?>

<?php foreach ($rows as $row): ?>
  <tr>
    <td><?= esc($row['occurred_at']) ?></td>
    <td><?= esc($row['actor']) ?></td>
    <td><?= esc(AccessLog::EVENTS[$row['event']] ?? $row['event']) ?></td>
    <td><?= esc($row['target']) ?></td>
  </tr>
<?php endforeach ?>
