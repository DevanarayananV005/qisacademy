<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "certificates": one certificate of the home page "Certificates You Earn" carousel.
 *
 * @property int $id
 * @property string $title
 * @property string $image file extension of the uploaded image
 * @property string|null $image_alt
 * @property int $sort_order
 * @property int $status 1 = active, 0 = inactive
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class Certificates extends \yii\db\ActiveRecord
{
    /** Folder (inside frontend/web/images) where the certificate images are stored. */
    const IMAGE_DIR = 'certificates';

    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    /** @var UploadedFile|null the file chosen in the form (not a database column) */
    public $imageFile;

    public static function tableName()
    {
        return 'certificates';
    }

    public function rules()
    {
        return [
            [['title', 'status'], 'required'],
            [['title', 'image_alt'], 'string', 'max' => 255],
            [['sort_order', 'CB', 'UB'], 'integer'],
            [['sort_order'], 'default', 'value' => 0],
            [['status'], 'in', 'range' => [self::STATUS_INACTIVE, self::STATUS_ACTIVE]],
            [['DOC', 'DOU', 'image'], 'safe'],
            [['imageFile'], 'file',
                'extensions' => 'jpg, jpeg, png, webp',
                'checkExtensionByMimeType' => false,
                'maxSize' => 5 * 1024 * 1024,
                'skipOnEmpty' => !$this->isNewRecord, // required when adding, optional when updating
                'uploadRequired' => 'Please upload the certificate image.',
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'image' => 'Image',
            'imageFile' => 'Certificate Image',
            'image_alt' => 'Image Alt',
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
     * Absolute path of the folder that stores the images.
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
        $extension = $extension ?: $this->image;
        if (empty($extension) || $this->isNewRecord) {
            return null;
        }
        return 'image' . Yii::$app->EncryptDecrypt->encrypt('encrypt', $this->id) . '.' . $extension;
    }

    /**
     * True when the image file really exists on disk.
     */
    public function hasImageFile()
    {
        $name = $this->imageFileName();
        return $name && is_file(self::imageDir() . '/' . $name);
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
