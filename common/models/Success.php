<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "success".
 *
 * @property int $id
 * @property string $name
 * @property string $image
 * @property string $post
 * @property string $company_logo
 * @property int $status
 * @property int $sort_order
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Success extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'success';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name',  'post', 'company_logo', 'status', 'sort_order'], 'required'],
            [['status', 'sort_order', 'CB', 'UB'], 'integer'],
            [['DOC', 'DOU','image_alt'], 'safe'],
            [['name', 'image', 'post', 'company_logo'], 'string', 'max' => 255],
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
            'name' => 'Name',
            'image' => 'Image',
            'post' => 'Post',
            'company_logo' => 'Company Logo',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
