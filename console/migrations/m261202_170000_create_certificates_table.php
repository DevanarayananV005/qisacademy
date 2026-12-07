<?php

use yii\db\Migration;

/**
 * Creates the `certificates` table: the certificates shown in the "Certificates You Earn" carousel on the home page.
 * `image` holds the file extension; the file is images/certificates/image<encrypted id>.<ext>.
 *
 * The table already exists on the current database, so it is only created when it is missing.
 * That makes the migration safe to run on the existing database (it just gets recorded as applied)
 * and on a fresh database (it creates the table).
 */
class m261202_170000_create_certificates_table extends Migration
{
    public function up()
    {
        if ($this->db->schema->getTableSchema('{{%certificates}}', true) !== null) {
            echo "    > table {{%certificates}} already exists, nothing to create\n";
            return;
        }

        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb3 ENGINE=InnoDB';
        }

        $this->createTable('{{%certificates}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'image' => $this->string(255)->notNull()->comment('Image file extension; file is images/certificates/image<encrypted id>.<ext>'),
            'image_alt' => $this->string(255)->null(),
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
        $this->dropTable('{{%certificates}}');
    }
}
