<?php
namespace common\components;

use Yii;
use yii\base\Component;

class SlugHelper extends Component
{
    public static function slug($str)
    {
        $slug = preg_replace('@[\s!:;_\?=\\\+\*/%&#]+@', '-', $str);
        //this will replace all non alphanumeric char with '-'
        $slug = mb_strtolower($slug);
        //convert string to lowercase
        $slug = trim($slug, '-');
        //trim whitespaces
        return $slug;
    }
}

?>