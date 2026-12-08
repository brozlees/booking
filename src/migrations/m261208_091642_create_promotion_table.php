<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%promotion}}`.
 */
class m261208_091642_create_promotion_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%promotion}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->notNull(),
            'category_id' => $this->integer()->null(),
            'name' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'discount_type' => $this->string(20)->notNull()->defaultValue('percent'),
            'discount_value' => $this->decimal(10, 2)->notNull(),
            'date_from' => $this->date()->notNull(),
            'date_to' => $this->date()->notNull(),
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-promotion-object', '{{%promotion}}', 'object_id', '{{%bookable_object}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-promotion-category', '{{%promotion}}', 'category_id', '{{%category}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-promotion-object', '{{%promotion}}', 'object_id');
        $this->createIndex('idx-promotion-dates', '{{%promotion}}', ['date_from', 'date_to']);
        $this->createIndex('idx-promotion-active', '{{%promotion}}', 'is_active');
    }

    public function safeDown()
    {
        $this->dropTable('{{%promotion}}');
    }
}
