<?php

use yii\db\Migration;

/**
 * Creates the `hero_section` table used by the "Hero Section" page of the admin panel.
 *
 * The table is meant to hold a single row (the home page hero). The controller enforces
 * that; the table itself has no unique constraint so the row can be replaced if ever needed.
 * The old `slider` table is left untouched.
 */
class m261202_100000_create_hero_section_table extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%hero_section}}', [
            'id' => $this->primaryKey(),
            'hero_pill' => $this->string(255)->notNull()->comment('Small pill text above the heading'),
            'hero_header' => $this->text()->notNull()->comment('Heading, HTML from the CKEditor field'),
            'hero_description' => $this->text()->notNull()->comment('Plain text description'),
            'hero_image' => $this->string(255)->null()->comment('Image file extension; file is images/hero-section/hero_image<encrypted id>.<ext>'),
            'CB' => $this->integer()->null(),
            'UB' => $this->integer()->null(),
            'DOC' => $this->date()->null(),
            'DOU' => $this->timestamp()->null()->defaultExpression('CURRENT_TIMESTAMP'),
        ], $tableOptions);
    }

    public function down()
    {
        $this->dropTable('{{%hero_section}}');
    }
}
