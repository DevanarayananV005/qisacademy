<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "slider".
 *
 * @property int $id
 * @property string $title
 * @property string $sub_title
 * @property string|null $video
 * @property int|null $sort_order
 * @property int|null $status
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Slider extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'slider';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title','sub_title'], 'required'],
            [['sort_order', 'status', 'CB', 'UB'], 'integer'],
            [['DOC', 'DOU','image','get_quote_link','button_title'], 'safe'],
            [['image_alt'], 'string', 'max' => 255],
            [['title'], 'string', 'max' => 40],
            [['sub_title'], 'string', 'max' => 90],
            [['image'],'required', 'on' => 'create'],
            ['image', 'file', 'extensions' => "jpg,png,webp", 'checkExtensionByMimeType' => false],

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
            
            'sub_title' => 'Sub Title',
             'get_quote_link' => 'Button Link',
            'sort_order' => 'Sort Order',
            'status' => 'Status',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
            'image_alt'=>'Image Alt'
        ];
    }
}
