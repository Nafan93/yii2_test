<?php
$db = require __DIR__ . '/db.php';
// test database! Important not to run tests on production or development databases
$db['dsn'] = sprintf('mysql:host=%s;dbname=%s', getenv('DB_HOST') ?: '127.0.0.1', getenv('TEST_DB_NAME') ?: 'yii2basic_test');

return $db;
