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

        ];
    }
}
