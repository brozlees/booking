<?php

use yii\db\Migration;

class m261124_000003_create_category_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->notNull(),
            'parent_id' => $this->integer()->null(),
            'type' => $this->string(30)->notNull()->defaultValue('room_type'),
            'name' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
        $this->addForeignKey('fk-category-object', '{{%category}}', 'object_id', '{{%bookable_object}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-category-parent', '{{%category}}', 'parent_id', '{{%category}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-category-object', '{{%category}}', 'object_id');
        $this->createIndex('idx-category-type', '{{%category}}', 'type');
    }

    public function safeDown()
    {
        $this->dropTable('{{%category}}');
    }
}
