<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "locations".
 *
 * @property int $id
 * @property string|null $location
 * @property string|null $address
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $map_link
 * @property string|null $overview
 * @property string|null $why_choose
 * @property string|null $why_choose_image
 * @property string|null $curriculum_snapshot
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Locations extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'locations';
    }

    public function rules()
    {
        return [
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['location', 'overview', 'why_choose', 'curriculum_snapshot', 'address', 'email', 'map_link'], 'string', 'max' => 500],
            [['phone'], 'string', 'max' => 50],
            [['why_choose_image'], 'file', 'extensions' => 'jpg,png,webp'],
            [['location'], 'required', 'on' => 'create'],
            [['email'], 'email'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'location' => 'Location',
            'address' => 'Address',
            'phone' => 'Phone Number',
            'email' => 'Email Address',
            'map_link' => 'Map Link (Google Maps URL)',
            'overview' => 'Overview',
            'why_choose' => 'Why Choose',
            'why_choose_image' => 'Why Choose Image',
            'curriculum_snapshot' => 'Curriculum Snapshot',
            'CB' => 'Created By',
            'UB' => 'Updated By',
            'DOC' => 'Date of Creation',
            'DOU' => 'Date of Update',
        ];
    }
}
