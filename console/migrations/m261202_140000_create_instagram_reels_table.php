<?php

use yii\db\Migration;

/**
 * Creates the `instagram_reels` table (the Instagram reels shown in the "Reels" tab of the home page testimonials).
 * `reel_url` holds the embed address, e.g. https://www.instagram.com/reel/DZr_9IpjUaV/embed/ .
 *
 * The table already exists on the current database, so it is only created when it is missing.
 * That makes the migration safe to run on the existing database (it just gets recorded as applied)
 * and on a fresh database (it creates the table).
 */
class m261202_140000_create_instagram_reels_table extends Migration
{
    public function up()
    {
        if ($this->db->schema->getTableSchema('{{%instagram_reels}}', true) !== null) {
            echo "    > table {{%instagram_reels}} already exists, nothing to create\n";
            return;
        }

        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb3 ENGINE=InnoDB';
        }

        $this->createTable('{{%instagram_reels}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->null()->comment('Label shown in the admin panel only'),
            'reel_url' => $this->string(500)->notNull()->comment('Embed URL, e.g. https://www.instagram.com/reel/<code>/embed/'),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'status' => $this->tinyInteger(1)->notNull()->defaultValue(1)->comment('1=active, 0=inactive'),
            'CB' => $this->integer()->null(),
            'UB' => $this->integer()->null(),
            'DOC' => $this->dateTime()->null(),
            'DOU' => $this->dateTime()->null(),
        ], $tableOptions);
    }

    public function down()
    {
        $this->dropTable('{{%instagram_reels}}');
    }
}
