<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "projects_and_internship".
 *
 * @property int $id
 * @property string $title
 * @property string $image
 * @property string $description
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class ProjectsAndInternship extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'projects_and_internship';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'description'], 'required'],
            [['description','image_alt'], 'string'],
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['image'], 'string', 'max' => 255],
            [['title'], 'string', 'max' => 100],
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
            'image' => 'Image',
            'description' => 'Description',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
            'image_alt'=>'Image Alt',
        ];
    }
}
