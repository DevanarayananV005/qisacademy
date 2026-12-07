<?php

use yii\db\Migration;

/**
 * Creates the `home_about` table (the "About QIS Academy" block of the home page).
 *
 * The table already exists on the current database, so it is only created when it is missing.
 * That makes the migration safe to run on the existing database (it just gets recorded as applied)
 * and on a fresh database (it creates the table). The table is meant to hold a single row;
 * the admin controller enforces that.
 */
class m261202_120000_create_home_about_table extends Migration
{
    public function up()
    {
        if ($this->db->schema->getTableSchema('{{%home_about}}', true) !== null) {
            echo "    > table {{%home_about}} already exists, nothing to create\n";
            return;
        }

        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb3 ENGINE=InnoDB';
        }

        $this->createTable('{{%home_about}}', [
            'id' => $this->primaryKey(),
            'badge' => $this->string(255)->notNull()->comment('Small label above the title, e.g. "Who We Are"'),
            'title' => $this->string(255)->notNull()->comment('Title, e.g. "About"'),
            'title_highlight' => $this->string(255)->notNull()->comment('Part of the title shown in red, e.g. "QIS Academy"'),
            'description' => $this->text()->notNull()->comment('About text, HTML from the CKEditor field'),
            'bg_image' => $this->string(255)->null()->comment('Image file extension; file is images/home-about/bg_image<encrypted id>.<ext>'),
            'button_text' => $this->string(255)->null()->defaultValue('See More'),
            'button_link' => $this->string(255)->null()->defaultValue('/about'),
            'status' => $this->tinyInteger(1)->notNull()->defaultValue(1)->comment('1=active, 0=inactive'),
            'CB' => $this->integer()->null(),
            'UB' => $this->integer()->null(),
            'DOC' => $this->dateTime()->null(),
            'DOU' => $this->dateTime()->null(),
        ], $tableOptions);
    }

    public function down()
    {
        $this->dropTable('{{%home_about}}');
    }
}
