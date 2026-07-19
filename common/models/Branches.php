<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "branches".
 *
 * @property int $id
 * @property string $branch_name
 * @property string $address
 * @property string $phone1
 * @property string $phone2
 * @property string $email
 * @property int $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Branches extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'branches';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['branch_name', 'address', 'map_link', 'phone1', 'email'], 'required'],
            [['CB', 'UB','status','sort_order'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            ['email','email'],
            [['phone1','phone2'], 'number'],
            [['branch_name', 'address', 'email'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'branch_name' => 'Branch Name',
            'address' => 'Address',
            'phone1' => 'Phone1',
            'phone2' => 'Phone2',
            'email' => 'Email',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
