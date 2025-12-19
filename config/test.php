<?php

use app\components\JwtService;
use app\services\booking\BookingService;
use app\services\interfaces\booking\BookingServiceInterface;
use app\services\interfaces\slot\SlotServiceInterface;
use app\services\slot\SlotService;

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/test_db.php';

/**
 * Application configuration shared by all test types
 */
return [
    'id' => 'basic-tests',
    'basePath' => dirname(__DIR__),
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'container' => [
        'definitions' => [
            SlotServiceInterface::class => SlotService::class,
            BookingServiceInterface::class => BookingService::class,
        ]
    ],
    'language' => 'en-US',
    'components' => [
        'jwt' => [
            'class' => JwtService::class,
            'secret' => $params['jwtSecret'],
            'duration' => $params['jwtDuration'],
        ],
        'db' => $db,
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            // send all mails to a file by default.
            'useFileTransport' => true,
            'messageClass' => 'yii\symfonymailer\Message'
        ],
        'assetManager' => [
            'basePath' => __DIR__ . '/../web/assets',
        ],
        'urlManager' => [
            'showScriptName' => true,
        ],
        'user' => [
            'class' => 'yii\web\User',
            'enableSession' => false,
            'identityClass' => 'app\models\User',
        ],
    ],
    'params' => $params,
];
