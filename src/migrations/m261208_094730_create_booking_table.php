<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%booking}}`.
 */
class m261208_094730_create_booking_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%booking}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->notNull(),
            'client_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->null(),
            'number' => $this->string(50)->notNull(),
            'type' => $this->string(30)->notNull()->defaultValue('room'),
            'status' => $this->string(30)->notNull()->defaultValue('draft'),
            'date_from' => $this->date()->null(),
            'date_to' => $this->date()->null(),
            'total_price' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'options_price' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'discount' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'paid_amount' => $this->decimal(12, 2)->notNull()->defaultValue(0),
            'currency' => $this->string(3)->notNull()->defaultValue('RUB'),
            'source' => $this->string(30)->notNull()->defaultValue('website'),
            'comment' => $this->text(),
            'expires_at' => $this->timestamp()->null(),
            'confirmed_at' => $this->timestamp()->null(),
            'cancelled_at' => $this->timestamp()->null(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-booking-object', '{{%booking}}', 'object_id', '{{%bookable_object}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-booking-client', '{{%booking}}', 'client_id', '{{%client}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-booking-user', '{{%booking}}', 'user_id', '{{%user}}', 'id', 'SET NULL', 'CASCADE');

        $this->createIndex('idx-booking-object', '{{%booking}}', 'object_id');
        $this->createIndex('idx-booking-client', '{{%booking}}', 'client_id');
        $this->createIndex('idx-booking-status', '{{%booking}}', 'status');
        $this->createIndex('idx-booking-type', '{{%booking}}', 'type');
        $this->createIndex('idx-booking-dates', '{{%booking}}', ['date_from', 'date_to']);
        $this->createIndex('uniq-booking-number', '{{%booking}}', 'number', true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%booking}}');
    }
}
