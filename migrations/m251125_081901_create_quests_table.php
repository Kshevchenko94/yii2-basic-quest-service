<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%quests}}`.
 */
class m251125_081901_create_quests_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable('quests', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'work_hours_from' => $this->time()->notNull(),
            'work_hours_to' => $this->time()->notNull(),
            'quest_duration' => $this->integer()->notNull(),
            'is_night_schedule' => $this->boolean()->defaultValue(false),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropTable('{{%quests}}');
    }
}
