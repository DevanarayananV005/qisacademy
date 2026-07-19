<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "what_you_learn_points".
 *
 * @property int $id
 * @property string $what_you_learn
 * @property string $sub_points
 * @property int $status
 * @property int $sort_order
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class WhatYouLearnPoints extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'what_you_learn_points';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['what_you_learn', 'sub_points', 'status', 'sort_order'], 'required'],
            [['status', 'sort_order', 'CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['what_you_learn', 'sub_points'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'what_you_learn' => 'What You Learn',
            'sub_points' => 'Sub Points',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
