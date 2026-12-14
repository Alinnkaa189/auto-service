# АвтоМастер.РФ — портал онлайн-записи в автосервис
 
Учебный проект на Laravel 11: клиент оставляет заявку, администратор назначает мастера,
мастер берёт в работу и завершает, клиент оставляет отзыв.
 
## Требования
 
- PHP 8.2+
- Composer 2
- Node.js 20+ и npm
- SQLite (по умолчанию) или MySQL 8
 
## Установка
 
```bash
git clone <https://github.com/Alinnkaa189/auto-service> auto-service
cd auto-service
composer install
cp .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite -Force   # macOS/Linux: touch database/database.sqlite
php artisan migrate --seed
npm install
```
 
## Запуск
 
Терминал 1:
 
```bash
php artisan serve
```
 
Терминал 2:
 
```bash
npm run dev
```
 
Открыть http://127.0.0.1:8000
 
## Демо-учётки
 
| Роль   | Логин      | Пароль      |
|--------|------------|-------------|
| Админ  | AutoAdmin  | Demo2027    |
| Мастер | Master1    | Master2027  |
| Клиент | client1    | Client2027  |
 
## Тесты
 
```bash
php artisan test
php artisan test --coverage --min=70
```
 
## Структура
 
- `app/Enums/ApplicationStatus.php` — статусы и разрешённые переходы
- `app/Services/ApplicationStatusService.php` — смена статусов
- `app/Http/Middleware/EnsureRole.php` — защита панелей по роли
- `app/Policies/ApplicationPolicy.php` — доступ к заявкам
- `docs/ER.png` — ER-диаграмма
- `docs/mockups/` — HTML-макеты всех страниц 