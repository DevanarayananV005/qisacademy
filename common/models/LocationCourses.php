<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "location_courses".
 *
 * @property int $id
 * @property int $location_id
 * @property string $course_name
 * @property string|null $course_details
 * @property int|null $sort_order
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class LocationCourses extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'location_courses';
    }

    public function rules()
    {
        return [
            [['location_id', 'course_name'], 'required'],
            [['location_id', 'CB', 'UB', 'sort_order'], 'integer'],
            [['course_details'], 'string'],
            [['DOC', 'DOU'], 'safe'],
            [['course_name'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'location_id' => 'Location',
            'course_name' => 'Course Name',
            'course_details' => 'Course Details',
            'sort_order' => 'Sort Order',
            'CB' => 'Created By',
            'UB' => 'Updated By',
            'DOC' => 'Created On',
            'DOU' => 'Updated On',
        ];
    }

    public function getLocation()
    {
        return $this->hasOne(Locations::class, ['id' => 'location_id']);
    }
}
