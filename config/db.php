<?php

return [
    'class' => 'yii\\db\\Connection',
    'dsn' => sprintf('mysql:host=%s;dbname=%s', getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_NAME') ?: 'yii2_test'),
    'username' => getenv('DB_USER') ?: 'user',
    'password' => getenv('DB_PASSWORD') ?: '12345678',
    'charset' => getenv('DB_CHARSET') ?: 'utf8',

    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',
];
