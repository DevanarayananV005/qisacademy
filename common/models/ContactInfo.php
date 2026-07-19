<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "contact_info".
 *
 * @property int $id
 * @property string $title1
 * @property string $title2
 * @property string $title3
 * @property string $main_title1
 * @property string $main_title2
 * @property string $sub_title
 * @property string $title4
 * @property string $email
 * @property string $phone1
 * @property string $phone2
 * @property string $phone3
 * @property string $whatsapp_no
 * @property string $address
 * @property string $facebook_link
 * @property string $twitter_link
 * @property string $instagram_link
 * @property string $youtube_link
 * @property string $linkedin_link
 */
class ContactInfo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contact_info';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title1', 'title2', 'title3', 'information','certification', 'main_title1', 'main_title2', 'sub_title' , 'main_title3', 'sub_title2', 'title4', 'email', 'phone1', 'phone2', 'phone3', 'whatsapp_no', 'address', 'facebook_link', 'twitter_link', 'instagram_link', 'youtube_link', 'linkedin_link','footer_no'], 'required'],
            [['title1', 'title2', 'title3', 'main_title1', 'main_title2', 'sub_title', 'title4', 'email', 'phone1', 'phone2', 'phone3', 'whatsapp_no', 'address', 'facebook_link', 'twitter_link', 'instagram_link', 'youtube_link',  'image', 'linkedin_link','image_alt'], 'string', 'max' => 255],
            [['image','icon','logo'], 'file', 'extensions' => 'png, jpg,webp'],
            [['image','icon','logo'],'required', 'on' => 'create'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title1' => 'Title1',
            'title2' => 'Title2',
            'title3' => 'Title3',
            'main_title1' => 'Main Title1',
            'main_title2' => 'Main Title2',
            'sub_title' => 'Sub Title',
            'title4' => 'Title4',
            'email' => 'Email',
            'footer_no' => 'Phone3',
            'phone2' => 'Phone2',
            'phone3' => 'Phone(In Header)',
            'whatsapp_no' => 'Whatsapp No',
            'address' => 'Address',
            'facebook_link' => 'Facebook Link',
            'twitter_link' => 'Twitter Link',
            'instagram_link' => 'Instagram Link',
            'youtube_link' => 'Youtube Link',
            'linkedin_link' => 'Linkedin Link',
            'image' => 'Image',
        ];
    }
}
