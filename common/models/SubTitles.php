<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "sub_titles".
 *
 * @property int $id
 * @property string $cources_subtitle
 * @property string $testimonial_sub_title
 * @property string $lilo_subtitle
 * @property string $lilo_image
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class SubTitles extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sub_titles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cources_subtitle', 'testimonial_sub_title', 'lilo_subtitle'], 'required'],
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['lilo_image','lilo_image_alt','faq_image_alt','our_course_title'], 'string', 'max' => 255],
            [['cources_subtitle', 'testimonial_sub_title', 'lilo_subtitle'], 'string', 'max' => 150],
            [['lilo_image'], 'file', 'extensions' => 'png, jpg,webp'],
            [['lilo_image'],'required', 'on' => 'create'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'cources_subtitle' => 'Cources Subtitle',
            'testimonial_sub_title' => 'Testimonial Sub Title',
            'lilo_subtitle' => 'Lilo Subtitle',
            'lilo_image_alt' => 'Lilo Image Alt',
            'faq_image_alt'=>'Faq Image Alt',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
