<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%period}}`.
 */
class m261208_091622_create_period_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%period}}', [
            'id' => $this->primaryKey(),
            'model_id' => $this->integer()->notNull(),
            'season_id' => $this->integer()->null(),
            'date_from' => $this->date()->notNull(),
            'date_to' => $this->date()->notNull(),
            'price' => $this->decimal(10, 2)->notNull(),
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-period-model', '{{%period}}', 'model_id', '{{%bookable_model}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-period-season', '{{%period}}', 'season_id', '{{%season}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-period-model', '{{%period}}', 'model_id');
        $this->createIndex('idx-period-season', '{{%period}}', 'season_id');
        $this->createIndex('idx-period-dates', '{{%period}}', ['model_id', 'date_from', 'date_to']);
    }

    public function safeDown()
    {
        $this->dropTable('{{%period}}');
    }
}
