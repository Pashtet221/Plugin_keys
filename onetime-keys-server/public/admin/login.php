<?php
require __DIR__ . '/auth.php';
if (is_logged()){ header('Location: dashboard.php'); exit; }
$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['pass'] ?? '';
    if (!$email || !$pass){ $msg = 'Укажите e-mail и пароль'; }
    elseif ($email !== cfg()['admin_email']){ $msg = 'Нет доступа'; }
    elseif (!password_verify($pass, cfg()['admin_pass_hash'])){ $msg = 'Неверный пароль'; }
    else { $_SESSION['ok']=true; header('Location: dashboard.php'); exit; }
}
?><!doctype html><html lang="ru"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Вход — One-time Keys</title>
<link rel="stylesheet" href="style.css"></head><body>
<div class="card">
  <h1>Вход</h1>
  <?php if($msg): ?><div class="alert"><?php echo htmlspecialchars($msg,ENT_QUOTES,'UTF-8'); ?></div><?php endif; ?>
  <form method="post">
    <label>E-mail <input type="email" name="email" required></label>
    <label>Пароль <input type="password" name="pass" required></label>
    <button type="submit">Войти</button>
  </form>
  <p class="muted">Хеш пароля задаётся в <code>config.php</code> (см. <code>config.sample.php</code>).</p>
</div>
</body></html>
