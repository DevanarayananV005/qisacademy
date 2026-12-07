<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "hero_section".
 *
 * The table holds a single row: the hero block of the home page.
 *
 * @property int $id
 * @property string $hero_pill
 * @property string $hero_header HTML (CKEditor)
 * @property string $hero_description
 * @property string|null $hero_image file extension of the uploaded image
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class HeroSection extends \yii\db\ActiveRecord
{
    /** Folder (inside frontend/web/images) where the hero image is stored. */
    const IMAGE_DIR = 'hero-section';

    /** @var UploadedFile|null the file chosen in the form (not a database column) */
    public $imageFile;

    public static function tableName()
    {
        return 'hero_section';
    }

    public function rules()
    {
        return [
            [['hero_pill', 'hero_header', 'hero_description'], 'required'],
            [['hero_pill'], 'string', 'max' => 255],
            [['hero_header', 'hero_description'], 'string'],
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU', 'hero_image'], 'safe'],
            [['imageFile'], 'file',
                'extensions' => 'jpg, jpeg, png, webp',
                'checkExtensionByMimeType' => false,
                'maxSize' => 5 * 1024 * 1024,
                'skipOnEmpty' => !$this->isNewRecord, // required when adding, optional when updating
                'uploadRequired' => 'Please upload the hero section image.',
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'hero_pill' => 'Hero Pill Content',
            'hero_header' => 'Hero Header',
            'hero_description' => 'Hero Description',
            'hero_image' => 'Hero Section Image',
            'imageFile' => 'Hero Section Image',
            'CB' => 'Created By',
            'UB' => 'Updated By',
            'DOC' => 'Date Of Creation',
            'DOU' => 'Date Of Update',
        ];
    }

    /**
     * Absolute path of the folder that stores the hero image.
     */
    public static function imageDir()
    {
        return Yii::getAlias('@frontend/web/images/' . self::IMAGE_DIR);
    }

    /**
     * File name (without folder) of the hero image for the current record, or null when none.
     */
    public function imageFileName($extension = null)
    {
        $extension = $extension ?: $this->hero_image;
        if (empty($extension) || $this->isNewRecord) {
            return null;
        }
        return 'hero_image' . Yii::$app->EncryptDecrypt->encrypt('encrypt', $this->id) . '.' . $extension;
    }

    /**
     * Public URL of the hero image on the frontend site, or null when none.
     */
    public function frontendImageUrl()
    {
        $name = $this->imageFileName();
        return $name ? Yii::$app->homeUrl . 'images/' . self::IMAGE_DIR . '/' . $name : null;
    }
    /**
     * Public URL of the hero image (relative to the admin site's home URL), or null when none.
     */
    public function imageUrl()
    {
        $name = $this->imageFileName();
        return $name ? Yii::$app->homeUrl . '../images/' . self::IMAGE_DIR . '/' . $name : null;
    }
}
