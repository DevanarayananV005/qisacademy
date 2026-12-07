<?php

use yii\db\Migration;

/**
 * Creates the `training_tools_category` and `training_tools` tables
 * (the "Tools For Training" tabs of the home page and the tools shown in each tab).
 *
 * Both tables already exist on the current database, so each table is only created when it is missing.
 * That makes the migration safe to run on the existing database (it just gets recorded as applied)
 * and on a fresh database (it creates both tables).
 */
class m261202_130000_create_training_tools_tables extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb3 ENGINE=InnoDB';
        }

        if ($this->db->schema->getTableSchema('{{%training_tools_category}}', true) === null) {
            $this->createTable('{{%training_tools_category}}', [
                'id' => $this->primaryKey(),
                'name' => $this->string(255)->notNull(),
                'icon' => $this->string(255)->notNull()->comment('Font Awesome class, e.g. "fa fa-brain"'),
                'sort_order' => $this->integer()->notNull()->defaultValue(0),
                'status' => $this->tinyInteger(1)->notNull()->defaultValue(1)->comment('1=active, 0=inactive'),
                'CB' => $this->integer()->null(),
                'UB' => $this->integer()->null(),
                'DOC' => $this->dateTime()->null(),
                'DOU' => $this->dateTime()->null(),
            ], $tableOptions);
        } else {
            echo "    > table {{%training_tools_category}} already exists, nothing to create\n";
        }

        if ($this->db->schema->getTableSchema('{{%training_tools}}', true) === null) {
            $this->createTable('{{%training_tools}}', [
                'id' => $this->primaryKey(),
                'category_id' => $this->integer()->notNull(),
                'name' => $this->string(255)->notNull(),
                'image' => $this->string(255)->null()->comment('Image file extension; file is images/training-tools/image<encrypted id>.<ext>'),
                'sort_order' => $this->integer()->notNull()->defaultValue(0),
                'status' => $this->tinyInteger(1)->notNull()->defaultValue(1)->comment('1=active, 0=inactive'),
                'CB' => $this->integer()->null(),
                'UB' => $this->integer()->null(),
                'DOC' => $this->dateTime()->null(),
                'DOU' => $this->dateTime()->null(),
            ], $tableOptions);
            $this->createIndex('category_id', '{{%training_tools}}', 'category_id');
        } else {
            echo "    > table {{%training_tools}} already exists, nothing to create\n";
        }
    }

    public function down()
    {
        $this->dropTable('{{%training_tools}}');
        $this->dropTable('{{%training_tools_category}}');
    }
}
