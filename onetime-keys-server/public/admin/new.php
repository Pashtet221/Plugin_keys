<?php
require __DIR__ . '/auth.php'; require_login();
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  if (!csrf_check($_POST['csrf'] ?? '')) $msg='CSRF';
  else {
    $key = trim($_POST['key'] ?? '');
    if (!key_valid($key)) $msg='Ключ должен быть 8–64 символа';
    else {
      $db = load_db();
      if (isset($db[$key])) $msg='Такой ключ уже есть';
      else { $db[$key] = ['used'=>false]; save_db($db); header('Location: dashboard.php'); exit; }
    }
  }
}
?><!doctype html><html lang="ru"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Создать ключ — One-time Keys</title>
<link rel="stylesheet" href="style.css"></head><body>
<div class="card">
  <nav>
    <a href="dashboard.php">Ключи</a>
    <a href="new.php">Создать</a>
    <a href="generate.php">Генератор</a>
    <a href="export.php">Экспорт CSV</a>
    <a href="logout.php">Выход</a>
  </nav>
  <h1>Создать ключ</h1>
  <?php if($msg): ?><div class="alert"><?php echo htmlspecialchars($msg,ENT_QUOTES,'UTF-8'); ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token(),ENT_QUOTES,'UTF-8'); ?>">
    <label>Ключ <input type="text" name="key" placeholder="HPRO-XXXX-XXXX-YYYY" required></label>
    <button type="submit">Сохранить</button>
  </form>
</div>
</body></html>
