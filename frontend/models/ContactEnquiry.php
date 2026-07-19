<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "contact_enquiry".
 *
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property int $pin
 * @property string $city
 * @property string $state
 * @property string $address
 * @property string $message
 * @property string $citizen
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class ContactEnquiry extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contact_enquiry';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'phone', 'email', 'pin', 'city', 'state', 'address', 'message', 'citizen'], 'required'],
            [['pin', 'CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['name', 'phone', 'email', 'city', 'state', 'address', 'citizen'], 'string', 'max' => 255],
            [['message'], 'string', 'max' => 500],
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
            'phone' => 'Phone',
            'email' => 'Email',
            'pin' => 'Pin',
            'city' => 'City',
            'state' => 'State',
            'address' => 'Address',
            'message' => 'Message',
            'citizen' => 'Citizen',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
