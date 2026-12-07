<?php

use yii\db\Migration;

/**
 * Creates the `career_journey` table: the chapters of the "Your Career Journey With Us" slider on the home page.
 *
 * Each row is one chapter (title, description, short line under it, image). The chapter number shown on the
 * website ("CHAPTER 02 / 06") is not stored: it comes from the sort order and the number of active chapters.
 * `image` holds the file extension; the file is images/career-journey/image<encrypted id>.<ext>.
 * A chapter without an uploaded image is shown without a picture until one is uploaded in the admin panel.
 *
 * When the table is created, the six chapters that were hard-coded in the home page are inserted,
 * so the home page looks the same until the content is edited in the admin panel.
 */
class m261202_150000_create_career_journey_table extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        if ($this->db->schema->getTableSchema('{{%career_journey}}', true) !== null) {
            echo "    > table {{%career_journey}} already exists, nothing to create\n";
            return;
        }

        $this->createTable('{{%career_journey}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->text()->notNull(),
            'micro_text' => $this->string(255)->null()->comment('Short line under the description, e.g. "Explore your potential"'),
            'image' => $this->string(255)->null()->comment('Image file extension; file is images/career-journey/image<encrypted id>.<ext>'),
            'image_alt' => $this->string(255)->null(),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'status' => $this->tinyInteger(1)->notNull()->defaultValue(1)->comment('1=active, 0=inactive'),
            'CB' => $this->integer()->null(),
            'UB' => $this->integer()->null(),
            'DOC' => $this->dateTime()->null(),
            'DOU' => $this->dateTime()->null(),
        ], $tableOptions);

        $now = date('Y-m-d H:i:s');
        $chapters = [
            ['Discover Your Direction', 'Understand your interests, explore career options and choose the right program with guidance from our counsellors.', 'Explore your potential', 'QIS Academy student exploring learning options'],
            ['Learn the Skills', 'Gain strong technical foundations through structured, hands-on training with expert faculty.', 'Build your foundation', 'Expert helping students with practical technical training'],
            ['Practise and Build', 'Apply your learning through assignments, mini projects and real-world projects using industry tools.', 'Create something real', 'Students collaborating on a laptop project'],
            ['Prepare for Opportunities', 'Get career-ready with resume building, soft skills training, mock interviews, GDs and aptitude support.', 'Become interview-ready', 'Student attending an online career preparation session'],
            ['Get Industry Exposure', 'Participate in workshops, expert sessions and hackathons to gain practical insights and network with industry professionals.', 'Connect with the industry', 'Industry expert presenting to students in a classroom'],
            ['Launch Your Career', 'Receive placement assistance and connect with our recruitment partners to start your professional journey with confidence.', 'Step into your future', 'QIS Academy graduate ready to begin her career'],
        ];
        $rows = [];
        foreach ($chapters as $i => $chapter) {
            $rows[] = [$chapter[0], $chapter[1], $chapter[2], null, $chapter[3], $i + 1, 1, $now];
        }
        $this->batchInsert('{{%career_journey}}', ['title', 'description', 'micro_text', 'image', 'image_alt', 'sort_order', 'status', 'DOC'], $rows);
    }

    public function down()
    {
        $this->dropTable('{{%career_journey}}');
    }
}
