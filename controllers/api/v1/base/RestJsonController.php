<?php

namespace app\controllers\api\v1\base;

use app\components\JwtAuth;
use yii\filters\ContentNegotiator;
use yii\rest\Controller;
use yii\web\Response;

abstract class RestJsonController extends Controller
{
    public $enableCsrfValidation = false;
    const int PAGE_SIZE = 10;
    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];
    public function behaviors(): array
    {
        return [
            'authenticator' => [
                'class' => JwtAuth::class,
                'except' => ['options'],
            ],
            'contentNegotiator' => [
                'class' => ContentNegotiator::class,
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
        ];
    }
}
