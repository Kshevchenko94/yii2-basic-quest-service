<?php

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "quest_slots".
 *
 * @property int $id
 * @property int $quest_id
 * @property int|null $user_id
 * @property string $date
 * @property string $time
 * @property string|null $order_state
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Quest $quest
 * @property User $user
 */
class QuestSlots extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'quest_slots';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['user_id'], 'default', 'value' => null],
            [['order_state'], 'default', 'value' => 'created'],
            [['quest_id', 'date', 'time'], 'required'],
            [['quest_id', 'user_id'], 'integer'],
            [['date', 'time', 'created_at', 'updated_at'], 'safe'],
            [['order_state'], 'string', 'max' => 20],
            [['quest_id'], 'exist', 'skipOnError' => true, 'targetClass' => Quest::class, 'targetAttribute' => ['quest_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'quest_id' => 'Quest ID',
            'user_id' => 'User ID',
            'date' => 'Date',
            'time' => 'Time',
            'order_state' => 'Order State',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Quest]].
     *
     * @return ActiveQuery
     */
    public function getQuest(): ActiveQuery
    {
        return $this->hasOne(Quest::class, ['id' => 'quest_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return ActiveQuery
     */
    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

}
