<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "expertise".
 *
 * @property int $id
 * @property string $title
 * @property string $icon
 * @property string $image
 * @property string $description
 * @property int $status
 * @property int $sort_order
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Expertise extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'expertise';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'description', 'specialisation', 'status', 'sort_order','canonical_name'], 'required'],
            [['description'], 'string'],
            [['status', 'sort_order', 'CB', 'UB'], 'integer'],
            [['DOC', 'DOU','icon_image_alt','image_alt'], 'safe'],
            [['title', 'icon', 'image'], 'string', 'max' => 255],
            [['image','icon'], 'file', 'extensions' => 'png, jpg,webp'],
            [['image', 'icon'],'required', 'on' => 'create'],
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
            'icon' => 'Icon',
            'image' => 'Image',
            'description' => 'Description',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
