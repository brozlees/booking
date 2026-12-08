<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%service_category}}`.
 */
class m261208_093729_create_service_category_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%service_category}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->notNull(),
            'parent_id' => $this->integer()->null(),
            'name' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-service_category-object', '{{%service_category}}', 'object_id', '{{%bookable_object}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-service_category-parent', '{{%service_category}}', 'parent_id', '{{%service_category}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-service_category-object', '{{%service_category}}', 'object_id');
        $this->createIndex('uniq-service_category-slug', '{{%service_category}}', ['object_id', 'slug'], true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%service_category}}');
    }
}
