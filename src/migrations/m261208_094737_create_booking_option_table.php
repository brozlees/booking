<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%booking_option}}`.
 */
class m261208_094737_create_booking_option_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%booking_option}}', [
            'id' => $this->primaryKey(),
            'booking_id' => $this->integer()->notNull(),
            'booking_item_id' => $this->integer()->null(),
            'option_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->notNull()->defaultValue(1),
            'price' => $this->decimal(10, 2)->notNull(),
            'total' => $this->decimal(12, 2)->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-booking_option-booking', '{{%booking_option}}', 'booking_id', '{{%booking}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-booking_option-item', '{{%booking_option}}', 'booking_item_id', '{{%booking_item}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-booking_option-option', '{{%booking_option}}', 'option_id', '{{%option}}', 'id', 'RESTRICT', 'CASCADE');

        $this->createIndex('idx-booking_option-booking', '{{%booking_option}}', 'booking_id');
        $this->createIndex('idx-booking_option-item', '{{%booking_option}}', 'booking_item_id');
    }

    public function safeDown()
    {
        $this->dropTable('{{%booking_option}}');
    }
}
