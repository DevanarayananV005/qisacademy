<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "titles_and_subtitles".
 *
 * @property int $id
 * @property int $brochure_download_title
 * @property int $what_learn_title
 * @property int $why_qis_title
 * @property int $why_qis_subtitle
 * @property int $studentsay_title
 * @property int $studentsay_sub_title
 * @property int|null $CB
 * @property int|null $UB
 * @property int|null $DOC
 * @property int|null $DOU
 */
class TitlesAndSubtitles extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'titles_and_subtitles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['brochure_download_title', 'what_learn_title', 'why_qis_title', 'why_qis_subtitle', 'studentsay_title', 'studentsay_sub_title'], 'required'],
            [['brochure_download_title', 'what_learn_title', 'why_qis_title', 'why_qis_subtitle', 'studentsay_title', 'studentsay_sub_title'], 'string', 'max' => 100],
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'brochure_download_title' => 'Brochure Download Title',
            'what_learn_title' => 'What Learn Title',
            'why_qis_title' => 'Why Qis Title',
            'why_qis_subtitle' => 'Why Qis Subtitle',
            'studentsay_title' => 'Studentsay Title',
            'studentsay_sub_title' => 'Studentsay Sub Title',
            'CB' => 'Cb',
            'UB' => 'Ub',
            'DOC' => 'Doc',
            'DOU' => 'Dou',
        ];
    }
}
