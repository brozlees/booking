<?php

use yii\db\Migration;

class m261124_000001_create_object_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%bookable_object}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'type' => $this->string(30)->notNull()->defaultValue('hotel'),
            'address' => $this->text(),
            'description' => $this->text(),
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
        $this->createIndex('idx-object-type', '{{%bookable_object}}', 'type');
        $this->createIndex('idx-object-active', '{{%bookable_object}}', 'is_active');
    }

    public function safeDown()
    {
        $this->dropTable('{{%bookable_object}}');
    }
}
