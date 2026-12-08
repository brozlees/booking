<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%publication}}`.
 */
class m261208_093708_create_publication_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%publication}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->null(),
            'page_id' => $this->integer()->null(),
            'page_category_id' => $this->integer()->null(),
            'title' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull(),
            'excerpt' => $this->text(),
            'content' => $this->text(),
            'cover' => $this->string(500),
            'meta_title' => $this->string(255),
            'meta_description' => $this->string(500),
            'views' => $this->integer()->notNull()->defaultValue(0),
            'is_published' => $this->boolean()->notNull()->defaultValue(true),
            'published_at' => $this->timestamp()->null(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-publication-object', '{{%publication}}', 'object_id', '{{%bookable_object}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-publication-page', '{{%publication}}', 'page_id', '{{%page}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk-publication-category', '{{%publication}}', 'page_category_id', '{{%page_category}}', 'id', 'SET NULL', 'CASCADE');

        $this->createIndex('idx-publication-object', '{{%publication}}', 'object_id');
        $this->createIndex('idx-publication-page', '{{%publication}}', 'page_id');
        $this->createIndex('idx-publication-category', '{{%publication}}', 'page_category_id');
        $this->createIndex('idx-publication-published', '{{%publication}}', 'is_published');
        $this->createIndex('idx-publication-date', '{{%publication}}', 'published_at');
        $this->createIndex('uniq-publication-object-slug', '{{%publication}}', ['object_id', 'slug'], true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%publication}}');
    }
}
