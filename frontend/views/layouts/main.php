<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use frontend\assets\AppAsset;
use yii\helpers\Url;

AppAsset::register($this);

$action = Yii::$app->controller->action->id;
$isQisHome = Yii::$app->controller->id === 'site' && $action === 'index';
$info =\common\models\ContactInfo::find()->where(['id' => '1'])->limit('1')->one();

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html class="<?= $isQisHome ? 'qis-home-page' : '' ?>" lang="<?= Yii::$app->language ?>" xmlns="http://www.w3.org/1999/xhtml">

<!--<html lang="<?= Yii::$app->language ?>" xmlns="http://www.w3.org/1999/xhtml">-->


<head>
<script>
                    var homeUrl = '<?= yii::$app->homeUrl; ?>';
                </script>
                
				<?php $this->registerCsrfMetaTags() ?>
                <title><?= Html::encode($this->title) ?></title>       
                <?php
                if (isset($this->params['other_meta_tags']) && $this->params['other_meta_tags'] != '') {
                    echo preg_replace('/<title>.*?<\/title>/i', '', $this->params['other_meta_tags']);
                }
                ?>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

    <link rel="icon" href="<?= Yii::$app->homeUrl ?>assets/images/favicon.png" sizes="any"><!-- 32×32 -->
    <link rel="icon" href="<?= Yii::$app->homeUrl ?>assets/images/android-icon.png" type="image/svg+xml"><!-- 192×192 -->
    <link rel="apple-touch-icon" href="<?= Yii::$app->homeUrl ?>assets/images/apple-icon.png"><!-- 180×180 -->

    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#00c4b9">

    <!-- fonts  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;500;600;700&display=swap"
        rel="stylesheet"
        media="print"
        onload="this.media='all'"
    >

    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;500;600;700&display=swap"
            rel="stylesheet">
    </noscript>
    
        <!-- JQUERY --->

    <script src="<?= Yii::$app->homeUrl ?>assets/js/jquery.min.js"></script>

    <!-- BOOTSTRAP --->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" async rel="stylesheet"
        integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" async
        integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous">
    </script>

    <!-- INCLUDES -->
    <link rel="stylesheet preload" type="text/css" href="<?= Yii::$app->homeUrl ?>assets/css/app.min.css" as="style" media="all">
    <?php if ($isQisHome): ?>
    <link rel="stylesheet" href="<?= Html::encode(Yii::$app->homeUrl) ?>assets/css/home.css">
    <link rel="preload" as="image" href="<?= Html::encode(Yii::$app->homeUrl) ?>assets/images/home-banner.png">
    <script>document.documentElement.classList.add('qis-loading'); setTimeout(function(){document.documentElement.classList.remove('qis-loading');},3000);</script>
    <?php endif; ?>
    <?php $this->head() ?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M7225VJ');</script>
<!-- End Google Tag Manager -->


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-11002041960">
</script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-11002041960');
</script>


</head>


    
    

    <body
    class="<?= $action == 'about' ? 'hasActive' : '' ?>  <?= $action == 'contact' ? 'noPtuo' : '' ?>">
    <?php $this->beginBody() ?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M7225VJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    <?php if ($isQisHome): ?>
<div id="qis-preloader" role="status" aria-label="Loading QIS Academy">
  <div class="qis-loader__content">
    <img class="qis-loader__logo" src="<?= Html::encode(Yii::$app->homeUrl) ?>assets/images/logo.svg" width="344" height="203" alt="QIS Academy" fetchpriority="high"/>
    <div class="qis-loader__track" aria-hidden="true"></div>
    <p class="qis-loader__label" aria-hidden="true">Loading</p>
  </div>
</div>
<a class="skip-link" href="#main">Skip to content</a>
<?php endif; ?>
<header id="Header" aria-label="Site header">
        <div class="Background"></div>
        <section class="HeaderMenu">
            <div class="qis-header-decoration">
                <img src="<?= Yii::$app->homeUrl ?>assets/images/shape1.png" alt="Software Training Institute in Kerala">
            </div>
            <div class="qis-header-container">
                <div class="topBar">
                    <div class="social-header">
                        <ul>
                            <li>
                                <a href="//<?=$info->facebook_link?>" target="_blank">
                                    <img src="<?= Yii::$app->homeUrl ?>assets/images/fb.png" alt="Facebook">
                                </a>
                            </li>
                            <li>
                            <a href="//<?=$info->instagram_link?>" target="_blank">
                                    <img src="<?= Yii::$app->homeUrl ?>assets/images/insta.png" alt="Instagram">
                                </a>
                            </li>
                            <li>
                                <a href="//<?=$info->linkedin_link?>" target="_blank">
                                    <img src="<?= Yii::$app->homeUrl ?>assets/images/linked.png" alt="Linkedin">
                                </a>
                            </li>
                            <li>
                                <a href="//<?=$info->twitter_link?>" target="_blank">
                                    <img src="<?= Yii::$app->homeUrl ?>assets/images/twitter.png" alt="Twitter">
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="mail">
                        <ul>
                            <li>
                                <a href="mailto:<?=$info->email?>">
                                    <div class="icon">
                                        <svg viewBox="0 0 433.7 319.5">
                                            <g>
                                                <g>
                                                    <path d="M229.4,214.5c-4.1,2.6-8.7,3.6-12.8,3.6s-8.7-1-12.8-3.6L0,90.1v165.4c0,35.3,28.7,64,64,64h305.7c35.3,0,64-28.7,64-64
                                                V90.1L229.4,214.5z" />
                                                </g>
                                            </g>
                                            <g>
                                                <g>
                                                    <path
                                                        d="M369.7,0H64C33.8,0,8.2,21.5,2,50.2l215,131.1L431.6,50.2C425.5,21.5,399.9,0,369.7,0z" />
                                                </g>
                                            </g>
                                        </svg>
                                    </div>
                                    <span><?=$info->email?></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="phone">
                        <ul>
                            <li>
                                <a href="tel:<?=$info->phone3?>">
                                    <div class="icon">
                                        <svg viewBox="0 0 512 512">
                                            <path
                                                d="M490.7,234.7c-11.8,0-21.3-9.6-21.3-21.3c-0.1-94.2-76.4-170.6-170.7-170.7c-11.8,0-21.3-9.6-21.3-21.3S286.9,0,298.7,0
                                                C416.4,0.1,511.9,95.6,512,213.3C512,225.1,502.4,234.7,490.7,234.7z M426.7,213.3c0-70.7-57.3-128-128-128
                                                c-11.8,0-21.3,9.6-21.3,21.3s9.6,21.3,21.3,21.3c47.1,0,85.3,38.2,85.3,85.3c0,11.8,9.6,21.3,21.3,21.3S426.7,225.1,426.7,213.3z
                                                M473.2,472.8l19.4-22.4c25.7-25.8,25.7-67.6,0-93.4c-0.7-0.7-52-40.1-52-40.1c-25.6-24.4-65.8-24.3-91.3,0.1l-40.7,34.3
                                                c-67-27.7-120.3-81.1-147.9-148.1l34.1-40.5c24.4-25.5,24.5-65.8,0.1-91.3c0,0-39.5-51.3-40.2-51.9c-25.3-25.5-66.4-25.9-92.3-1
                                                L38.1,39.7C-106.9,207.9,205.2,517.6,378.9,512C414.4,512.2,448.4,498.1,473.2,472.8z" />
                                        </svg>
                                    </div>
                                    <span><?=$info->phone3?></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="FlexRow ">
                    <div class="LogoSec">
                        <a href="<?=Url::toRoute(['site/index']);?>">
                        <img src="<?= Yii::$app->homeUrl ?>assets/images/logo.svg" alt="QIS Academy">
                        </a>
                    </div>
                    <div class="menuSec">
                        <div class="modal fade" id="HeaderPOP" tabindex="-1" role="dialog"
                            aria-label="Navigation" aria-hidden="true">
                            <div class="modal-dialog mobile-menu" role="document">
                                <div class="modal-content">
                                    <div class="modal-body"><button aria-label="Close menu" class="btn-close" type="button"></button>
                                        <div class="accordion qis-header-accordion" id="AccordMenu">
                                            <div class="accordion-item">
                                                <div class="accordion-header">
                                                    <a href="<?=Url::toRoute(['site/index']);?>"
                                                        class="accordion-button <?= $action == 'index' ? 'active' : '' ?>">
                                                        Home</a>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <div class="accordion-header">
                                                    <a href="<?=Url::toRoute(['site/about']);?>"
                                                        class="accordion-button <?= $action == 'about' ? 'active' : '' ?>">
                                                        About Us </a>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <div class="accordion-header">
                                                    <a href="<?=Url::toRoute(['site/courses']);?>" id="ClsMdl"
                                                        class="accordion-button <?= $action == 'courses' || $action == 'course-detail' ? 'active' : '' ?>">
                                                        Courses
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <div class="accordion-header">
                                                    <a href="<?=Url::toRoute(['site/placement-support']);?>"
                                                        class="accordion-button <?= $action == 'placement-support' ? 'active' : '' ?>">
                                                        Placement Support

                                                    </a>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <div class="accordion-header">
                                                    <a href="<?=Url::toRoute(['site/project-and-internship']);?>"
                                                        class="accordion-button <?= $action == 'project-and-internship' ? 'active' : '' ?>">
                                                        Training & Internships
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <div class="accordion-header">
                                                    <a href="<?=Url::toRoute(['site/career']);?>"
                                                        class="accordion-button <?= $action == 'career' ? 'active' : '' ?>">
                                                        Careers
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="accordion-item"><div class="accordion-header"><a href="<?= Url::toRoute(['site/blog']) ?>" class="accordion-button <?= in_array($action, ['blog', 'blog-detail'], true) ? 'active' : '' ?>">Blogs</a></div></div>
                                            <div class="accordion-item">
                                                <div class="accordion-header">
                                                    <a href="<?=Url::toRoute(['site/contact']);?>"
                                                        class="accordion-button <?= $action == 'contact' ? 'active' : '' ?>">
                                                        Contact Us
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        <div class="btnsec">
                            <a href="#!" class="hoveranim open-course-modal" data-bs-toggle="modal" data-bs-target="#courseEnquiryModal">
                                <span> Enquire Now</span>
                            </a>
                        </div>
                        
                        
                        
                        
                        <div class="MenuIcon">
                            <button type="button" class="btn btn-primary" aria-controls="HeaderPOP" aria-expanded="false" aria-label="Open menu">
                                <span></span>
                                <span></span>
                                <span></span>
                            </button>
                        </div>
                    </div>

                </div>


                <!-- </div> -->
            </div>
            </div>
        </section>

    </header>
    <div class="fixedRit">
        <ul>
            <li>
                <a href="tel:<?=$info->phone1?>" target="_blank" class="callBtn">
                    <div class="call">
                        <div class="icon">
                            <svg viewBox="0 0 510.7 507.7">
                                <g>
                                    <path
                                        d="M162.7,195.9c0.1-0.2,0.2-0.4,0.3-0.6c-0.1,0.1-0.2,0.3-0.3,0.4C162.7,195.7,162.7,195.8,162.7,195.9z" />
                                    <path d="M507.1,381.2c-3.1-5.6-8.1-10.2-13.6-13.3c-0.8-0.5-1.7-0.9-2.5-1.3c0,0-0.1-0.1-0.2-0.2c-0.3-0.2-0.7-0.4-1-0.6
                                        c-3.2-1.9-6.4-3.8-9.6-5.6c-12-7-23.9-14-35.9-21c-11.6-6.8-23.3-13.6-34.9-20.5c-3-1.7-5.9-3.4-8.8-5.1
                                        c-7.8-4.5-16.6-7.2-25.5-8.2c-8.8-0.9-18.3,1-25.6,5.8c-2.5,1.6-5,3.5-7,5.7c-0.4,0.4-0.8,0.9-1.1,1.3c-0.2,0.2-0.3,0.4-0.4,0.5
                                        c-1.5,1-2.7,2.6-4,3.9c-2.6,2.5-5.2,5.1-7.9,7.6c-2.2,2.1-4.4,4.2-6.6,6.3c-0.4,0.4-0.8,0.7-1.1,1.1c-0.7,0.7-0.8,0.8-1.5,1.5
                                        c-0.2,0.1-1.7,1.3-1.5,1.3c-1,0.7-2.1,1.4-3.2,2c-0.1,0.1-0.4,0.3-0.8,0.5c-0.3,0.1-0.6,0.2-0.9,0.3c-1,0.3-2,0.6-3,0.8
                                        c-0.1,0-0.2,0-0.2,0.1c-0.5,0-0.9,0-1.4,0c-0.1,0-0.1-0.1-0.2-0.1c-1.5-0.8-3.1-1.6-4.6-2.5c-10.4-5.7-20.5-12-30.1-18.9
                                        c-2.2-1.6-4.4-3.2-6.7-4.8c-1.2-0.9-2.4-1.8-3.6-2.7c-0.3-0.2-1.1-0.8-1.1-0.8c-0.3-0.2-0.6-0.5-0.9-0.7
                                        c-4.5-3.5-8.8-7.2-13.1-10.9c-8-7-15.8-14.3-23.2-21.9c-6.7-6.9-13.2-14.1-19.4-21.4c-2.8-3.4-5.6-6.8-8.4-10.2
                                        c-0.7-0.9-1.4-1.8-2-2.6c-0.5-0.6-1.5-1.9,0.4,0.5c-0.3-0.4-0.6-0.8-0.9-1.1c-1.3-1.6-2.5-3.3-3.8-5c-7.5-10.1-14.5-20.5-21-31.2
                                        c-2.1-3.5-4.2-7.1-6.1-10.7c-0.2-0.4-0.3-0.8-0.6-1.2c-0.2-0.3-0.3-0.5-0.4-0.8c-0.1-0.1-0.1-0.3-0.2-0.4c0-0.2-0.1-0.5-0.1-0.7
                                        c0-0.1,0-0.2,0-0.3c0,0,0,0.1-0.1,0.1c0,0,0-0.1,0-0.1c0,0,0,0,0-0.1c0,0,0.1-0.1,0.1-0.1c0-0.1,0-0.2,0-0.3
                                        c0.1-0.2,0.1-0.3,0.1-0.4c0.1-0.1,0.1-0.1,0.2-0.2c0,0.1,0,0.2-0.1,0.4c0.3-0.4,0.5-0.9,0.6-1c0.4-0.3,1.1-0.9,2.3-1.9
                                        c4.3-3.8,8.5-7.8,12.7-11.8c5.5-5.1,10.8-9.8,15-16.2c6.8-10.2,9.1-22.9,6-34.7c-1.7-6.3-4.8-11.4-8.5-16.5c3,4,1.6,2.1,1,0.9
                                        s-1.4-2.6-2-3.8c-5.7-10.9-11.4-21.8-17.2-32.7c-6.8-12.9-13.6-25.8-20.3-38.8c-2.2-4.2-4.4-8.4-6.6-12.6c-1.5-3-2.9-6.1-4.6-9
                                        c-5.9-9.8-15.3-16.7-27-17.1c-7.4-0.2-15,2.5-21.4,6.2c-5.7,3.3-9.9,8-14.5,12.6C59.9,37.4,41.5,55.9,23.1,74.4
                                        c-24.6,25-28.5,63.9-16.5,95.8c0.7,1.9,1.5,3.8,2.4,5.7c-1.4-3-0.7-1.4-0.1-0.1c0.5,1.4,1,2.7,1.6,4.1c1.1,3,2.4,5.9,3.6,8.9
                                        c4.8,11.5,9.8,23,15.2,34.3C38.9,243.3,49.9,263,62,282c21.7,33.9,47,65.5,75.6,93.8c24.1,23.9,50.4,45.5,78.4,64.5
                                        c21.3,14.5,43.6,27.4,66.8,38.6c15.4,7.4,31.2,14.1,47.3,19.7c15,5.2,30.5,8,46.5,8.9c15.3,0.8,32-0.7,45.6-8.4
                                        c3.4-2,6.8-4.4,9.5-7.4c0.8-0.9,1.6-1.9,2.3-2.9c2-1.8,3.8-3.9,5.7-5.8c4.4-4.5,8.9-9,13.3-13.5c10.2-10.3,20.3-20.6,30.5-30.9
                                        c8.5-8.6,18.6-17.3,23.7-28.4C511.4,400.8,512.3,390.5,507.1,381.2z M162.3,196.2C162.3,196.2,162.3,196.2,162.3,196.2
                                        C162.3,196.2,162.3,196.2,162.3,196.2C162.3,196.2,162.3,196.2,162.3,196.2z M340.7,318.8C337.1,323.2,340,319.5,340.7,318.8
                                        L340.7,318.8z M313.8,343c-0.3,0.2-0.7,0.4-0.8,0.3C313.3,343.2,313.6,343.1,313.8,343z M163,197.5C163,197.5,163,197.5,163,197.5
                                        c-0.1-0.1-0.1-0.2-0.2-0.3c0-0.1-0.1-0.2-0.1-0.4C162.8,197.1,162.9,197.3,163,197.5z M162.9,194.9c0-0.1,0.1-0.1,0.1-0.1
                                        C163,194.8,162.9,194.8,162.9,194.9C162.9,194.9,162.9,194.9,162.9,194.9z" />
                                </g>
                            </svg>
                        </div>
                    </div>
                </a>
            </li>
            <li>
                <a href="https://wa.me/<?=$info->whatsapp_no?>?>" target="_blank" class="callBtn">
                    <div class="call wtap">
                        <div class="icon">
                            <svg  viewBox="0 0 30 30" >
                                <path d="M15,3C8.4,3,3,8.4,3,15c0,2.3,0.6,4.4,1.7,6.2L3.1,27l6-1.6c1.7,1,3.8,1.6,5.9,1.6c6.6,0,12-5.4,12-12S21.6,3,15,3z
                                M10.9,9.4c0.2,0,0.4,0,0.6,0c0.2,0,0.4,0,0.7,0.5c0.3,0.6,0.8,2.1,0.9,2.2s0.1,0.3,0,0.5c-0.1,0.2-0.1,0.3-0.3,0.5
                                c-0.1,0.2-0.3,0.4-0.4,0.5c-0.1,0.1-0.3,0.3-0.1,0.6s0.8,1.3,1.7,2.1c1.1,1,2.1,1.3,2.4,1.5c0.3,0.1,0.5,0.1,0.6-0.1
                                c0.2-0.2,0.7-0.9,0.9-1.2c0.2-0.3,0.4-0.2,0.7-0.1c0.3,0.1,1.7,0.8,2,1s0.5,0.2,0.6,0.3c0.1,0.1,0.1,0.7-0.2,1.4
                                c-0.2,0.7-1.5,1.4-2,1.4c-0.5,0.1-1.1,0.2-3.6-0.7c-3-1.2-4.9-4.3-5.1-4.5c-0.1-0.2-1.2-1.6-1.2-3.1c0-1.5,0.8-2.2,1-2.5
                                C10.4,9.5,10.7,9.4,10.9,9.4z" />
                            </svg>
                        </div>
                    </div>
                </a>
            </li>

        </ul>

    </div>

    <div id="viewport">
         
        <?= $content ?>
<footer>
   
    <div class="footerTop">
        <div class="container">
            <div class="flxBox">
            <?php 
                $branches = \common\models\Branches::find()->where(['status' => '1'])->orderBy('sort_order')->all();
                foreach($branches as $value)
                {
                ?>
                <div class="item">
                    <div class="location"><?=$value->branch_name?>  </div>
                    <a href="tel:<?=$value->phone1?>" class="phone"><?=$value->phone1?></a>
                    <div class="hoverB">
                        <div class="location"><?=$value->branch_name?>  </div>
                        <a href="tel:<?=$value->phone1?>" class="phone"><?=$value->phone1?></a>
                    </div>
                </div>
                <?php } ?>
               
            </div>

            <div class="accordion" id="FooterAccord">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#headOpenOne" aria-expanded="false" aria-controls="headOpenOne">
                            Quick Links
                        </button>
                    </h2>
                    <div id="headOpenOne" class="accordion-collapse collapse " aria-labelledby="headOne">
                        <div class="accordion-body">
                            <ul class="links">
                                <li><a href="<?=Url::toRoute(['site/index']);?>">Home </a></li>
                                <li><a href="<?=Url::toRoute(['site/about']);?>">About Us </a></li>
                                <li><a href="<?=Url::toRoute(['site/placement-support']);?>">Placement Support</a></li>
                                <li><a href="<?=Url::toRoute(['site/project-and-internship']);?>">Training and Internships </a></li>
                                <li><a href="<?=Url::toRoute(['site/blog']);?>">Blog</a></li>
                                <li><a href="<?=Url::toRoute(['site/testimonials']);?>">Video Testimonials</a></li>
                                <li><a href="<?=Url::toRoute(['site/career']);?>">Careers</a></li>
                                <li><a href="<?=Url::toRoute(['site/contact']);?>">Contact Us</a></li>
                                <li><a href="<?=Url::toRoute(['site/privacy-policy']);?>">Privacy Policy</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headTwo">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#headOpenTwo" aria-expanded="false" aria-controls="headOpenTwo">
                            Courses
                        </button>
                    </h2>
                    <div id="headOpenTwo" class="accordion-collapse collapse" aria-labelledby="headTwo">
                        <div class="accordion-body">
                            <ul class="links">
                            <?php
                               $courses = \common\models\Cources::find()->where(['status' => '1'])->limit('6')->orderBy('sort_order')->all();
                                foreach($courses as $value)
                                { ?>
                                       <li><a href="<?=Url::toRoute(['site/course-detail', 'id' => $value->canonical_name]);?>"><?=$value->title?></a></li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headThree">
                        <button class="accordion-button " type="button" data-bs-toggle="collapse"
                            data-bs-target="#headOpenThree" aria-expanded="false" aria-controls="headOpenThree">
                            Contact Us
                        </button>
                    </h2>
                    <div id="headOpenThree" class="accordion-collapse collapse " aria-labelledby="headThree">
                        <div class="accordion-body">
                        <?=$info->address?>
                    <a href="tel:<?=$info->phone1?>" class="call"><?=$info->phone1?></a>
                    <a href="tel:<?=$info->phone2?>" class="call"><?=$info->phone2?></a>
                    <a href="tel:<?=$info->footer_no?>" class="call"><?=$info->footer_no?></a>
                    <a href="mailto:<?=$info->email?>" class="mail"><?=$info->email?></a>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headFour">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#headOpenFour" aria-expanded="false" aria-controls="headOpenFour">
                            Social media
                        </button>
                    </h2>
                    <div id="headOpenFour" class="accordion-collapse collapse " aria-labelledby="headFour">
                        <div class="accordion-body">
                            <div class="social">
                                <ul>
                                    <li>
                                        <a href="//<?=$info->facebook_link?>" target="_blank">
                                            <img src="<?= Yii::$app->homeUrl ?>assets/images/fb.png" alt="Facebook">
                                        </a>
                                    </li>
                                    <li>
                                        <a href="//<?=$info->instagram_link?>" target="_blank">
                                            <img src="<?= Yii::$app->homeUrl ?>assets/images/insta.png" alt="Instagram">
                                        </a>
                                    </li>
                                    <li>
                                        <a href="//<?=$info->twitter_link?>" target="_blank">
                                            <img src="<?= Yii::$app->homeUrl ?>assets/images/twitter.png" alt="Twitter">
                                        </a>
                                    </li>
                                    <li>
                                        <a href="//<?=$info->linkedin_link?>" target="_blank">
                                            <img src="<?= Yii::$app->homeUrl ?>assets/images/linked.png" alt="Linkedin">
                                        </a>
                                    </li>
                                    <li>
                                        <a href="//<?=$info->youtube_link?>">
                                            <img src="<?= Yii::$app->homeUrl ?>assets/images/youtube.png" alt="Youtube" target="_blank">
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://wa.me/<?=$info->whatsapp_no?>" target="_blank">
                                            <img src="<?= Yii::$app->homeUrl ?>assets/images/wtap.png" alt="Whatsapp">
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="CopyRight">
        <div class="container">

            <div class="BtmFlx">
                <div class="Lft">
                    <div class="linkSec">
                        <p>
                            Copyright © <?= date('Y') ?> QIS Academy. All Rights Reserved.
                        </p>

                    </div>
                </div>
                <div class="logSec">
                    <div class="itemBox">
                        <div class="logo">
                            <img src="<?= Yii::$app->homeUrl ?>assets/images/quest.png" alt="Quest innovative solutions">
                        </div>
                        <div class="info">
                            <div class="Txt">A Training Division of <br>
                                Quest Innovative Solutions Pvt Ltd

                            </div>
                            <div class="cert">
                                <div class="Txt">
                                    ISO 9001:2015 & 10002:2014<br>
                                    Certified Company
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


                <!--<div class="Rft">-->

                <!--    <div class="designed">-->
                <!--        <a href="https://intersmart.ae/" target="_blank">-->
                <!--            Designed By:-->
                <!--            <svg viewBox="0 0 564.5 87.6">-->
                <!--                <g>-->
                <!--                    <polygon class="st0" points="12.8,68.7 8.6,72.1 6.8,67 11,63.7 	" />-->
                <!--                    <linearGradient id="SVGID_1_" gradientUnits="userSpaceOnUse" x1="48.6746"-->
                <!--                        y1="53.6656" x2="49.8736" y2="35.652">-->
                <!--                        <stop offset="0" style="stop-color:#E7C012" />-->
                <!--                        <stop offset="1" style="stop-color:#F6E208" />-->
                <!--                    </linearGradient>-->
                <!--                    <polygon class="st1" points="53.4,30.5 40.4,40.7 45.4,54.9 58.4,44.7 	" />-->
                <!--                    <polygon class="st2" points="38.2,42.4 12.9,62.2 14.7,67.3 40,47.4 	" />-->
                <!--                    <linearGradient id="SVGID_2_" gradientUnits="userSpaceOnUse" x1="21.4981"-->
                <!--                        y1="29.9355" x2="10.6595" y2="58.4149">-->
                <!--                        <stop offset="0" style="stop-color:#8E8E90" />-->
                <!--                        <stop offset="0.4736" style="stop-color:#9C9D9F" />-->
                <!--                        <stop offset="1" style="stop-color:#B1B2B4" />-->
                <!--                    </linearGradient>-->
                <!--                    <polygon class="st3" points="19,32.4 6,42.6 11.9,59.2 24.9,49 	" />-->
                <!--                    <linearGradient id="SVGID_3_" gradientUnits="userSpaceOnUse" x1="3.6934"-->
                <!--                        y1="66.1693" x2="64.4456" y2="66.1693">-->
                <!--                        <stop offset="0" style="stop-color:#F6CC08" />-->
                <!--                        <stop offset="1" style="stop-color:#F6E208" />-->
                <!--                    </linearGradient>-->
                <!--                    <polygon class="st4" points="58.4,44.7 3.7,87.6 31.5,87.6 64.4,61.8 	" />-->
                <!--                    <linearGradient id="SVGID_4_" gradientUnits="userSpaceOnUse" x1="47.7524"-->
                <!--                        y1="-0.9347" x2="0.2188" y2="36.2369">-->
                <!--                        <stop offset="0" style="stop-color:#8E8E90" />-->
                <!--                        <stop offset="0.4736" style="stop-color:#9C9D9F" />-->
                <!--                        <stop offset="1" style="stop-color:#B1B2B4" />-->
                <!--                    </linearGradient>-->
                <!--                    <polygon class="st5" points="32.6,0 0,25.6 6,42.6 60.3,0 	" />-->
                <!--                </g>-->
                <!--                <path class="st6" d="M327.6,38c-6.6-0.8-9.1-2.1-9.1-4.6c0-3.1,3.1-5,8.3-5c4.6,0,8.5,2.3,9.8,4.5l0.5,0.8l8.5-4.4l-0.4-0.9-->
                <!--                c-3-6.2-9.5-9.5-18.6-9.5c-9.2,0.1-18.4,4.5-18.4,14.1c0,10.9,9.4,13.5,18.6,14.6c8.5,0.9,9.5,3.6,9.5,5.6c0,5.3-7.1,5.7-9.3,5.7-->
                <!--                c-5.7,0-10.1-2.4-11.7-6.5l-0.4-1l-8.9,4.6l0.3,0.9c3.2,7.9,9.9,11.7,20.5,11.7c9.6,0,19.9-4,19.9-15.3-->
                <!--                C346.6,41.9,337.5,39.2,327.6,38z" />-->
                <!--                <g>-->
                <!--                    <polygon class="st6" points="383.6,38.8 369.5,19.3 357.6,19.3 357.6,68.5 368.6,68.5 368.6,36.4 382,54.8 384.8,54.8 398.6,36.4 -->
                <!--                    398.6,68.5 409.6,68.5 409.6,19.3 397.8,19.3 	" />-->
                <!--                    <path class="st6"-->
                <!--                        d="M436.5,19.2l-22.1,49.2h11.9l4-8.9h23.2l4,8.9h12l-22.1-49.2H436.5z M449.1,49.1h-14.2l7.1-16.3L449.1,49.1z" />-->
                <!--                    <polygon class="st6"-->
                <!--                        points="523.6,19.2 523.6,29.4 538.6,29.4 538.6,68.4 549.6,68.4 549.6,29.4 564.5,29.4 564.5,19.2 	" />-->
                <!--                    <path class="st6"-->
                <!--                        d="M520.6,68.5l-15.2-17.1c7-2.1,11-7.6,11-15.4c0-8-5.6-16.6-18-16.7c-3.7,0-7.5,0-11.2,0c-3.7,0-7.5,0-11.2,0-->
                <!--                    H475v49.3h11V52.8h7l13.7,15.7H520.6z M505.4,36.2c0,3.1-1.8,6.5-7,6.5H486V29.7h12.5C503.6,29.7,505.4,33.2,505.4,36.2z" />-->
                <!--                </g>-->
                <!--                <rect x="81.7" y="34.1" class="st6" width="10.9" height="34.4" />-->
                <!--                <polygon class="st6" points="137.7,68.5 114.6,38.8 114.6,68.5 103.6,68.5 103.6,19.3 112.3,19.3 133.8,46.5 133.8,19.2 144.8,19.2 -->
                <!--                144.8,68.5 " />-->
                <!--                <polygon class="st6"-->
                <!--                    points="152.1,29.5 167,29.5 167,68.5 178,68.5 178,29.5 193,29.5 193,19.3 152.1,19.3 " />-->
                <!--                <polygon class="st6" points="200.1,68.5 237.5,68.5 237.5,57.6 211.1,57.6 211.1,49.1 236.5,49.1 236.5,38.7 211.1,38.7 211.1,30 -->
                <!--                237.5,30 237.5,19.3 200.1,19.3 " />-->
                <!--                <path class="st6"-->
                <!--                    d="M292,68.5l-15.2-17.1c7-2.1,11-7.6,11-15.4c0-8-5.6-16.6-18-16.7c-3.7,0-7.5,0-11.2,0c-3.7,0-7.5,0-11.2,0h-1.1-->
                <!--                v49.3h11V52.8h7L278,68.5H292z M276.8,36.2c0,3.1-1.8,6.5-7,6.5h-12.5V29.7h12.5C274.9,29.7,276.8,33.2,276.8,36.2z" />-->
                <!--                <rect x="81.7" y="19.2" class="st7" width="10.9" height="10.9" />-->
                <!--            </svg>-->
                <!--        </a><br>-->
                <!--        <a href="https://intersmart.ae/" target="_blank" class="txt">-->
                <!--            Web Designing Company Dubai-->
                <!--        </a>-->
                <!--    </div>-->
                <!--</div>-->

            </div>

        </div>
    </div>
</footer>


</div>
<a aria-label="Back to top" class="scrollup" href="#" id="scrollup">↑</a>

<?php 
$popup = \common\models\SliderPopup::find()->where(['status'=> '1'])->orderBy('sort_order ASC')->all();
if(!empty($popup)){ ?>
<div class="modal fade" id="anouncementmodal" tabindex="-1" aria-labelledby="anouncementmodalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" data-bs-dismiss="modal" aria-label="Close">
                    <div class="icon">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="m7.293 16.707a1 1 0 0 0 1.414 0l3.293-3.293 3.293 3.293a1 1 0 0 0 1.414-1.414l-3.293-3.293 3.293-3.293a1 1 0 1 0 -1.414-1.414l-3.293 3.293-3.293-3.293a1 1 0 1 0 -1.414 1.414l3.293 3.293-3.293 3.293a1 1 0 0 0 0 1.414z" />
                        </svg>
                    </div>
                </button>
            </div>
            <div class="modal-body">
                <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php 
                        $i=0;
                        $popup = \common\models\SliderPopup::find()->where(['status'=> '1'])->orderBy('sort_order ASC')->all();
                        foreach ($popup as $value)
                         { 
                             $i++;
                         ?>
                        <div class="carousel-item <?php if($i==1){ ?>active<?php } ?>">
                            <img src="<?= Yii::$app->homeUrl ?>images/slider-popup/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" class="d-block w-100" alt="<?=$value->image_alt?>">
                        </div>
                        <?php } ?>
                        
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>






   <div class="modal fade" id="courseEnquiryModal" tabindex="-1" aria-labelledby="courseEnquiryLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Course Enquiry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="courseEnquiryForm" name="Header form">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->csrfToken ?>">

                        <div class="form-group mb-4">
                            <select name="course" class="form-control" required>

                                <option value="">Select a Course</option>
                                <option>Data Science | Advanced Diploma in Full-Stack, AI & Data Science</option>
                                <option>Embedded & Automotive Systems | AI-Powered Advanced Diploma</option>
                                <option>Data Analytics | Advanced Diploma with GenAI</option>
                                <option>Python | Full Stack with GenAI</option>
                                <option>Java | Full Stack with GenAI</option>
                                <option>PHP | Full Stack with GenAI</option>
                                <option>Dotnet | Full Stack with GenAI</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Name" required>
                        </div>

                        <div class="form-group mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>

                        <div class="form-group mb-3">
                            <input type="text" name="phone" class="form-control" placeholder="Phone" required>
                        </div>


                        <div class="form-group mb-3">
                            <input type="hidden" name="gclid-value" id="gclid-field-new" value="">
                        </div>

                        <div id="course-enquiry-msg"></div>

                        <button type="submit" class="btn btn-primary w-100" id="HeaderEnquiryForm">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


<!-- SELECT2-->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- aos-->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script type="text/javascript" src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
AOS.init({
    duration: 600,
    once: true,
});
$(document).ready(function() {
    $(".js-example-basic-single").select2();
});

$("select").select2({
    minimumResultsForSearch: Infinity,
    theme: "bootstrap-5",
    containerCssClass: "select2--small", // For Select2 v4.0
    selectionCssClass: "select2--small", // For Select2 v4.1
    dropdownCssClass: "select2--small",
});
</script>
<script defer type="text/javascript" src="<?= Yii::$app->homeUrl ?>assets/js/app.js">
    
</script>
<?php if ($isQisHome): ?>
<script defer src="<?= Html::encode(Yii::$app->homeUrl) ?>assets/js/home.js"></script>
<?php endif; ?>
 <style>
		.hide-robot{
			display:none;
		}
		</style>
		
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var form = document.querySelector("#enquiry_form");
    
        if (form) {
            if (!sessionStorage.getItem("form_started")) {
                sessionStorage.setItem("form_started", "true");
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({ event: "form_start", formId: form.id, formName: form.name });
            }
    
            form.addEventListener("submit", function (event) {
                event.preventDefault();
    
                if (form.dataset.submitted) {
                    return;
                }
                form.dataset.submitted = "true";
    
                var name = $('#contact-name').val();
                var email = $('#contact-email').val();
                var message = $('#contact-message').val();
                var phone = $('#contact-phone').val();
                var honeypot = $('#contact-firstname').val();
    
                $.ajax({
                    type: "POST",
                    url: '<?= Yii::$app->homeUrl; ?>site/contact-enquiry',
                    data: { name, email, phone, message, honeypot },
                    dataType: 'json',
                    success: function (data) {
                        var alertBox;
                        if (data == 1) {
                            alertBox = '<div id="email-alert" style="color: #00FF00;font-weight: 100;margin-bottom:10px;border: 1px solid black;margin-top: 7px;padding: 12px 15px;">Thank you for contacting us. We will get back to you as soon as possible.</div>';
                            $('#contact-name, #contact-email, #contact-message, #contact-phone').val("");
                        } else {
                            alertBox = '<div id="email-alert" style="color: #f74a4a;font-weight: 100;margin-bottom:10px;border: 1px solid red;margin-top: 7px;padding: 12px 15px;">Your Application Not Submitted</div>';
                        }
    
                        $('#contact-msgs').html(alertBox);
                        $('#email-alert').delay(2000).fadeOut('slow');
    
                        setTimeout(function () {
                            window.dataLayer = window.dataLayer || [];
                            window.dataLayer.push({ event: "form_submit", formId: form.id, formName: form.name });
                        }, 50);
                    }
                });
            });
        }
    });
</script>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('courseEnquiryForm');
            const msgBox = document.getElementById('course-enquiry-msg');

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(form);
                msgBox.innerHTML = '';

                fetch('<?= Yii::$app->urlManager->createUrl(['site/course-enquiry']) ?>', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // Redirect to thank you page
                            window.location.href = '<?= Yii::$app->urlManager->createUrl(['site/thank-you']) ?>';
                        } else {
                            msgBox.innerHTML = `<div class="alert alert-danger">${Object.values(data.error).flat().join('<br>')}</div>`;
                        }
                    })
                    .catch(() => {
                        msgBox.innerHTML = `<div class="alert alert-danger">Something went wrong. Please try again.</div>`;
                    });
            });
        });
    </script>
<script>
     var urlParams = new URLSearchParams(window.location.search);
    var gclid = urlParams.get("gclid");
 

    if (gclid) {
       document.getElementById("gclid-field-new").value = gclid;

    
     
    }
</script>



<?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>
<!--<style> ?>
    .grecaptcha-badge{
        display:none !important;
    }
</style>-->