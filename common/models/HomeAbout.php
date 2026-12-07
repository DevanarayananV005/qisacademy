<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "home_about" (the About block of the home page).
 * The table holds a single row.
 *
 * @property int $id
 * @property string $badge
 * @property string $title
 * @property string $title_highlight
 * @property string $description HTML (CKEditor)
 * @property string|null $bg_image file extension of the uploaded image
 * @property string|null $button_text
 * @property string|null $button_link
 * @property int $status 1 = active, 0 = inactive
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class HomeAbout extends \yii\db\ActiveRecord
{
    /** Folder (inside frontend/web/images) where the image is stored. */
    const IMAGE_DIR = 'home-about';

    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    /** @var UploadedFile|null the file chosen in the form (not a database column) */
    public $imageFile;

    public static function tableName()
    {
        return 'home_about';
    }

    public function rules()
    {
        return [
            [['badge', 'title', 'title_highlight', 'description', 'status'], 'required'],
            [['badge', 'title', 'title_highlight', 'button_text', 'button_link'], 'string', 'max' => 255],
            [['description'], 'string'],
            [['status'], 'in', 'range' => [self::STATUS_INACTIVE, self::STATUS_ACTIVE]],
            [['CB', 'UB'], 'integer'],
            [['DOC', 'DOU', 'bg_image'], 'safe'],
            [['imageFile'], 'file',
                'extensions' => 'jpg, jpeg, png, webp',
                'checkExtensionByMimeType' => false,
                'maxSize' => 5 * 1024 * 1024,
                'skipOnEmpty' => !$this->isNewRecord, // required when adding, optional when updating
                'uploadRequired' => 'Please upload the image.',
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'badge' => 'Badge Text',
            'title' => 'Title',
            'title_highlight' => 'Highlighted Title Text',
            'description' => 'About',
            'bg_image' => 'Image',
            'imageFile' => 'Image',
            'button_text' => 'Button Text',
            'button_link' => 'Button Link',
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
     * Absolute path of the folder that stores the image.
     */
    public static function imageDir()
    {
        return Yii::getAlias('@frontend/web/images/' . self::IMAGE_DIR);
    }

    /**
     * Image file name (without folder) for this record, or null when there is none.
     * @param string|null $extension use another extension than the stored one (e.g. to find an old file)
     */
    public function imageFileName($extension = null)
    {
        $extension = $extension ?: $this->bg_image;
        if (empty($extension) || $this->isNewRecord) {
            return null;
        }
        return 'bg_image' . Yii::$app->EncryptDecrypt->encrypt('encrypt', $this->id) . '.' . $extension;
    }

    /**
     * Image URL for the admin panel (relative to the admin home URL), or null when none.
     */
    public function imageUrl()
    {
        $name = $this->imageFileName();
        return $name ? Yii::$app->homeUrl . '../images/' . self::IMAGE_DIR . '/' . $name : null;
    }

    /**
     * Image URL on the frontend site, or null when none.
     */
    public function frontendImageUrl()
    {
        $name = $this->imageFileName();
        return $name ? Yii::$app->homeUrl . 'images/' . self::IMAGE_DIR . '/' . $name : null;
    }
}
