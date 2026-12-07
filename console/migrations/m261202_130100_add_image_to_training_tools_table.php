<?php

use yii\db\Migration;

/**
 * Adds the `image` column to `training_tools` (the logo/image of each tool).
 * It stores the file extension; the file is images/training-tools/image<encrypted id>.<ext>.
 * Nothing is done when the column already exists.
 */
class m261202_130100_add_image_to_training_tools_table extends Migration
{
    public function up()
    {
        $table = $this->db->schema->getTableSchema('{{%training_tools}}', true);
        if ($table !== null && !isset($table->columns['image'])) {
            $this->addColumn('{{%training_tools}}', 'image', $this->string(255)->null()->after('name')
                ->comment('Image file extension; file is images/training-tools/image<encrypted id>.<ext>'));
        } else {
            echo "    > column training_tools.image already exists (or table missing), nothing to add\n";
        }
    }

    public function down()
    {
        $table = $this->db->schema->getTableSchema('{{%training_tools}}', true);
        if ($table !== null && isset($table->columns['image'])) {
            $this->dropColumn('{{%training_tools}}', 'image');
        }
    }
}
