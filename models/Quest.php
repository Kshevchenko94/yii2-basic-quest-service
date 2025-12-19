<?php

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "quests".
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string $work_hours_from
 * @property string $work_hours_to
 * @property int $quest_duration
 * @property int|null $is_night_schedule
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property QuestSlots[] $questSlots
 */
class Quest extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'quests';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['description'], 'default', 'value' => null],
            [['is_night_schedule'], 'default', 'value' => 0],
            [['title', 'work_hours_from', 'work_hours_to', 'quest_duration'], 'required'],
            [['description'], 'string'],
            [['work_hours_from', 'work_hours_to', 'created_at', 'updated_at'], 'safe'],
            [['quest_duration', 'is_night_schedule'], 'integer'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'description' => 'Description',
            'work_hours_from' => 'Work Hours From',
            'work_hours_to' => 'Work Hours To',
            'quest_duration' => 'Quest Duration',
            'is_night_schedule' => 'Is Night Schedule',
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
        return $this->hasMany(QuestSlots::class, ['quest_id' => 'id']);
    }

}
