<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "tools_covered".
 *
 * @property int $id
 * @property string $course
 * @property string $tools
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class ToolsCovered extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tools_covered';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['course','tools'], 'required'],
            [['CB', 'UB','status','sort_order'], 'integer'],

            [['DOC', 'DOU', 'tools'], 'safe'],
            [['course'], 'string', 'max' => 255],
            [['course'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'course' => 'Course',
            'tools' => 'Tools',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
