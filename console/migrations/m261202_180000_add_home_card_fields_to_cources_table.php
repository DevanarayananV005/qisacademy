<?php

use yii\db\Migration;

/**
 * Adds the fields the new home page course cards need to the existing `cources` table.
 *
 *  - home_category      : filter group of the card: full-stack | ai-data | embedded (also shown as the small tag)
 *  - is_new             : 1 = card shows the "New Course" badge and appears under the "Latest" filter
 *  - is_trending        : 1 = card shows the "Trending" badge and appears under the "Trending" filter
 *  - home_modules_text  : text next to the duration on the card, e.g. "5 Modules" or "3 Topics"
 *
 * Everything else on the card already exists in the table: title, duration (hours), image,
 * home_page_hover_points (the topics on hover), image alt text and canonical_name (the course link).
 *
 * The new columns are nullable / default 0, so the course pages are not affected.
 * The courses that were hard-coded on the home page are given their category, badge and modules text
 * (matched by canonical_name, only when the new columns are still empty), so the home page looks the same
 * until the values are edited in the admin panel.
 */
class m261202_180000_add_home_card_fields_to_cources_table extends Migration
{
    public function up()
    {
        $table = $this->db->schema->getTableSchema('{{%cources}}', true);
        if ($table === null) {
            echo "    > table {{%cources}} does not exist, nothing to do\n";
            return;
        }

        if (!isset($table->columns['home_category'])) {
            $this->addColumn('{{%cources}}', 'home_category', $this->string(50)->null()->comment('full-stack | ai-data | embedded'));
        }
        if (!isset($table->columns['is_new'])) {
            $this->addColumn('{{%cources}}', 'is_new', $this->tinyInteger(1)->notNull()->defaultValue(0)->comment('1 = New Course badge + Latest filter'));
        }
        if (!isset($table->columns['is_trending'])) {
            $this->addColumn('{{%cources}}', 'is_trending', $this->tinyInteger(1)->notNull()->defaultValue(0)->comment('1 = Trending badge + Trending filter'));
        }
        if (!isset($table->columns['home_modules_text'])) {
            $this->addColumn('{{%cources}}', 'home_modules_text', $this->string(100)->null()->comment('e.g. "5 Modules" or "3 Topics"'));
        }

        // canonical_name => [category, new, trending, modules text]
        $seed = [
            'advanced-diploma-in-ai-engineering-and-multi-modal-agentic-ai' => ['ai-data', 1, 0, '5 Modules'],
            'advanced-diploma-in-data-science-ml-ai' => ['full-stack', 0, 1, '5 Modules'],
            'advanced-diploma-in-embedded-automotive-systems' => ['embedded', 0, 0, '5 Modules'],
            'data-analytics-course-in-kerala' => ['ai-data', 0, 0, '5 Modules'],
            'python-full-stack-development' => ['full-stack', 0, 0, '3 Topics'],
            'java-full-stack-development' => ['full-stack', 0, 0, '5 Modules'],
            'php-full-stack-development' => ['full-stack', 0, 1, '5 Modules'],
            'net-core-full-stack-development' => ['full-stack', 0, 0, '5 Modules'],
        ];
        foreach ($seed as $canonical => $v) {
            $this->update('{{%cources}}', [
                'home_category' => $v[0],
                'is_new' => $v[1],
                'is_trending' => $v[2],
                'home_modules_text' => $v[3],
            ], ['and', ['canonical_name' => $canonical], ['home_category' => null]]);
        }
    }

    public function down()
    {
        $table = $this->db->schema->getTableSchema('{{%cources}}', true);
        if ($table === null) {
            return;
        }
        foreach (['home_modules_text', 'is_trending', 'is_new', 'home_category'] as $column) {
            if (isset($table->columns[$column])) {
                $this->dropColumn('{{%cources}}', $column);
            }
        }
    }
}
