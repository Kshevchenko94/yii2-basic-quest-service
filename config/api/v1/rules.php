<?php

return [
    [
        'class' => 'yii\web\GroupUrlRule',
        'prefix' => 'api/v1',
        'rules' => [
            'POST auth/register' => 'auth/signup',
            'POST auth/login' => 'auth/login',

            'GET quests' => 'quest/list',
            'GET quest/<id>' => 'quest/view',

            'GET quest-slots/<id>' => 'slot/view',

            'POST reserve/<id>' => 'booking/reserve',

            'GET bookings' => 'booking/index',
            'POST booking-cancel/<id>' => 'booking/cancel',
        ],
    ],
];
