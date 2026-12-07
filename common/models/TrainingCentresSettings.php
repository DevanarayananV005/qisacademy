<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "training_centres_settings": the single row with the heading texts and the
 * Google logo of the home page "IT Training Centres Across Kerala" section.
 *
 * @property int $id
 * @property string $eyebrow
 * @property string $title
 * @property string $description
 * @property string|null $google_logo file extension of the uploaded logo
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class TrainingCentresSettings extends \yii\db\ActiveRecord
{
    const IMAGE_DIR = 'training-centres';

    /** @var \yii\web\UploadedFile|null file input of the form (not a database column) */
    public $logoFile;

    public static function tableName()
    {
        return 'training_centres_settings';
    }

    public function rules()
    {
        return [
            [['eyebrow', 'title', 'description'], 'required'],
            [['eyebrow'], 'string', 'max' => 100],
            [['title'], 'string', 'max' => 255],
            [['description'], 'string'],
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU', 'google_logo'], 'safe'],
            [['logoFile'], 'file',
                'extensions' => 'jpg, jpeg, png, webp, svg',
                'checkExtensionByMimeType' => false,
                'maxSize' => 2 * 1024 * 1024,
                'skipOnEmpty' => true,
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'eyebrow' => 'Small Heading (above title)',
            'title' => 'Section Title',
            'description' => 'Section Description',
            'google_logo' => 'Google Logo',
            'logoFile' => 'Google Logo',
            'CB' => 'Created By',
            'UB' => 'Updated By',
            'DOC' => 'Date Of Creation',
            'DOU' => 'Date Of Update',
        ];
    }

    /**
     * The settings row, created with defaults when it is missing.
     */
    public static function current()
    {
        $model = static::find()->orderBy('id')->one();
        if ($model === null) {
            $model = new static([
                'eyebrow' => 'Locations',
                'title' => 'IT Training Centres Across Kerala',
                'description' => '',
            ]);
        }
        return $model;
    }

    public static function imageDir()
    {
        return Yii::getAlias('@frontend/web/images/' . self::IMAGE_DIR);
    }

    public function logoFileName($extension = null)
    {
        $extension = $extension ?: $this->google_logo;
        if (empty($extension) || $this->isNewRecord) {
            return null;
        }
        return 'google_logo' . Yii::$app->EncryptDecrypt->encrypt('encrypt', $this->id) . '.' . $extension;
    }

    public function hasLogoFile()
    {
        $name = $this->logoFileName();
        return $name && is_file(self::imageDir() . '/' . $name);
    }

    /**
     * Logo URL for the admin panel: the uploaded file, or the default logo of the website.
     */
    public function logoUrl()
    {
        if ($this->hasLogoFile()) {
            return Yii::$app->homeUrl . '../images/' . self::IMAGE_DIR . '/' . $this->logoFileName();
        }
        return Yii::$app->homeUrl . '../assets/images/google_logo.webp';
    }

    /**
     * Logo URL on the frontend: the uploaded file, or the default logo.
     */
    public function frontendLogoUrl()
    {
        if ($this->hasLogoFile()) {
            return Yii::$app->homeUrl . 'images/' . self::IMAGE_DIR . '/' . $this->logoFileName();
        }
        return Yii::$app->homeUrl . 'assets/images/google_logo.webp';
    }
}
