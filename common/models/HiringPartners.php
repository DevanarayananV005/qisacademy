<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "hiring_partners".
 *
 * @property int $id
 * @property string $name
 * @property string $logo file extension of the uploaded logo
 * @property string|null $logo_alt
 * @property int $marquee_row 1 = first row, 2 = second row (scrolls in reverse)
 * @property int $sort_order
 * @property int $status 1 = active, 0 = inactive
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class HiringPartners extends \yii\db\ActiveRecord
{
    /** Folder (inside frontend/web/images) where the logos are stored. */
    const IMAGE_DIR = 'hiring-partners';

    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    const ROW_FIRST = 1;
    const ROW_SECOND = 2;

    /** @var UploadedFile|null the file chosen in the form (not a database column) */
    public $logoFile;

    public static function tableName()
    {
        return 'hiring_partners';
    }

    public function rules()
    {
        return [
            [['name', 'marquee_row', 'status'], 'required'],
            [['name', 'logo_alt'], 'string', 'max' => 255],
            [['marquee_row'], 'in', 'range' => [self::ROW_FIRST, self::ROW_SECOND]],
            [['status'], 'in', 'range' => [self::STATUS_INACTIVE, self::STATUS_ACTIVE]],
            [['sort_order', 'CB', 'UB'], 'integer'],
            [['sort_order'], 'default', 'value' => 0],
            [['DOC', 'DOU', 'logo'], 'safe'],
            [['logoFile'], 'file',
                'extensions' => 'jpg, jpeg, png, webp',
                'checkExtensionByMimeType' => false,
                'maxSize' => 2 * 1024 * 1024,
                'skipOnEmpty' => !$this->isNewRecord, // required when adding, optional when updating
                'uploadRequired' => 'Please upload the logo.',
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'logo' => 'Logo',
            'logoFile' => 'Logo',
            'logo_alt' => 'Logo Alt',
            'marquee_row' => 'Marquee Row',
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

    public static function rowLabels()
    {
        return [
            self::ROW_FIRST => 'Row 1 (first row)',
            self::ROW_SECOND => 'Row 2 (second row, reverse)',
        ];
    }

    public function getStatusLabel()
    {
        $labels = self::statusLabels();
        return isset($labels[$this->status]) ? $labels[$this->status] : (string)$this->status;
    }

    public function getRowLabel()
    {
        $labels = self::rowLabels();
        return isset($labels[$this->marquee_row]) ? $labels[$this->marquee_row] : (string)$this->marquee_row;
    }

    /**
     * Absolute path of the folder that stores the logos.
     */
    public static function imageDir()
    {
        return Yii::getAlias('@frontend/web/images/' . self::IMAGE_DIR);
    }

    /**
     * Logo file name (without folder) for this record, or null when there is none.
     * @param string|null $extension use another extension than the stored one (e.g. to find an old file)
     */
    public function logoFileName($extension = null)
    {
        $extension = $extension ?: $this->logo;
        if (empty($extension) || $this->isNewRecord) {
            return null;
        }
        return 'logo' . Yii::$app->EncryptDecrypt->encrypt('encrypt', $this->id) . '.' . $extension;
    }

    /**
     * Logo URL for the admin panel (relative to the admin home URL), or null when none.
     */
    public function logoUrl()
    {
        $name = $this->logoFileName();
        return $name ? Yii::$app->homeUrl . '../images/' . self::IMAGE_DIR . '/' . $name : null;
    }

    /**
     * Logo URL on the frontend site, or null when none.
     */
    public function frontendLogoUrl()
    {
        $name = $this->logoFileName();
        return $name ? Yii::$app->homeUrl . 'images/' . self::IMAGE_DIR . '/' . $name : null;
    }
}
