<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "slider_popup".
 *
 * @property int $id
 * @property string $image
 * @property string $image_alt
 * @property int|null $status
 * @property int|null $sort_order
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class SliderPopup extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'slider_popup';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['image_alt'], 'required'],
            [['status', 'sort_order', 'CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['image', 'image_alt'], 'string', 'max' => 255],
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
            'image' => 'Image',
            'image_alt' => 'Image Alt',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
