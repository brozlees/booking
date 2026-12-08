<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%service}}`.
 */
class m261208_093747_create_service_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%service}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->notNull(),
            'service_category_id' => $this->integer()->null(),
            'name' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull(),
            'short_description' => $this->string(500),
            'description' => $this->text(),
            'cover' => $this->string(500),
            'price' => $this->decimal(10, 2)->null(),
            'price_unit' => $this->string(50)->null(),
            'duration' => $this->integer()->null(),
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-service-object', '{{%service}}', 'object_id', '{{%bookable_object}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-service-category', '{{%service}}', 'service_category_id', '{{%service_category}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-service-object', '{{%service}}', 'object_id');
        $this->createIndex('idx-service-category', '{{%service}}', 'service_category_id');
        $this->createIndex('idx-service-active', '{{%service}}', 'is_active');
        $this->createIndex('uniq-service-object-slug', '{{%service}}', ['object_id', 'slug'], true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%service}}');
    }
}
