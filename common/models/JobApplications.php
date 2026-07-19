<?php

namespace common\models;

use yii\base\Model;
use yii\web\UploadedFile;
use Yii;

/**
 * This is the model class for table "job_applications".
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $file
 */
class JobApplications extends \yii\db\ActiveRecord
{
    public $firstname;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'job_applications';
    }

    /**
     * {@inheritdoc}
     */

     public function rules()
    {
        return [
            [['job_id','name', 'email', 'phone', 'file'], 'required'],
            [['date', 'firstname'],'safe'],
            [['name', 'email', 'phone', 'file'], 'string', 'max' => 255],
            [['file'], 'file', 'extensions' => 'doc, pdf'],
            ['email','email'],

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
            'email' => 'Email',
            'phone' => 'Phone',
            'file' => 'File',
        ];
    }
}
