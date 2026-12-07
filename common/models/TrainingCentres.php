<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "training_centres": one centre of the home page "IT Training Centres Across Kerala" map.
 *
 * @property int $id
 * @property string $centre_key kannur, calicut, kochi or trivandrum (the pin/district of the map)
 * @property string $name
 * @property string $coords latitude,longitude
 * @property int $zoom
 * @property string|null $rating
 * @property string $address
 * @property string|null $address_link
 * @property string|null $phone
 * @property string|null $photo1 file extension
 * @property string|null $photo2 file extension
 * @property string|null $photo3 file extension
 * @property int $sort_order
 * @property int $status 1 = active, 0 = inactive
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class TrainingCentres extends \yii\db\ActiveRecord
{
    /** Folder (inside frontend/web/images) where the photos are stored. */
    const IMAGE_DIR = 'training-centres';

    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    /** @var \yii\web\UploadedFile|null file inputs of the form (not database columns) */
    public $photoFile1;
    public $photoFile2;
    public $photoFile3;

    public static function tableName()
    {
        return 'training_centres';
    }

    /**
     * The centres the Kerala map has a pin for.
     */
    public static function centreKeyLabels()
    {
        return [
            'kochi' => 'Kochi (Ernakulam)',
            'trivandrum' => 'Trivandrum (Thiruvananthapuram)',
            'calicut' => 'Calicut (Kozhikode)',
            'kannur' => 'Kannur',
        ];
    }

    public function rules()
    {
        $photoRule = [
            'extensions' => 'jpg, jpeg, png, webp',
            'checkExtensionByMimeType' => false,
            'maxSize' => 5 * 1024 * 1024,
            'skipOnEmpty' => true,
        ];
        return [
            [['centre_key', 'name', 'coords', 'address', 'status'], 'required'],
            [['centre_key'], 'in', 'range' => array_keys(self::centreKeyLabels())],
            [['centre_key'], 'unique', 'message' => 'There is already a centre for this map location.'],
            [['name'], 'string', 'max' => 100],
            [['coords'], 'match', 'pattern' => '/^\s*-?\d{1,3}(\.\d+)?\s*,\s*-?\d{1,3}(\.\d+)?\s*$/', 'message' => 'Enter coordinates as "latitude,longitude", e.g. 9.9677,76.3007.'],
            [['address', 'address_link'], 'string', 'max' => 500],
            [['address_link'], 'url', 'defaultScheme' => 'https'],
            [['phone'], 'string', 'max' => 50],
            [['zoom'], 'integer', 'min' => 1, 'max' => 21],
            [['zoom'], 'default', 'value' => 14],
            [['rating'], 'number', 'min' => 0, 'max' => 5],
            [['rating'], 'default', 'value' => null],
            [['sort_order', 'CB', 'UB'], 'integer'],
            [['sort_order'], 'default', 'value' => 0],
            [['status'], 'in', 'range' => [self::STATUS_INACTIVE, self::STATUS_ACTIVE]],
            [['DOC', 'DOU', 'photo1', 'photo2', 'photo3'], 'safe'],
            [['photoFile1'], 'file'] + $photoRule,
            [['photoFile2'], 'file'] + $photoRule,
            [['photoFile3'], 'file'] + $photoRule,
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'centre_key' => 'Map Location',
            'name' => 'Centre Name',
            'coords' => 'Map Coordinates',
            'zoom' => 'Map Zoom',
            'rating' => 'Google Rating',
            'address' => 'Address',
            'address_link' => 'Address Link',
            'phone' => 'Phone',
            'photo1' => 'Photo 1',
            'photo2' => 'Photo 2',
            'photo3' => 'Photo 3',
            'photoFile1' => 'Photo 1',
            'photoFile2' => 'Photo 2',
            'photoFile3' => 'Photo 3',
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

    public function getCentreKeyLabel()
    {
        $labels = self::centreKeyLabels();
        return isset($labels[$this->centre_key]) ? $labels[$this->centre_key] : (string)$this->centre_key;
    }

    /**
     * Absolute path of the folder that stores the photos.
     */
    public static function imageDir()
    {
        return Yii::getAlias('@frontend/web/images/' . self::IMAGE_DIR);
    }

    /**
     * Photo file name (without folder) for photo number $n (1-3), or null when there is none.
     * @param string|null $extension use another extension than the stored one (e.g. to find an old file)
     */
    public function photoFileName($n, $extension = null)
    {
        $extension = $extension ?: $this->{'photo' . $n};
        if (empty($extension) || $this->isNewRecord) {
            return null;
        }
        return 'photo' . $n . Yii::$app->EncryptDecrypt->encrypt('encrypt', $this->id) . '.' . $extension;
    }

    /**
     * True when the photo file really exists on disk.
     */
    public function hasPhotoFile($n)
    {
        $name = $this->photoFileName($n);
        return $name && is_file(self::imageDir() . '/' . $name);
    }

    /**
     * Photo URL for the admin panel (relative to the admin home URL), or null when none.
     */
    public function photoUrl($n)
    {
        $name = $this->photoFileName($n);
        return $name ? Yii::$app->homeUrl . '../images/' . self::IMAGE_DIR . '/' . $name : null;
    }

    /**
     * Photo URL on the frontend site, only for photos whose file exists.
     */
    public function frontendPhotoUrl($n)
    {
        return $this->hasPhotoFile($n) ? Yii::$app->homeUrl . 'images/' . self::IMAGE_DIR . '/' . $this->photoFileName($n) : null;
    }
}
