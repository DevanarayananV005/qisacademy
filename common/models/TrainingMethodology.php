<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "training_methodology".
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class TrainingMethodology extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'training_methodology';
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
            [['title','image_alt','icon_alt'], 'string', 'max' => 255],
            [['description'], 'string', 'max' => 300],
            [['image','icon'], 'file', 'extensions' => 'png, jpg,webp'],
            [['image','icon'],'required', 'on' => 'create'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'description' => 'Description',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
            'image_alt'=>'Image Alt',
            'icon_alt'=>'Icon Alt'
        ];
    }
}
