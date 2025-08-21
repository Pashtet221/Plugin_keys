<?php
// public/api.php — обработчик активации одноразовых ключей
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/utils.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$key    = trim($_POST['key'] ?? $_GET['key'] ?? '');

if ($action !== 'activate' || !$key){
    echo json_encode(['status'=>'error','message'=>'Bad params'], JSON_UNESCAPED_UNICODE); exit;
}

$db = load_db();

if (!isset($db[$key])){
    echo json_encode(['status'=>'fail','message'=>'Invalid key'], JSON_UNESCAPED_UNICODE); exit;
}
if (!empty($db[$key]['used'])){
    echo json_encode(['status'=>'fail','message'=>'Key already used'], JSON_UNESCAPED_UNICODE); exit;
}

// помечаем использованным
$db[$key]['used'] = true;
$db[$key]['used_at'] = date('c');
save_db($db);

// уведомление
send_notify('Активация ключа', "Ключ: {$key}\nВремя: ".date('Y-m-d H:i:s'));

echo json_encode(['status'=>'ok','message'=>'Activated'], JSON_UNESCAPED_UNICODE);
