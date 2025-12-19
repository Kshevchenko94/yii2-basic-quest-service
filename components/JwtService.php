<?php

namespace app\components;

use app\models\User;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Yii;
use yii\base\Component;

final class JwtService extends Component
{
    public string $secret;
    public int $duration = 3600;
    const string ALGORITHM_HS256 = 'HS256';

    /**
     * @param User $user
     * @return string
     */
    public function generateToken(User $user): string
    {
        $payload = [
            'iss' => Yii::$app->request->hostInfo,
            'aud' => Yii::$app->request->hostInfo,
            'iat' => time(),
            'exp' => time() + $this->duration,
            'data' => [
                'id' => $user->id,
                'email' => $user->email,
            ]
        ];

        return JWT::encode($payload, $this->secret, self::ALGORITHM_HS256);
    }

    /**
     * @param string $token
     * @return array
     */
    public function validateToken(string $token): array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, self::ALGORITHM_HS256));
            return (array) $decoded->data;
        } catch (Exception $exception) {
            return [];
        }
    }
}
