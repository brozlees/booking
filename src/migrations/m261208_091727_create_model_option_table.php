<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%model_option}}`.
 */
class m261208_091727_create_model_option_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%model_option}}', [
            'id' => $this->primaryKey(),
            'model_id' => $this->integer()->notNull(),
            'option_id' => $this->integer()->notNull(),
            'price_override' => $this->decimal(10, 2)->null(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-model_option-model', '{{%model_option}}', 'model_id', '{{%bookable_model}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-model_option-option', '{{%model_option}}', 'option_id', '{{%option}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('uniq-model_option', '{{%model_option}}', ['model_id', 'option_id'], true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%model_option}}');
    }
}
