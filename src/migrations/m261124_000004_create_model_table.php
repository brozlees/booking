<?php

use yii\db\Migration;

class m261124_000004_create_model_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%bookable_model}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->notNull(),
            'building_id' => $this->integer()->null(),
            'category_id' => $this->integer()->null(),
            'type' => $this->string(30)->notNull()->defaultValue('room'),
            'name' => $this->string(255)->notNull(),
            'code' => $this->string(50)->null(),
            'description' => $this->text(),
            'base_price' => $this->decimal(10, 2)->notNull()->defaultValue(0),
            'capacity' => $this->integer()->null(),
            'duration' => $this->integer()->null(),
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
        $this->addForeignKey('fk-model-object', '{{%bookable_model}}', 'object_id', '{{%bookable_object}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-model-building', '{{%bookable_model}}', 'building_id', '{{%building}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk-model-category', '{{%bookable_model}}', 'category_id', '{{%category}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-model-object', '{{%bookable_model}}', 'object_id');
        $this->createIndex('idx-model-building', '{{%bookable_model}}', 'building_id');
        $this->createIndex('idx-model-category', '{{%bookable_model}}', 'category_id');
        $this->createIndex('idx-model-type', '{{%bookable_model}}', 'type');
        $this->createIndex('idx-model-active', '{{%bookable_model}}', 'is_active');
        $this->createIndex('uniq-model-object-code', '{{%bookable_model}}', ['object_id', 'code'], true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%bookable_model}}');
    }
}
