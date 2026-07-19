<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "companies".
 *
 * @property int $id
 * @property string $company_name
 * @property string $logo
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Companies extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'companies';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['company_name', 'sort_order'], 'required'],
            [['CB', 'UB','status','sort_order'], 'integer'],
            [['DOC', 'DOU','image_alt'], 'safe'],
            [['company_name', 'logo'], 'string', 'max' => 255],
            [['logo'],'required', 'on' => 'create'],
            ['logo', 'file', 'extensions' => "jpg,png,webp", 'checkExtensionByMimeType' => false],
            ['company_name', 'unique']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'company_name' => 'Company Name',
            'logo' => 'Logo',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
