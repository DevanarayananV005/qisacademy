<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "testimonials".
 *
 * @property int $id
 * @property string $name
 * @property string $sub_title
 * @property string $image
 * @property string $description
 * @property int $sort_order
 * @property int $status
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Testimonials extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'testimonials';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'page_name', 'sub_title', 'description', 'sort_order', 'status'], 'required'],
            [['description'], 'string'],
            [['sort_order', 'status', 'course', 'CB', 'UB'], 'integer'],
            [['DOC', 'DOU','image_alt'], 'safe'],
            [['image'], 'string', 'max' => 255],
             [['sub_title'], 'string', 'max' => 50],
            [['name'], 'string', 'max' => 20],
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
            'name' => 'Name',
            'sub_title' => 'Sub Title',
            'image' => 'Image',
            'description' => 'Description',
            'sort_order' => 'Sort Order',
            'status' => 'Status',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
