<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "training_tools_category".
 *
 * @property int $id
 * @property string $name
 * @property string $icon Font Awesome class, e.g. "fa fa-brain"
 * @property int $sort_order
 * @property int $status 1 = active, 0 = inactive
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 *
 * @property TrainingTools[] $tools
 */
class TrainingToolsCategory extends \yii\db\ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    public static function tableName()
    {
        return 'training_tools_category';
    }

    public function rules()
    {
        return [
            [['name', 'icon', 'status'], 'required'],
            [['name', 'icon'], 'string', 'max' => 255],
            [['sort_order', 'CB', 'UB'], 'integer'],
            [['sort_order'], 'default', 'value' => 0],
            [['status'], 'in', 'range' => [self::STATUS_INACTIVE, self::STATUS_ACTIVE]],
            [['DOC', 'DOU'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Category Name',
            'icon' => 'Icon',
            'sort_order' => 'Sort Order',
            'status' => 'Status',
            'CB' => 'Created By',
            'UB' => 'Updated By',
            'DOC' => 'Date Of Creation',
            'DOU' => 'Date Of Update',
        ];
    }

    public static function statusLabels()
    {
        return [self::STATUS_ACTIVE => 'Active', self::STATUS_INACTIVE => 'Inactive'];
    }

    public function getStatusLabel()
    {
        $labels = self::statusLabels();
        return isset($labels[$this->status]) ? $labels[$this->status] : (string)$this->status;
    }

    /**
     * @return \yii\db\ActiveQuery tools of this category, in display order
     */
    public function getTools()
    {
        return $this->hasMany(TrainingTools::className(), ['category_id' => 'id'])->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC]);
    }
}
