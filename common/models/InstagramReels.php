<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "instagram_reels" (testimonial reels shown on the home page).
 *
 * @property int $id
 * @property string|null $title label used in the admin panel
 * @property string $reel_url embed URL: https://www.instagram.com/reel/<code>/embed/
 * @property int $sort_order
 * @property int $status 1 = active, 0 = inactive
 * @property int|null $CB
 * @property int|null $UB
 * @property string|null $DOC
 * @property string|null $DOU
 */
class InstagramReels extends \yii\db\ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    public static function tableName()
    {
        return 'instagram_reels';
    }

    public function rules()
    {
        return [
            [['reel_url', 'status'], 'required'],
            [['title'], 'string', 'max' => 255],
            // Accept the normal reel/post link (https://www.instagram.com/reel/<code>/) and store it as the embed link.
            [['reel_url'], 'filter', 'filter' => [self::className(), 'normalizeUrl']],
            [['reel_url'], 'string', 'max' => 500],
            [['reel_url'], 'match', 'pattern' => '~^https://www\.instagram\.com/(reel|p|tv)/[A-Za-z0-9_-]+/embed/$~',
                'message' => 'Enter an Instagram reel link, e.g. https://www.instagram.com/reel/DZr_9IpjUaV/'],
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
            'title' => 'Title',
            'reel_url' => 'Reel URL',
            'sort_order' => 'Sort Order',
            'status' => 'Status',
            'CB' => 'Created By',
            'UB' => 'Updated By',
            'DOC' => 'Date Of Creation',
            'DOU' => 'Date Of Update',
        ];
    }

    /**
     * Turns https://www.instagram.com/reel/CODE/ (with or without query string, "reels", "/embed") into
     * https://www.instagram.com/reel/CODE/embed/ . Anything that is not an Instagram link is returned unchanged
     * so the 'match' rule can reject it.
     * @param string $value
     * @return string
     */
    public static function normalizeUrl($value)
    {
        $value = trim((string)$value);
        if (preg_match('~^(?:https?://)?(?:www\.)?instagram\.com/(reels?|p|tv)/([A-Za-z0-9_-]+)~i', $value, $m)) {
            $type = strtolower($m[1]) === 'reels' ? 'reel' : strtolower($m[1]);
            return 'https://www.instagram.com/' . $type . '/' . $m[2] . '/embed/';
        }
        return $value;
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
     * The normal (non-embed) Instagram link of the reel, for opening it in a new tab.
     */
    public function getPublicUrl()
    {
        return preg_replace('~/embed/$~', '/', $this->reel_url);
    }
}
