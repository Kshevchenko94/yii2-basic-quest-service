<?php

namespace app\components;

use app\models\User;
use Yii;
use yii\base\ActionFilter;

class JwtAuth extends ActionFilter
{
    /**
     * @param $action
     * @return bool
     */
    public function beforeAction($action): bool
    {
        $authHeader = Yii::$app->request->getHeaders()->get('Authorization');
        if ($authHeader && preg_match('/^Bearer\s+(.*?)$/i', $authHeader, $matches)) {
            $token = $matches[1];
            $payload = Yii::$app->jwt->validateToken($token);
            if ($payload && isset($payload['id'])) {
                $user = User::findIdentity($payload['id']);
                if ($user) {
                    Yii::$app->user->setIdentity($user); // ← ключевой момент
                }
            }
        }
        return parent::beforeAction($action);
    }
}
