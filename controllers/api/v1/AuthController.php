<?php

namespace app\controllers\api\v1;

use app\enums\HttpStatusEnum;
use app\models\User;
use app\exceptions\ValidationException;
use Yii;
use yii\base\InvalidConfigException;
use yii\db\Exception;
use yii\rest\Controller;

class AuthController extends Controller
{
    /**
     * @return array
     */
    public function actionSignup(): array
    {
        $user = new User();
        try {
            if ($user->load(Yii::$app->request->getBodyParams(), '') && $user->save()) {
                Yii::$app->response->statusCode = HttpStatusEnum::CREATED->value;
                return [
                    'status' => 'success',
                    'user' => [
                        'email' => $user->email,
                        'name' => $user->name
                    ],
                    'token' => Yii::$app->jwt->generateToken($user)
                ];
            } else {
                throw new ValidationException($user->getErrors());
            }
        } catch (ValidationException $e) {
            Yii::$app->response->statusCode = HttpStatusEnum::UNPROCESSABLE_ENTITY->value;
            return [
                'status' => 'Validate Error',
                'errors' => $e->getErrors()
            ];
        } catch (InvalidConfigException $e) {
            Yii::$app->response->statusCode = HttpStatusEnum::UNPROCESSABLE_ENTITY->value;
            return [
                'status' => 'InvalidConfig Error',
                'errors' => $e->getMessage()
            ];
        } catch (Exception $e) {
            Yii::$app->response->statusCode = HttpStatusEnum::INTERNAL_SERVER_ERROR->value;
            return [
                'status' => 'Error',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * @return array|string[]
     */
    public function actionLogin(): array
    {
        try {
            $request = Yii::$app->request;

            $email = $request->post('email');
            $password = $request->post('password');
            $user = User::findByEmail($email);
            if (!$user || !$user->validatePassword($password)) {
                throw new ValidationException(['credentials' => 'Неверные учетные данные']);
            }
            Yii::$app->response->statusCode = HttpStatusEnum::OK->value;
            return [
                'status' => 'success',
                'user' => [
                    'email' => $user->email,
                    'name' => $user->name
                ],
                'token' => Yii::$app->jwt->generateToken($user)
            ];
        } catch (ValidationException $e) {
            Yii::$app->response->statusCode = HttpStatusEnum::UNPROCESSABLE_ENTITY->value;
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

}
