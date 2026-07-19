<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "location_faqs".
 *
 * @property int $id
 * @property int $location_id
 * @property string $question
 * @property string $answer
 * @property int|null $sort_order
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class LocationFaqs extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'location_faqs';
    }

    public function rules()
    {
        return [
            [['location_id', 'question', 'answer'], 'required'],
            [['location_id', 'CB', 'UB'], 'integer'],
            [['answer'], 'string'],
            [['DOC', 'DOU'], 'safe'],
            [['question'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'location_id' => 'Location',
            'question' => 'Question',
            'answer' => 'Answer',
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
