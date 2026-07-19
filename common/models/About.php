<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "about".
 *
 * @property int $id
 * @property string $sub_title1
 * @property string $description
 * @property string $main_title1
 * @property string $sub_title2
 * @property string $title1
 * @property string $title1_count
 * @property string $title2
 * @property string $title2_count
 * @property string $title3
 * @property string $title3_count
 * @property string $main_title2
 * @property string $sub_title3
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class About extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'about';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sub_title1', 'description', 'heading1','heading2', 'heading2_subtitle','phone_title', 'main_title1', 'sub_title2', 'title1', 'title1_count', 'title2', 'title2_count', 'title3', 'title3_count','title4', 'title4_count', 'main_title2', 'subtitle3' , 'subtitle4', 'subtitle5', 'subtitle6', 'subtitle7','title5','title6','title7','title8','title9','specialise_points','join_qis_points'], 'required'],
            [['description','specialise_points','join_qis_points'], 'string'],
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU','image_alt','image_alt2'], 'safe'],
            [['sub_title1', 'main_title1', 'sub_title2', 'title1', 'title2', 'title3', 'main_title2', 'sub_title3', 'title1_count', 'title2_count', 'title3_count'], 'string', 'max' => 255],
            [['image1','image2'], 'file', 'extensions' => 'png, jpg,webp'],
            [['image1','image2'],'required', 'on' => 'create'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sub_title1' => 'Sub Title1',
            'description' => 'Description',
            'main_title1' => 'Main Title1',
            'sub_title2' => 'Sub Title2',
            'title5' => 'Title1',
            'image1' => 'Banner Image',
            'image2' => 'image2(Feature section)',
            'title6' => 'Title2',
            'title7' => 'Title3',
            'title8' => 'Title4',
            'title9' => 'Title5',
            'subtitle3' => 'Subtitle',
            'subtitle4' => 'Subtitle',
            'subtitle5' => 'Subtitle',
            'subtitle6' => 'Subtitle',
            'subtitle7' => 'Subtitle',
            'title1' => 'Title5(Recruiters)',
            'title1_count' => 'Title5 Count',
            'title2' => 'Title6(Interviews)',
            'title2_count' => 'Title6 Count',
            'title3' => 'Title7(Alumni)',
            'title4' => 'Title8(Experiance)',
            'title3_count' => 'Title7 Count',
            'title4_count' => 'Title8 Count',
            'main_title2' => 'Main Title2',
            'sub_title3' => 'Sub Title3',
            'image_alt' => 'Banner Image Alt Text',
            'image_alt2' => 'Image Alt Text',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
