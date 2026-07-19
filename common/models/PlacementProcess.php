<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "placement_process".
 *
 * @property int $id
 * @property string $steps
 * @property string $title
 * @property string $description
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class PlacementProcess extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'placement_process';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'description'], 'required'],
            [['description'], 'string'],
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['steps', 'title'], 'string', 'max' => 255],
            [['icon'], 'file', 'extensions' => 'png, jpg,webp'],
            [[ 'icon'],'required', 'on' => 'create'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'steps' => 'Steps',
            'title' => 'Title',
            'description' => 'Description',
            'icon' => 'Icon',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
