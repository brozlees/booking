<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%client}}`.
 */
class m261208_094724_create_client_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%client}}', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->null(),
            'user_id' => $this->integer()->null(),
            'first_name' => $this->string(100)->notNull(),
            'last_name' => $this->string(100)->null(),
            'middle_name' => $this->string(100)->null(),
            'email' => $this->string(255)->null(),
            'phone' => $this->string(30)->notNull(),
            'birth_date' => $this->date()->null(),
            'passport' => $this->string(50)->null(),
            'notes' => $this->text(),
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-client-object', '{{%client}}', 'object_id', '{{%bookable_object}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk-client-user', '{{%client}}', 'user_id', '{{%user}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-client-object', '{{%client}}', 'object_id');
        $this->createIndex('idx-client-phone', '{{%client}}', 'phone');
        $this->createIndex('idx-client-email', '{{%client}}', 'email');
    }

    public function safeDown()
    {
        $this->dropTable('{{%client}}');
    }
}
