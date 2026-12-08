<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%booking_item}}`.
 */
class m261208_094732_create_booking_item_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%booking_item}}', [
            'id' => $this->primaryKey(),
            'booking_id' => $this->integer()->notNull(),
            'model_id' => $this->integer()->notNull(),
            'date_from' => $this->date()->notNull(),
            'date_to' => $this->date()->null(),
            'time_from' => $this->time()->null(),
            'time_to' => $this->time()->null(),
            'quantity' => $this->integer()->notNull()->defaultValue(1),
            'price' => $this->decimal(10, 2)->notNull(),
            'total' => $this->decimal(12, 2)->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-booking_item-booking', '{{%booking_item}}', 'booking_id', '{{%booking}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-booking_item-model', '{{%booking_item}}', 'model_id', '{{%bookable_model}}', 'id', 'RESTRICT', 'CASCADE');

        $this->createIndex('idx-booking_item-booking', '{{%booking_item}}', 'booking_id');
        $this->createIndex('idx-booking_item-model_dates', '{{%booking_item}}', ['model_id', 'date_from', 'date_to']);
        $this->createIndex('idx-booking_item-model_slot', '{{%booking_item}}', ['model_id', 'date_from', 'time_from']);
    }

    public function safeDown()
    {
        $this->dropTable('{{%booking_item}}');
    }
}
