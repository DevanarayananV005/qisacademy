<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "careers".
 *
 * @property int $id
 * @property string $job_title
 * @property string $job_description
 * @property string $experience
 * @property string $full_part
 * @property string $location
 * @property int $status
 * @property int $sort_order
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Careers extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'careers';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['job_title', 'job_description', 'experience', 'full_part', 'location', 'status', 'sort_order','canonical_name'], 'required'],
            [['status', 'sort_order', 'CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['job_title', 'job_description', 'experience', 'full_part', 'location'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'job_title' => 'Job Title',
            'job_description' => 'Job Description',
            'experience' => 'Experience',
            'full_part' => 'Full time/Part time',
            'location' => 'Location',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
