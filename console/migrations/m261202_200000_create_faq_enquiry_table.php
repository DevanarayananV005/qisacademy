<?php

use yii\db\Migration;

/**
 * Creates the `faq_enquiry` table: the questions visitors send through the form of the home page FAQ section.
 *
 * status: 0 = New, 1 = Read, 2 = Resolved (changed by an admin in Contact > FAQ Enquiries).
 * The table is created only when it does not exist yet.
 */
class m261202_200000_create_faq_enquiry_table extends Migration
{
    public function up()
    {
        if ($this->db->schema->getTableSchema('{{%faq_enquiry}}', true) !== null) {
            echo "    > table {{%faq_enquiry}} already exists, nothing to create\n";
            return;
        }

        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%faq_enquiry}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(100)->notNull(),
            'email' => $this->string(150)->notNull(),
            'phone' => $this->string(20)->notNull(),
            'question' => $this->text()->notNull(),
            'status' => $this->tinyInteger(1)->notNull()->defaultValue(0)->comment('0=New, 1=Read, 2=Resolved'),
            'ip_address' => $this->string(45)->null(),
            'UB' => $this->integer()->null()->comment('admin who last changed the status'),
            'DOC' => $this->dateTime()->null(),
            'DOU' => $this->dateTime()->null(),
        ], $tableOptions);
        $this->createIndex('idx_faq_enquiry_status', '{{%faq_enquiry}}', 'status');
        $this->createIndex('idx_faq_enquiry_ip_doc', '{{%faq_enquiry}}', ['ip_address', 'DOC']);
    }

    public function down()
    {
        $this->dropTable('{{%faq_enquiry}}');
    }
}
