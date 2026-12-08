<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%season}}`.
 */
class m261208_091556_create_season_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%season}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->notNull(),
            'name' => $this->string(255)->notNull(),
            'date_from' => $this->date()->notNull(),
            'date_to' => $this->date()->notNull(),
            'year' => $this->integer()->notNull(),
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-season-object', '{{%season}}', 'object_id', '{{%bookable_object}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-season-object', '{{%season}}', 'object_id');
        $this->createIndex('idx-season-year', '{{%season}}', 'year');
        $this->createIndex('idx-season-dates', '{{%season}}', ['date_from', 'date_to']);
    }

    public function safeDown()
    {
        $this->dropTable('{{%season}}');
    }
}
