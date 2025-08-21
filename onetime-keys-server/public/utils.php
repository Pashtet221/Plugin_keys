<?php
function cfg(){ static $c=null; if(!$c){ $c = require __DIR__ . '/config.php'; } return $c; }
function storage_path(){ return cfg()['storage']; }
function load_db(){
    $file = storage_path();
    if (!file_exists($file)) return [];
    $j = file_get_contents($file);
    $d = json_decode($j, true);
    return is_array($d) ? $d : [];
}
function save_db($data){
    $file = storage_path();
    $tmp  = $file . '.tmp';
    $fp = fopen($tmp, 'c+');
    if ($fp){
        if (flock($fp, LOCK_EX)){
            ftruncate($fp, 0);
            fwrite($fp, json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
            fflush($fp);
            flock($fp, LOCK_UN);
        }
        fclose($fp);
        rename($tmp, $file);
    } else {
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
    }
}
function send_notify($subject, $message){
    if (!cfg()['notify']) return;
    $to = cfg()['notify_to'];
    @mail($to, 'Onetime Keys: '.$subject, $message, "Content-Type: text/plain; charset=UTF-8");
}
function key_valid($k){ return is_string($k) && strlen($k) >= 8 && strlen($k) <= 64; }
function generate_key($prefix='KEY', $length=16){
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $s = '';
    for($i=0;$i<$length;$i++){ $s .= $alphabet[random_int(0, strlen($alphabet)-1)]; }
    return $prefix . '-' . $s;
}
