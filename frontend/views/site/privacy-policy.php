
<?php
/* @var $this yii\web\View */

use yii\helpers\Url;


if (isset($meta_tags->meta_title) && $meta_tags->meta_title != '') {
    $this->title = $meta_tags->meta_title;
} else {
    $this->title = Yii::$app->params['project_name'];
}
?>

<div id="pageWrapper" class="privacyPage">
<section id="PageBanner" class="Hght">

<div class="container">
    <div class="square"></div>
    <div class="square1"></div>
    <div class="square2"></div>
    <!-- <div class="square4"></div>  -->
    <!-- <div class="square9">
        <img src="assets/images/square.png" alt="">
    </div> -->
    <div class="bgShape bnr">
        <div class="itemWrap">
            <div class="elementSquare lg"></div>
            <div class="elementSquare sm"></div>
            <div class="elementSquare sm child1"></div>
        </div>
    </div>

    <div class="circle1">
        <img src="<?= Yii::$app->homeUrl ?>assets/images/circle.png" alt="Privacy Policy Circle Image">
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="BannerContent">
                <h1 class="MainTitle"><?=$banner->page_name?></h1>
                <div class="subT"><?=$banner->caption?> </div>
            </div>
        </div>
        <div class="col-md-6 leftSec">
            <div class="shape3">
                <img src="<?= Yii::$app->homeUrl ?>assets/images/wave.png" alt="Privacy Policy Banner Image">
            </div>
            <div class="imgBox">
                <span class="bgGra"></span>
                <img src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" loading="lazy" class="lazy"
                    data-src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" alt="Privacy Policy Banner Image">
                <div class="ico">
                    <img src="<?= Yii::$app->homeUrl ?>assets/images/bg-logo.png" alt="Privacy Policy BGlogo Image">
                </div>
            </div>
        </div>
    </div>
</div>
</section>
    <section id="privacyPolicy">
        <div class="bgShape rgt">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="bgGra"></div>
            </div>
        </div>
        <div class="bgShape lft">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="elementSquare sm child1"></div>
                <div class="bgGra"></div>
            </div>
        </div>
         <div class="container">
         
            <?=$privacy->description1?>
        </div>
       
    </section>
</div>

