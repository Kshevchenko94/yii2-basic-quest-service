<?php

namespace app\models;

use Yii;
use yii\base\Exception;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property string $phone
 * @property string $name
 * @property string $email
 * @property string $password_hash
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property QuestSlots[] $questSlots
 */
class User extends ActiveRecord implements IdentityInterface
{
    public ?string $rawPassword = null;

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['phone', 'name', 'email', 'rawPassword'], 'required'],
            [['password_hash'], 'safe'],
            ['email', 'email'],
            ['email', 'unique'],
            ['phone', 'unique'],
            ['rawPassword', 'string', 'min' => 6],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'phone' => 'Phone',
            'name' => 'Name',
            'email' => 'Email',
            'password_hash' => 'Password Hash',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[QuestSlots]].
     *
     * @return ActiveQuery
     */
    public function getQuestSlots(): ActiveQuery
    {
        return $this->hasMany(QuestSlots::class, ['user_id' => 'id']);
    }

    /**
     * @param $id
     * @return User|null
     */
    public static function findIdentity($id): ?User
    {
        return static::findOne($id);
    }

    /**
     * @param $token
     * @param $type
     * @return null
     */
    public static function findIdentityByAccessToken($token, $type = null): null
    {
        // Реализация через JWT
        return null;
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return null
     */
    public function getAuthKey(): null
    {
        return null;
    }

    /**
     * @param $email
     * @return User|null
     */
    public static function findByEmail($email): ?User
    {
        return static::findOne(['email' => $email]);
    }

    /**
     * @param $authKey
     * @return bool
     */
    public function validateAuthKey($authKey): bool
    {
        return false;
    }

    /**
     * @param string $password
     * @return bool
     */
    public function validatePassword(string $password): bool
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * @param string $password
     * @return void
     * @throws Exception
     */
    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * @throws Exception
     */
    public function beforeSave($insert): bool
    {
        if (parent::beforeSave($insert)) {
            if ($this->rawPassword) {
                $this->setPassword($this->rawPassword);
            }

            return true;
        }
        return false;
    }
}
