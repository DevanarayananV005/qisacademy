<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "expertise_specialisations".
 *
 * @property int $id
 * @property string $expertise
 * @property string $specialisation
 * @property int $status
 * @property int $sort_order
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class ExpertiseSpecialisations extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'expertise_specialisations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['expertise', 'specialisation', 'status', 'sort_order'], 'required'],
            [['status', 'sort_order', 'CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
            [['expertise', 'specialisation'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'expertise' => 'Expertise',
            'specialisation' => 'Specialisation',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
