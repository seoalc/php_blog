Test site blog

Требуется:
- PHP 8.1+
- MySQL
- Composer
- OSPanel (или любой локальный сервер)

Выполнить composer install
Создать базу данных php_blog
Импортировать database/schema.sql
Настроить подключение config/config.php
Заполнить базу тестовыми данными, выполнив php database/seed.php

При повторном запуске seed.php существующие данные будут очищены и заполнены заново.