<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "tools".
 *
 * @property int $id
 * @property string $tools
 * @property string $tools_alt
 * @property int|null $status
 * @property int|null $sort_order
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Tools extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tools';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['status', 'sort_order', 'CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['tools', 'tools_alt'], 'string', 'max' => 255],
            [['tools'],'required', 'on' => 'create'],
            ['tools', 'file', 'extensions' => "jpg,png,webp", 'checkExtensionByMimeType' => false],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tools' => 'Tools',
            'tools_alt' => 'Tools Alt',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
