<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "faq_enquiry": a question sent through the home page FAQ form.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $question
 * @property int $status 0 = New, 1 = Read, 2 = Resolved
 * @property string|null $ip_address
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class FaqEnquiry extends \yii\db\ActiveRecord
{
    const STATUS_NEW = 0;
    const STATUS_READ = 1;
    const STATUS_RESOLVED = 2;

    public static function tableName()
    {
        return 'faq_enquiry';
    }

    public function rules()
    {
        return [
            [['name', 'email', 'phone', 'question'], 'trim'],
            [['name', 'email', 'phone', 'question'], 'required'],
            [['name'], 'string', 'min' => 2, 'max' => 100],
            [['email'], 'email'],
            [['email'], 'string', 'max' => 150],
            [['phone'], 'match', 'pattern' => '/^[0-9+\-\s()]{7,20}$/', 'message' => 'Enter a valid phone number.'],
            [['question'], 'string', 'min' => 5, 'max' => 2000],
            [['status'], 'in', 'range' => [self::STATUS_NEW, self::STATUS_READ, self::STATUS_RESOLVED]],
            [['status'], 'default', 'value' => self::STATUS_NEW],
            [['UB'], 'integer'],
            [['ip_address'], 'string', 'max' => 45],
            [['DOC', 'DOU'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'question' => 'Question',
            'status' => 'Status',
            'ip_address' => 'IP Address',
            'UB' => 'Updated By',
            'DOC' => 'Received On',
            'DOU' => 'Date Of Update',
        ];
    }

    public static function statusLabels()
    {
        return [
            self::STATUS_NEW => 'New',
            self::STATUS_READ => 'Read',
            self::STATUS_RESOLVED => 'Resolved',
        ];
    }

    public function getStatusLabel()
    {
        $labels = self::statusLabels();
        return isset($labels[$this->status]) ? $labels[$this->status] : (string)$this->status;
    }
}
