<?php
require __DIR__ . '/auth.php'; require_login();
$db = load_db();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="onetime-keys-' . date('Ymd-His') . '.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['key','used','used_at']);
foreach($db as $k=>$v){
  fputcsv($out, [$k, !empty($v['used'])?'1':'0', $v['used_at'] ?? '']);
}
fclose($out);
exit;
