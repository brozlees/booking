<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%option}}`.
 */
class m261208_091703_create_option_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%option}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->notNull(),
            'name' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'price' => $this->decimal(10, 2)->notNull()->defaultValue(0),
            'price_type' => $this->string(20)->notNull()->defaultValue('per_stay'),
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-option-object', '{{%option}}', 'object_id', '{{%bookable_object}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-option-object', '{{%option}}', 'object_id');
        $this->createIndex('idx-option-active', '{{%option}}', 'is_active');
    }

    public function safeDown()
    {
        $this->dropTable('{{%option}}');
    }
}
