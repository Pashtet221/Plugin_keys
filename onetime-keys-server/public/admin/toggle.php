<?php
require __DIR__ . '/auth.php'; require_login();
if (!csrf_check($_GET['t'] ?? '')){ die('CSRF'); }
$k = $_GET['k'] ?? '';
$db = load_db();
if (isset($db[$k])){
  $db[$k]['used'] = empty($db[$k]['used']);
  $db[$k]['used_at'] = $db[$k]['used'] ? date('c') : null;
  save_db($db);
}
header('Location: dashboard.php'); exit;
