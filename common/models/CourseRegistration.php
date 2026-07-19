<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "course_registration".
 *
 * @property int $id
 * @property int $course_id
 * @property string $name
 * @property string $email
 * @property string $phone
 */
class CourseRegistration extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'course_registration';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['course_id', 'name', 'email', 'phone'], 'required'],
            [['course_id'], 'integer'],
            [['name', 'email', 'phone'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'course_id' => 'Course ID',
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
        ];
    }
}
