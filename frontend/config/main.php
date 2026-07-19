<?php

$params = array_merge(
        require __DIR__ . '/../../common/config/params.php', require __DIR__ . '/../../common/config/params-local.php', require __DIR__ . '/params.php', require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-frontend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'frontend\controllers',
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
            'baseUrl' => '',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'advanced-frontend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                '' => 'site/index', 
                'about' => 'site/about',
                'courses' => 'site/courses',
                'course/<id>' => 'site/course-detail',
                'project-and-internship' => 'site/project-and-internship',
                'contact'=>'site/contact',
                'career'=>'site/career',
               
                'blog'=>'site/blog',
                'blog-detail/<id>' => 'site/blog-detail',
                'privacy-policy'=>'site/privacy-policy',
                'placementSupport'=>'site/placement-support',
               
                'video-testimonials'=>'site/testimonials',
                'error' => 'site/error',
                 'software-training-institutes-in-kochi' => 'site/kochi',
                 'best-software-training-institutes-in-trivandrum' => 'site/trivandrum',
                 'software-training-institutes-in-calicut' => 'site/calicut',
                 'software-training-institutes-in-kannur' => 'site/kannur',
                 '<language>' => 'site/home',
                'language'=>'site/language',
                
              
                

              
 

                
            ],
        ],
        'assetManager' => [
            'bundles' => [
                'yii\web\JqueryAsset' => [
                    'js' => []
                ],
                'yii\bootstrap\BootstrapPluginAsset' => [
                    'js' => []
                ],
                'yii\bootstrap\BootstrapAsset' => [
                    'css' => [],
                ],
            ],
        ],
    ],
    'params' => $params,
];
