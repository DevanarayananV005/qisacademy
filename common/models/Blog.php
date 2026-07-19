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
class Blog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'blog';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'canonical_name', 'date', 'description', 'status'], 'required'],
            [['date', 'DOC', 'DOU','meta_title','meta_keyword','meta_description','other_meta_tags','image_alt'], 'safe'],
            [['description'], 'string'],
            [['status', 'sort_order', 'CB', 'UB'], 'integer'],
            [['title', 'canonical_name', 'image'], 'string', 'max' => 255],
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
            'canonical_name' => 'Canonical Name',
            'date' => 'Date',
            'image' => 'Image',
            'description' => 'Description',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'meta_title'=>'Meta Title',
            'meta_keyword'=>'Meta Keyword',
            'meta_description'=>'Meta Description',
            'other_meta_tags'=>'Other Meta Tags',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
