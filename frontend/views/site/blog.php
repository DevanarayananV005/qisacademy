
<?php
/* @var $this yii\web\View */

use yii\helpers\Url;


if (isset($meta_tags->meta_title) && $meta_tags->meta_title != '') {
    $this->title = $meta_tags->meta_title;
} else {
    $this->title = Yii::$app->params['project_name'];
}
?>

<div id="pageWrapper" class="blogPage">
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
        <img src="<?= Yii::$app->homeUrl ?>assets/images/circle.png" alt="Blog Page Banner Image">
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
                <img src="<?= Yii::$app->homeUrl ?>assets/images/wave.png" alt="Blog Page Wave Image">
            </div>
            <div class="imgBox">
                <span class="bgGra"></span>
                <img src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" loading="lazy" class="lazy"
                    data-src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" alt="<?= $banner->image_alt ?>">
                <div class="ico">
                    <img src="<?= Yii::$app->homeUrl ?>assets/images/bg-logo.png" alt="Blog Page BG Image">
                </div>
            </div>
        </div>
    </div>
</div>
</section>
    <section id="blogItems">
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
            <div class="row">
                <?php 
                foreach($blogs as $value)
                { ?>
                <div class="col-12 col-sm-6 col-md-4" data-aos="fade-up">
                    <a href="<?=Url::toRoute(['site/blog-detail', 'id' => $value->canonical_name]);?>" class="blogCard hoverImg">
                        <div class="bImg">
                            <img src="<?= Yii::$app->homeUrl ?>images/blog/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" class="effectImg" alt="<?= $value->image_alt ?>">
                        </div>
                        <div class="bCnt">
                            <h5 class="bTle"><?php $out = strlen($value->title) > 30 ? substr($value->title,0,30)."..." : $value->title;
                            echo $out; ?></h5>
                            <p class="bPostInfo">Posted On <span class="date"><?php echo date("d-m-Y", strtotime($value->date)); ?></span></p>
                            <?php 
                            $text=strip_tags($value->description);
                            ?>
                            <span class="bDisc"><p><?=substr($text, 0, 200);?>...</p></span>
                            <div class="bBtnWrap">
                                <div class="vMoreBtn">LEARN MORE</div>
                            </div>
                        </div>
                    </a>
                </div>
               <?php } ?>
               
              
            </div>
        </div>
    </section>
</div>

