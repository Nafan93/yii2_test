<?php
$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/test_db.php';

return [
    'id' => 'basic-tests',
    'basePath' => dirname(__DIR__),
    'language' => 'en-US',

    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],

    'components' => [

        'db' => [
            'class' => yii\db\Connection::class,
            'dsn' => sprintf('mysql:host=%s;dbname=%s', getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_NAME') ?: 'yii2_test'),
            'username' => getenv('DB_USER') ?: 'user',
            'password' => getenv('DB_PASSWORD') ?: '12345678',
            'charset' => getenv('DB_CHARSET') ?: 'utf8',
        ],

        'mailer' => [
            'class' => yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            'useFileTransport' => (bool) (getenv('MAILER_USE_FILE_TRANSPORT') ?: true),
            'messageClass' => yii\symfonymailer\Message::class,
        ],

        'assetManager' => [
            'basePath' => __DIR__ . '/../web/assets',
        ],

        'urlManager' => [
            'showScriptName' => true,
        ],

        'user' => [
            'class' => yii\web\User::class,
            'identityClass' => app\models\User::class,
            'enableAutoLogin' => false,
        ],

        'request' => [
            'cookieValidationKey' => 'test',
            'enableCsrfValidation' => false,
        ],
        'queue' => [
            'class' => yii\queue\sync\Queue::class,
        ],
    ],

    'params' => $params,
];
