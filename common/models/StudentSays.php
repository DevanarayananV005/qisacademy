<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "student_says".
 *
 * @property int $id
 * @property string $course
 * @property string $name
 * @property string $sub_title
 * @property string $image
 * @property string $description
 * @property int $status
 * @property int $sort_order
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class StudentSays extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_says';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['course', 'name', 'sub_title', 'description', 'status', 'sort_order'], 'required'],
            [['status', 'sort_order', 'CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['course', 'image'], 'string', 'max' => 255],
            [['sub_title'], 'string', 'max' => 50],
            [['name'], 'string', 'max' => 20],
            [['description'], 'string', 'max' => 255],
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
            'course' => 'Course',
            'name' => 'Name',
            'sub_title' => 'Sub Title',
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
