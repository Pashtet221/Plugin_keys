# One-time Keys Server (JSON)

Простой сервер для одноразовой активации ключей:
- API: `/api.php` (`action=activate&key=...`) — помечает ключ использованным и возвращает `{"status":"ok"}`.
- Админка: `/admin/` — вход, список ключей, генератор, импорт/экспорт (CSV-экспорт), пометка used/unused, удаление.
- Уведомления: письма админу при успешной активации.

## Установка
1. Залейте папку `public/` на хостинг (в веб-каталог).
2. Скопируйте `public/config.sample.php` как `public/config.php` и заполните:
   - `storage` — путь к `onetime-keys.json` (создастся автоматически).
   - `notify_to`, `notify` — для e-mail уведомлений.
   - `admin_email`, `admin_pass_hash` — доступ в админку.
     Хеш пароля получите в PHP: `password_hash('ВАШ_ПАРОЛЬ', PASSWORD_DEFAULT)`.
3. Зайдите на `/admin/login.php`, авторизуйтесь.
4. Сгенерируйте ключи в `/admin/generate.php` или добавьте вручную.

## Интеграция в плагин
В плагине задан URL API (см. `includes/class-onetime-license.php`):
```
const API_URL = 'https://yourdomain.com/path/to/onetime-keys/api.php';
```
Плагин отправляет `POST action=activate&key=...` и ожидает JSON `{"status":"ok"}`.

## Примечания
- Хранилище — обычный JSON, подходит для простых случаев. При высокой нагрузке можно заменить на БД.
- Почтовые уведомления используют `mail()` — при желании замените на SMTP.
