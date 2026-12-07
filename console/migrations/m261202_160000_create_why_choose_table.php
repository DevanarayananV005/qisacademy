<?php

use yii\db\Migration;

/**
 * Creates the `why_choose` table: the cards of the "Why Choose QIS Academy?" section on the home page.
 *
 * This is separate from the older `why_qis_academy` table (which has an image per row and belongs to the
 * course pages): the home page cards only have a title and a short line.
 *
 * When the table is created, the eight cards that were hard-coded in the home page are inserted,
 * so the home page looks the same until the content is edited in the admin panel.
 */
class m261202_160000_create_why_choose_table extends Migration
{
    public function up()
    {
        if ($this->db->schema->getTableSchema('{{%why_choose}}', true) !== null) {
            echo "    > table {{%why_choose}} already exists, nothing to create\n";
            return;
        }

        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%why_choose}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->string(500)->null()->comment('Short line under the title'),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'status' => $this->tinyInteger(1)->notNull()->defaultValue(1)->comment('1=active, 0=inactive'),
            'CB' => $this->integer()->null(),
            'UB' => $this->integer()->null(),
            'DOC' => $this->dateTime()->null(),
            'DOU' => $this->dateTime()->null(),
        ], $tableOptions);

        $now = date('Y-m-d H:i:s');
        $cards = [
            ['25+ Years of Technology Excellence', 'Backed by Quest Innovative Solutions Pvt. Ltd.'],
            ['Real Industry Exposure', 'Training inside an active software development company.'],
            ['Innovation-Driven Learning', 'Supported by an in-house R&D division.'],
            ['Academic Collaboration', 'In partnership with IIT Palakkad.'],
            ['GenAI Integrated Programs', 'Across all courses.'],
            ['Industry-Recognised Certifications', 'IBM & Microsoft certified programs.'],
            ['Dedicated Placement Support', 'With internship opportunities included.'],
            ['Personalised Mentorship', 'From experienced industry professionals.'],
        ];
        $rows = [];
        foreach ($cards as $i => $card) {
            $rows[] = [$card[0], $card[1], $i + 1, 1, $now];
        }
        $this->batchInsert('{{%why_choose}}', ['title', 'description', 'sort_order', 'status', 'DOC'], $rows);
    }

    public function down()
    {
        $this->dropTable('{{%why_choose}}');
    }
}
