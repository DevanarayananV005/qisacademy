<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "cources".
 *
 * @property int $id
 * @property string $image
 * @property string $icon
 * @property string $title
 * @property string $description
 * @property int $duration
 * @property string $icon2
 * @property string $icon3
 * @property string $title1
 * @property string $title2
 * @property string $title3
 * @property int $lang_and_tool_count
 * @property string $title1_description
 * @property string $title3_description
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Cources extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cources';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'canonical_name', 'job_you_can_apply', 'description', 'duration', 'title1', 'title2', 'title3', 'lang_and_tool_count', 'home_page_hover_points', 'title1_description', 'title3_description','detail_page_title'], 'required'],
            [['description', 'title1_description', 'title3_description', 'DOC','meta_title','meta_keyword','meta_description','other_meta_tags','description2'], 'string'],
            [['duration', 'lang_and_tool_count', 'CB', 'UB','status','sort_order'], 'integer'],
            [['banne_image_alt', 'main_image_alt', 'icon_image_alt', 'image_alt','image_alt2'], 'safe'],
            [['image', 'icon', 'title', 'icon2', 'icon3', 'title1', 'title2', 'title3'], 'string', 'max' => 255],
            [['image','icon','icon2','icon3','banner_image'], 'file', 'extensions' => 'png, jpg,webp'],
            [['brochure'], 'file', 'extensions' => 'pdf,png,jpg'],
            [['image','icon','banner_image', 'brochure'],'required', 'on' => 'create'],
            [['placement', 'average_salary', 'batch', 'courseDuration'], 'string', 'max' => 255],
            // home page card
            [['home_category'], 'in', 'range' => array_keys(self::homeCategoryLabels())],
            [['is_new', 'is_trending'], 'in', 'range' => [0, 1]],
            [['is_new', 'is_trending'], 'default', 'value' => 0],
            [['home_modules_text'], 'string', 'max' => 100],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'image' => 'Image(Course page)',
            'icon' => 'Icon(Home and Course page)',
            'title' => 'Title',
            'description' => 'Description(Home & Cousrse page)',
            'description2' => 'Course Page Description',
            'detail_page_title'=>'Course Page Title',
            'duration' => 'Duration(Home and Course page)',
            'icon2' => 'Icon2(Scope of the course icon)',
            'icon3' => 'Icon3(Job you can Apply Icon)',
            'title1' => 'Title1(Scope of cource)',
            'title1_description'=> 'Title1 Description(Scope of cource)',
            'title3_description'=> 'Title2 Description(Comprehensive Curriculum)',
            'title2' => 'Title2(Jobs you can apply)',
            'title3' => 'Title3(comprehensive curiculum)',
            'lang_and_tool_count' => 'Language And Tool Count',
         
            'meta_title'=>'Meta Title',
            'meta_keyword'=>'Meta Keyword',
            'meta_description'=>'Meta Description',
            'other_meta_tags'=>'Other Meta Tags',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
            
            'placement' => 'Placement %',
            'average_salary' => 'Average Salary',
            'batch' => 'Batch Start Date',
            'courseDuration' => 'Course Duration',
            'home_category' => 'Home Card Category',
            'is_new' => 'New Course Badge',
            'is_trending' => 'Trending Badge',
            'home_modules_text' => 'Home Card Modules Text',

        ];
    }

    /**
     * Categories of the home page course filter: value => label (also the small tag on the card).
     */
    public static function homeCategoryLabels()
    {
        return [
            'full-stack' => 'Full Stack',
            'ai-data' => 'AI & Data',
            'embedded' => 'Embedded',
        ];
    }

    /**
     * Splits "Advanced Diploma in Data Analytics" into ['Advanced Diploma in', 'Data Analytics'] for the home card
     * (small line + main title). Titles without "Diploma in" return ['', title].
     * @return string[] [prefix, main title]
     */
    public function getHomeTitleParts()
    {
        $title = trim(preg_replace('/^[^\p{L}\p{N}]+/u', '', (string)$this->title));
        if (preg_match('/^(.*?\bDiploma in)\s+(.+)$/iu', $title, $m)) {
            return [$m[1], $m[2]];
        }
        return ['', $title];
    }

    /**
     * Topics shown when the home card is opened: home_page_hover_points, one per line (or comma separated on one line); first 6.
     * @return string[]
     */
    public function getHomeTopics()
    {
        // One topic per line (a topic may then contain commas, e.g. "C,C++,Python"); a single line is split on commas.
        $points = trim((string)$this->home_page_hover_points);
        $topics = preg_split(preg_match('/[\r\n]/', $points) ? '/[\r\n]+/' : '/,+/', $points, -1, PREG_SPLIT_NO_EMPTY);
        $topics = array_values(array_filter(array_map('trim', $topics), function ($topic) {
            return $topic !== '';
        }));
        return array_slice($topics, 0, 6);
    }
}
