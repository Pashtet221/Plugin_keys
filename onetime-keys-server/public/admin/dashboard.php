<?php
require __DIR__ . '/auth.php'; require_login();
$db = load_db();
$q = trim($_GET['q'] ?? '');
$rows = [];
if ($q){
  foreach($db as $k=>$v){
    if (stripos($k,$q)!==false) $rows[$k]=$v;
  }
} else {
  $rows = $db;
}
ksort($rows);
?><!doctype html><html lang="ru"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ключи — One-time Keys</title>
<link rel="stylesheet" href="style.css"></head><body>
<div class="card">
  <nav>
    <a href="dashboard.php">Ключи</a>
    <a href="new.php">Создать</a>
    <a href="generate.php">Генератор</a>
    <a href="export.php">Экспорт CSV</a>
    <a href="logout.php">Выход</a>
  </nav>

  <form class="flex" method="get">
    <input type="text" name="q" placeholder="Поиск по ключу" value="<?php echo htmlspecialchars($q,ENT_QUOTES,'UTF-8'); ?>">
    <button type="submit">Искать</button>
  </form>

  <table>
    <thead><tr><th>Ключ</th><th>Статус</th><th>Использован</th><th>Действия</th></tr></thead>
    <tbody>
      <?php foreach($rows as $k=>$v): $used = !empty($v['used']); ?>
      <tr>
        <td><code><?php echo htmlspecialchars($k,ENT_QUOTES,'UTF-8'); ?></code></td>
        <td><?php echo $used ? '<span class="badge used">использован</span>' : '<span class="badge free">свободен</span>'; ?></td>
        <td><?php echo htmlspecialchars($v['used_at'] ?? '',ENT_QUOTES,'UTF-8'); ?></td>
        <td>
          <?php if($used): ?>
            <a class="btn secondary" href="toggle.php?k=<?php echo urlencode($k); ?>&t=<?php echo csrf_token(); ?>">Сбросить</a>
          <?php else: ?>
            <a class="btn secondary" href="toggle.php?k=<?php echo urlencode($k); ?>&t=<?php echo csrf_token(); ?>">Пометить использ.</a>
          <?php endif; ?>
          <a class="btn" style="background:#ef4444" href="delete.php?k=<?php echo urlencode($k); ?>&t=<?php echo csrf_token(); ?>" onclick="return confirm('Удалить ключ?')">Удалить</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body></html>
