<?php

use yii\db\Migration;

/**
 * Creates the `hiring_partners` table (logos shown in the two "Our Hiring Partners" rows of the home page).
 *
 * The table already exists on the current database, so the table is only created when it is missing.
 * That makes the migration safe to run on the existing database (it just gets recorded as applied)
 * and on a fresh database (it creates the table).
 */
class m261202_110000_create_hiring_partners_table extends Migration
{
    public function up()
    {
        if ($this->db->schema->getTableSchema('{{%hiring_partners}}', true) !== null) {
            echo "    > table {{%hiring_partners}} already exists, nothing to create\n";
            return;
        }

        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb3 ENGINE=InnoDB';
        }

        $this->createTable('{{%hiring_partners}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'logo' => $this->string(255)->notNull()->comment('Logo file extension; file is images/hiring-partners/logo<encrypted id>.<ext>'),
            'logo_alt' => $this->string(255)->null(),
            'marquee_row' => $this->tinyInteger(1)->notNull()->defaultValue(1)->comment('1=first row, 2=second row (reverse)'),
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
        $this->dropTable('{{%hiring_partners}}');
    }
}
