<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "success_stories".
 *
 * @property int $id
 * @property string $title
 * @property string $thump_image
 * @property string $video
 * @property string $description
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class SuccessStories extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'success_stories';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'description'], 'required'],
            [['description'], 'string'],
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU','image_alt'], 'safe'],
            [['title', 'thump_image', 'video'], 'string', 'max' => 255],
            [['thump_image'], 'file', 'extensions' => 'png, jpg,webp'],
            [['video'], 'file', 'extensions' => 'mp4'],
            [['thump_image', 'video'],'required', 'on' => 'create'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'thump_image' => 'Thump Image',
            'video' => 'Video',
            'description' => 'Description',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
