<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "banner_images".
 *
 * @property int $id
 * @property string|null $page_name
 * @property string|null $caption
 * @property string|null $image
 * @property string|null $sub_title
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class BannerImages extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'banner_images';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU','image_alt'], 'safe'],
            [['page_name', 'sub_title'], 'string', 'max' => 255],
            [['caption'], 'string'],
            [['image'], 'file', 'extensions' => 'png, jpg,webp'],
            [['image'],'required', 'on' => 'create'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'page_name' => 'Banner Title',
            'caption' => 'Caption',
            'image' => 'Image',
            'sub_title' => 'Page Name',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
