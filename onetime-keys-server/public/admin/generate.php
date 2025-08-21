<?php
require __DIR__ . '/auth.php'; require_login();
$msg=''; $done = [];
if ($_SERVER['REQUEST_METHOD']==='POST'){
  if (!csrf_check($_POST['csrf'] ?? '')) $msg='CSRF';
  else {
    $prefix = preg_replace('/[^A-Z0-9-]+/','', strtoupper($_POST['prefix'] ?? 'HPRO'));
    $count  = max(1, min(1000, (int)($_POST['count'] ?? 10)));
    $length = max(8, min(32, (int)($_POST['length'] ?? 16)));
    $db = load_db();
    for($i=0;$i<$count;$i++){
      do { $key = generate_key($prefix, $length); } while(isset($db[$key]));
      $db[$key] = ['used'=>false];
      $done[] = $key;
    }
    save_db($db);
  }
}
?><!doctype html><html lang="ru"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Генератор ключей — One-time Keys</title>
<link rel="stylesheet" href="style.css"></head><body>
<div class="card">
  <nav>
    <a href="dashboard.php">Ключи</a>
    <a href="new.php">Создать</a>
    <a href="generate.php">Генератор</a>
    <a href="export.php">Экспорт CSV</a>
    <a href="logout.php">Выход</a>
  </nav>
  <h1>Генератор</h1>
  <?php if($msg): ?><div class="alert"><?php echo htmlspecialchars($msg,ENT_QUOTES,'UTF-8'); ?></div><?php endif; ?>
  <form method="post" class="flex" style="flex-wrap:wrap">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token(),ENT_QUOTES,'UTF-8'); ?>">
    <label>Префикс <input type="text" name="prefix" value="HPRO"></label>
    <label>Длина хвоста <input type="number" name="length" value="16" min="8" max="32"></label>
    <label>Количество <input type="number" name="count" value="10" min="1" max="1000"></label>
    <button type="submit">Сгенерировать</button>
  </form>
  <?php if($done): ?>
  <h3>Сгенерировано:</h3>
  <pre><?php echo htmlspecialchars(implode("\n", $done),ENT_QUOTES,'UTF-8'); ?></pre>
  <?php endif; ?>
</div>
</body></html>
