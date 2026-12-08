<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%page}}`.
 */
class m261208_093625_create_page_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%page}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->null(),
            'type' => $this->string(50)->notNull()->defaultValue('static'),
            'page_category_id' => $this->integer()->null(),
            'parent_id' => $this->integer()->null(),
            'title' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull(),
            'excerpt' => $this->text(),
            'content' => $this->text(),
            'cover' => $this->string(500),
            'meta_title' => $this->string(255),
            'meta_description' => $this->string(500),
            'meta_keywords' => $this->string(500),
            'is_published' => $this->boolean()->notNull()->defaultValue(true),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'published_at' => $this->timestamp()->null(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-page-object', '{{%page}}', 'object_id', '{{%bookable_object}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-page-category', '{{%page}}', 'page_category_id', '{{%page_category}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk-page-parent', '{{%page}}', 'parent_id', '{{%page}}', 'id', 'SET NULL', 'CASCADE');

        $this->createIndex('idx-page-object', '{{%page}}', 'object_id');
        $this->createIndex('idx-page-type', '{{%page}}', 'type');
        $this->createIndex('idx-page-category', '{{%page}}', 'page_category_id');
        $this->createIndex('idx-page-published', '{{%page}}', 'is_published');
        $this->createIndex('uniq-page-object-slug', '{{%page}}', ['object_id', 'slug'], true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%page}}');
    }
}
