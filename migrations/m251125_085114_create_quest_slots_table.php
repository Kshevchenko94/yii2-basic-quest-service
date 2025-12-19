<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%quest_slots}}`.
 */
class m251125_085114_create_quest_slots_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable('quest_slots', [
            'id' => $this->primaryKey(),
            'quest_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->null(),
            'date' => $this->date()->notNull(),
            'time' => $this->time()->notNull(),
            'order_state' => $this->string(20)->defaultValue('created'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx-quest_slots-quest_id-date-time', 'quest_slots', ['quest_id', 'date', 'time']);
        $this->createIndex('idx-quest_slots-user_id', 'quest_slots', 'user_id');
        $this->addForeignKey('fk-quest_slots-quest_id', 'quest_slots', 'quest_id', 'quests', 'id', 'CASCADE');
        $this->addForeignKey('fk-quest_slots-user_id', 'quest_slots', 'user_id', 'users', 'id', 'SET NULL');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropTable('{{%quest_slots}}');
    }
}
