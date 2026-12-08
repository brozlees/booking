<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%price_history}}`.
 */
class m261208_091748_create_price_history_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%price_history}}', [
            'id' => $this->primaryKey(),
            'model_id' => $this->integer()->notNull(),
            'price' => $this->decimal(10, 2)->notNull(),
            'source' => $this->string(30)->notNull()->defaultValue('manual'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-price_history-model', '{{%price_history}}', 'model_id', '{{%bookable_model}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-price_history-model', '{{%price_history}}', ['model_id', 'created_at']);
    }

    public function safeDown()
    {
        $this->dropTable('{{%price_history}}');
    }
}
