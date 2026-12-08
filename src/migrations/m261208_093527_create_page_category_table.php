<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%page_category}}`.
 */
class m261208_093527_create_page_category_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%page_category}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->null(),
            'parent_id' => $this->integer()->null(),
            'name' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-page_category-object', '{{%page_category}}', 'object_id', '{{%bookable_object}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-page_category-parent', '{{%page_category}}', 'parent_id', '{{%page_category}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-page_category-object', '{{%page_category}}', 'object_id');
        $this->createIndex('uniq-page_category-slug', '{{%page_category}}', ['object_id', 'slug'], true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%page_category}}');
    }
}
