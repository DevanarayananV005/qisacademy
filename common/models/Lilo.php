<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "lilo".
 *
 * @property int $id
 * @property string $main_title
 * @property string $main_subtitle
 * @property string $main_image
 * @property string $main_image_alt
 * @property string $title1
 * @property string $subtitle1
 * @property string $icon1
 * @property string $icon1_alt
 * @property string $title2
 * @property string $subtitle2
 * @property string $icon2
 * @property string $icon2_alt
 * @property string $title3
 * @property string $subtitle3
 * @property string $icon3
 * @property string $icon3_alt
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Lilo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lilo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['main_title', 'main_subtitle', 'main_image_alt', 'title1', 'subtitle1', 'icon1_alt', 'title2', 'subtitle2',  'icon2_alt', 'title3', 'subtitle3',  'icon3_alt'], 'required'],
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['main_title', 'main_subtitle', 'main_image', 'main_image_alt', 'title1', 'subtitle1', 'icon1', 'icon1_alt', 'title2', 'subtitle2', 'icon2', 'icon2_alt', 'title3', 'subtitle3', 'icon3', 'icon3_alt'], 'string', 'max' => 255],
            [['main_image','icon1','icon2','icon3'],'required', 'on' => 'create'],
            ['main_image', 'file', 'extensions' => "jpg,png,webp", 'checkExtensionByMimeType' => false],
            ['icon1', 'file', 'extensions' => "jpg,png,webp", 'checkExtensionByMimeType' => false],
            ['icon2', 'file', 'extensions' => "jpg,png,webp", 'checkExtensionByMimeType' => false],
            ['icon3', 'file', 'extensions' => "jpg,png,webp", 'checkExtensionByMimeType' => false],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'main_title' => 'Main Title',
            'main_subtitle' => 'Main Subtitle',
            'main_image' => 'Main Image',
            'main_image_alt' => 'Main Image Alt',
            'title1' => 'Title1',
            'subtitle1' => 'Subtitle1',
            'icon1' => 'Icon1',
            'icon1_alt' => 'Icon1 Alt',
            'title2' => 'Title2',
            'subtitle2' => 'Subtitle2',
            'icon2' => 'Icon2',
            'icon2_alt' => 'Icon2 Alt',
            'title3' => 'Title3',
            'subtitle3' => 'Subtitle3',
            'icon3' => 'Icon3',
            'icon3_alt' => 'Icon3 Alt',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
