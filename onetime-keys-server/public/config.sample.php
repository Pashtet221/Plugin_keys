<?php
// Скопируйте этот файл как config.php и заполните поля.
return [
  // Где хранить JSON с ключами
  'storage' => __DIR__ . '/onetime-keys.json',

  // E-mail для уведомлений
  'notify_to' => 'you@example.com',

  // Включить/выключить уведомления на почту
  'notify' => true,

  // Данные входа в админку
  'admin_email' => 'admin@example.com',
  // Получите хеш командой: <?php echo password_hash('ВАШ_ПАРОЛЬ', PASSWORD_DEFAULT);
  'admin_pass_hash' => '$2y$10$CHANGE_THIS_HASH',
];
