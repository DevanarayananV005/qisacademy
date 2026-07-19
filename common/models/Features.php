<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "features".
 *
 * @property int $id
 * @property string $titl
 * @property string $sub_title
 * @property string $icon
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Features extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'features';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['titl', 'sub_title'], 'required'],
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['titl', 'sub_title', 'icon','icon_alt'], 'string', 'max' => 255],
            [['icon'], 'file', 'extensions' => 'png, svg, jpg,webp'],
            [['icon'],'required', 'on' => 'create'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'titl' => 'Title',
            'sub_title' => 'Sub Title',
            'icon' => 'Icon',
             'icon_alt' => 'Icon Alt',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
