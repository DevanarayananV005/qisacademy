<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "book_appointment".
 *
 * @property int $id
 * @property string $booking_name
 * @property string $booking_email
 * @property int $booking_phone
 * @property string $booking_date
 * @property string $booking_time
 * @property int $CB
 * @property int $UB
 * @property string $DOC
 * @property string $DOU
 */
class BookAppointment extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'book_appointment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['booking_name', 'booking_email', 'booking_phone','booking_date','booking_time'], 'required'],
            [['booking_phone', 'CB', 'UB'], 'integer'],
            [['booking_date', 'DOC', 'DOU'], 'safe'],
            [['booking_name', 'booking_email', 'booking_time'], 'string', 'max' => 255],
            ['booking_email','email'],
            // [['image'], 'file', 'extensions' => 'png, jpg'],
            // [['image'],'required', 'on' => 'create'],
            
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'booking_name' => 'Name',
            'booking_email' => 'Email',
            'booking_phone' => 'Phone Number',
            'booking_date' => 'Date',
            'booking_time' => 'Time',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
