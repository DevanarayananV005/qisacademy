<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "blog".
 *
 * @property int $id
 * @property string $title
 * @property string $canonical_name
 * @property string $date
 * @property string $image
 * @property string $description
 * @property int $status
 * @property int $sort_order
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class VideoTestimonial extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'video_testimonial';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description','video_link'], 'required'],
            [['small_description', 'DOC', 'DOU','video_link'], 'safe'],
            [['status', 'sort_order', 'CB', 'UB'], 'integer'],
            [['title', 'image_alt_text'], 'string', 'max' => 100],
            [['description'], 'string', 'max' => 1000],
            [['small_description'], 'string', 'max' => 500],
            [['thumb_image'],'required', 'on' => 'create'],
            ['thumb_image', 'file', 'extensions' => "jpg,png,webp,svg", 'checkExtensionByMimeType' => false],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'small_description' => 'Sub Title',
            
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
