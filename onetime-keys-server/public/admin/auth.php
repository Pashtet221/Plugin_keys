<?php
// public/admin/auth.php
session_start();
require __DIR__ . '/../utils.php';
$cfg = cfg();

function is_logged(){ return !empty($_SESSION['ok']); }
function require_login(){ if (!is_logged()){ header('Location: login.php'); exit; } }
function csrf_token(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_check($t){ return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t ?? ''); }
