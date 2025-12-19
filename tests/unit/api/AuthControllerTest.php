<?php

namespace unit\api;

use app\controllers\api\v1\AuthController;
use app\models\User;
use Codeception\Test\Unit;
use Yii;
use yii\base\InvalidConfigException;
use yii\db\Exception;
use yii\web\Request;

class AuthControllerTest extends Unit
{
    /** @var AuthController  */
    private readonly AuthController $controller;

    /**
     * @throws Exception
     */
    protected function _before(): void
    {
        Yii::$app->db->createCommand()->delete(User::tableName())->execute();
        $this->controller = new AuthController('auth', Yii::$app);
    }

    /**
     * @throws InvalidConfigException
     */
    public function testSuccessfulSignup()
    {
        $postData = [
            'name' => 'user',
            'email' => 'test@example.com',
            'rawPassword' => '123456',
            'phone' => '123456',
        ];

        Yii::$app->set('request', $this->prepareRequest($postData));

        $response = $this->controller->actionSignup();

        $this->assertEquals('success', $response['status']);
        $this->assertArrayHasKey('user', $response);
        $this->assertEquals('test@example.com', $response['user']['email']);
        $this->assertEquals('user', $response['user']['name']);

        $user = User::findOne(['email' => 'test@example.com']);
        $this->assertNotNull($user);
        $this->assertTrue(Yii::$app->security->validatePassword('123456', $user->password_hash));
    }

    /**
     * @return void
     * @throws InvalidConfigException
     */
    public function testSignupWithMissingFields()
    {
        $postData = [
            'username' => '',
            'email' => 'invalid-email',
            'password' => '',
        ];

        Yii::$app->set('request', $this->prepareRequest($postData));
        $response = $this->controller->actionSignup();

        $this->assertEquals('Validate Error', $response['status']);
        $this->assertArrayHasKey('errors', $response);
        $this->assertArrayHasKey('phone', $response['errors']);
        $this->assertArrayHasKey('name', $response['errors']);
        $this->assertArrayHasKey('rawPassword', $response['errors']);
        $this->assertArrayHasKey('email', $response['errors']);
    }

    /**
     * @return void
     * @throws InvalidConfigException
     * @throws \yii\base\Exception
     */
    public function testLoginSuccess()
    {
        $user = new User();
        $user->email = 'test@example.com';
        $user->name = 'test';
        $user->phone = '123456';
        $user->setPassword('123456');
        $user->save(false);

        $postData = [
            'email' => 'test@example.com',
            'password' => '123456',
        ];

        Yii::$app->set('request', $this->prepareRequest($postData));

        $response = $this->controller->actionLogin();

        $this->assertEquals('success', $response['status']);
        $this->assertArrayHasKey('user', $response);
        $this->assertEquals('test@example.com', $response['user']['email']);
        $this->assertEquals('test', $response['user']['name']);
    }

    /**
     * @param array $postData
     * @return array|object
     * @throws InvalidConfigException
     */
    private function prepareRequest(array $postData): array|object
    {
        return Yii::createObject([
            'class' => Request::class,
            'bodyParams' => $postData,
        ]);
    }
}
