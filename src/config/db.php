<?php

return [
    'class' => \yii\db\Connection::class,
    'dsn' => 'mysql:host=' . (getenv('DB_HOST') ?: 'mysql')
        . ';port=3306;dbname=' . (getenv('DB_NAME') ?: 'bookora_db'),
    'username' => getenv('DB_USER') ?: 'bookora_user',
    'password' => getenv('DB_PASSWORD') ?: 'bookora_pass',
    'charset' => 'utf8mb4',
];