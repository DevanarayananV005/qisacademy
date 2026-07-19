<?php

return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'SetValues' => [
            'class' => 'common\components\SetValues'
        ],
		  'EncryptDecrypt' => [
            'class' => 'common\components\EncryptDecrypt'
        ],
		'CartFunctionality' => [
            'class' => 'common\components\CartFunctionality'
        ],
    ],
];
