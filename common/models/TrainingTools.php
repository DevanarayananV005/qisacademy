<?php

namespace common\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "training_tools".
 *
 * @property int $id
 * @property int $category_id
 * @property string $name
 * @property string|null $image file extension of the uploaded image
 * @property int $sort_order
 * @property int $status 1 = active, 0 = inactive
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 *
 * @property TrainingToolsCategory $category
 */
class TrainingTools extends \yii\db\ActiveRecord
{
    /** Folder (inside frontend/web/images) where the tool images are stored. */
    const IMAGE_DIR = 'training-tools';

    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    /** @var UploadedFile|null the file chosen in the form (not a database column) */
    public $imageFile;

    public static function tableName()
    {
        return 'training_tools';
    }

    public function rules()
    {
        return [
            [['category_id', 'name', 'status'], 'required'],
            [['category_id', 'sort_order', 'CB', 'UB'], 'integer'],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => TrainingToolsCategory::className(), 'targetAttribute' => ['category_id' => 'id']],
            [['name'], 'string', 'max' => 255],
            [['sort_order'], 'default', 'value' => 0],
            [['status'], 'in', 'range' => [self::STATUS_INACTIVE, self::STATUS_ACTIVE]],
            [['DOC', 'DOU', 'image'], 'safe'],
            [['imageFile'], 'file',
                'extensions' => 'jpg, jpeg, png, webp, svg',
                'checkExtensionByMimeType' => false,
                'maxSize' => 2 * 1024 * 1024,
                'skipOnEmpty' => true, // the image is optional
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'category_id' => 'Category',
            'name' => 'Tool Name',
            'image' => 'Image',
            'imageFile' => 'Image',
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

    public function getCategory()
    {
        return $this->hasOne(TrainingToolsCategory::className(), ['id' => 'category_id']);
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
