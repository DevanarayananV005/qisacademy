<?php

use yii\db\Migration;

/**
 * Sets the course data so the home page "AI Integrated Job-Oriented Courses in Kerala" section and the courses page
 * show the same 8 courses, in the same order, with the same details.
 *
 * What it does
 *  1. Updates the 8 courses (matched by canonical_name, so their ids, uploaded images, brochures, detail-page content,
 *     registrations and SEO texts stay linked): title, duration (300 Hrs), sort order, status, home filter category,
 *     New / Trending badges, "5 Modules / 3 Topics" text and the six topics shown when the card is opened.
 *  2. Removes every other course (the old, inactive duplicates) together with the rows that belong only to them
 *     (jobs, tools_covered, what_you_learn, testimonials and student_says of those courses). Course registrations
 *     (leads) are never deleted. Before anything is deleted the rows are saved to a JSON file in console/runtime/.
 *
 * Topics are stored one per line in cources.home_page_hover_points (so a topic may contain a comma, e.g. "C,C++,Python").
 *
 * The delete cannot be reverted by down(): restore from the JSON backup if needed.
 */
class m261202_210000_update_courses_data_for_home_and_courses_page extends Migration
{
    /** Course tables whose `course` column holds the course id. */
    private $dependentTables = ['jobs', 'tools_covered', 'what_you_learn', 'testimonials', 'student_says'];

    private function courses()
    {
        // canonical_name => [sort_order, title, category, is_new, is_trending, modules text, topics]
        return [
            'advanced-diploma-in-ai-engineering-and-multi-modal-agentic-ai' => [1, 'Advanced Diploma in AI Engineering & Multi-Modal Agentic AI', 'ai-data', 1, 0, '5 Modules',
                ['Perception', 'Reasoning', 'Decision', 'Execution', 'Orchestration & Multimodel', 'Deployment']],
            'advanced-diploma-in-data-science-ml-ai' => [2, 'Advanced Diploma in Full-Stack, AI & Data Science', 'full-stack', 0, 1, '5 Modules',
                ['Artificial Intelligence', 'NLP & CV', 'RAG', 'Data Engineering', 'MLops', 'LLMops']],
            'advanced-diploma-in-embedded-automotive-systems' => [3, 'AI-Powered Advanced Diploma in Embedded & Automotive Systems', 'embedded', 0, 0, '5 Modules',
                ['Edge AI', 'AUTOSAR', 'C,C++,Python', 'ARM Cortex M4', 'Embedded Linux', 'IOT']],
            'data-analytics-course-in-kerala' => [4, 'Advanced Diploma in Data Analytics with GenAI', 'ai-data', 0, 0, '5 Modules',
                ['Excel Analytics', 'My SQL', 'ETL Engineering', 'Tablue & PowerBI', 'Cloud Analytics', 'Business Intelligence']],
            'python-full-stack-development' => [5, 'Python Full Stack with GenAI', 'full-stack', 0, 0, '3 Topics',
                ['Decorators', 'React', 'Lovable.AI', 'Django', 'Fast API', 'RAG']],
            'java-full-stack-development' => [6, 'Java Full Stack with GenAI', 'full-stack', 0, 0, '5 Modules',
                ['Collections', 'React', 'JavaFX', 'Spring Boot', 'Thymeleaf', 'Spring AI']],
            'php-full-stack-development' => [7, 'PHP Full Stack with GenAI', 'full-stack', 0, 1, '5 Modules',
                ['Core PHP', 'React', 'MVC', 'Laravel', 'JWT', 'Docker']],
            'net-core-full-stack-development' => [8, 'Dotnet Full Stack with GenAI', 'full-stack', 0, 0, '5 Modules',
                ['C# .Net', 'Entity Framework Core', 'Asp.NET Core', 'MVC', 'ML.NET', 'Blazor']],
        ];
    }

    public function safeUp()
    {
        $now = date('Y-m-d H:i:s');
        $keep = [];

        foreach ($this->courses() as $canonical => $c) {
            $id = (new \yii\db\Query())->select('id')->from('{{%cources}}')->where(['canonical_name' => $canonical])->scalar($this->db);
            if (!$id) {
                echo "    > course \"$canonical\" not found, skipped\n";
                continue;
            }
            $keep[] = (int)$id;
            $this->update('{{%cources}}', [
                'title' => $c[1],
                'duration' => 300,
                'sort_order' => $c[0],
                'status' => 1,
                'home_category' => $c[2],
                'is_new' => $c[3],
                'is_trending' => $c[4],
                'home_modules_text' => $c[5],
                'home_page_hover_points' => implode("\n", $c[6]),
                'DOU' => $now,
            ], ['id' => $id]);
        }

        if (!$keep) {
            echo "    > none of the 8 courses exists, nothing removed\n";
            return;
        }

        // The AI Engineering course had an unreadable image alt (a URL slug).
        $this->update('{{%cources}}', ['main_image_alt' => 'AI Engineering and Multi Modal Agentic AI'],
            ['canonical_name' => 'advanced-diploma-in-ai-engineering-and-multi-modal-agentic-ai', 'main_image_alt' => 'advanced-diploma-in-ai-engineering-and-multi-modal-agentic-ai']);

        // Every other course goes, together with the rows that belong to it.
        $removeIds = (new \yii\db\Query())->select('id')->from('{{%cources}}')->where(['not in', 'id', $keep])->column($this->db);
        if (!$removeIds) {
            echo "    > no other courses to remove\n";
            return;
        }

        $backup = ['cources' => (new \yii\db\Query())->from('{{%cources}}')->where(['id' => $removeIds])->all($this->db)];
        foreach ($this->dependentTables as $table) {
            if ($this->db->schema->getTableSchema('{{%' . $table . '}}', true) !== null) {
                $backup[$table] = (new \yii\db\Query())->from('{{%' . $table . '}}')->where(['course' => $removeIds])->all($this->db);
            }
        }
        $dir = \Yii::getAlias('@console/runtime');
        \yii\helpers\FileHelper::createDirectory($dir, 0775, true);
        $file = $dir . '/backup_removed_courses_' . date('Ymd_His') . '.json';
        if (file_put_contents($file, json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) === false) {
            throw new \yii\base\Exception('Could not write the backup file ' . $file . '; nothing was removed.');
        }
        echo "    > backup of the removed rows: $file\n";

        foreach ($this->dependentTables as $table) {
            if (isset($backup[$table])) {
                $this->delete('{{%' . $table . '}}', ['course' => $removeIds]);
            }
        }
        $this->delete('{{%cources}}', ['id' => $removeIds]);
        echo '    > removed ' . count($removeIds) . ' course(s): ' . implode(', ', $removeIds) . "\n";
    }

    public function safeDown()
    {
        echo "m261202_210000_update_courses_data_for_home_and_courses_page cannot be reverted. Restore the removed courses from the JSON backup in console/runtime/ if needed.\n";
        return false;
    }
}
