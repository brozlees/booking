<?php

use yii\db\Migration;

class m261124_000002_create_building_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%building}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->notNull(),
            'name' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
        $this->addForeignKey('fk-building-object', '{{%building}}', 'object_id', '{{%bookable_object}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-building-object', '{{%building}}', 'object_id');
        $this->createIndex('idx-building-active', '{{%building}}', 'is_active');
    }

    public function safeDown()
    {
        $this->dropTable('{{%building}}');
    }
}
