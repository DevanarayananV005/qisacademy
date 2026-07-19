
<?php
/* @var $this yii\web\View */

use yii\helpers\Url;


if (isset($blogdetail->meta_title) && $blogdetail->meta_title != '') {
    $this->title = $blogdetail->meta_title;
} else {
    $this->title = Yii::$app->params['project_name'];
}
?>
<div id="pageWrapper" class="blogDetailPage">
    <!-- ==temp banner== -->
    <section class="Section1 inrSubBnr" id="inrSubBanner">
        <div class="shape2">
            <img src="<?= Yii::$app->homeUrl ?>assets/images/qw.png" alt="">
        </div>
        <div class="square"></div>
        <div class="square1"></div>
        <div class="square2"></div>
        <div class="circle1">
                <img src="<?= Yii::$app->homeUrl ?>assets/images/circle.png" alt="">
            </div>
        
    </section>
    <!-- ============ -->
    <section id="blogDetail">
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
                <div class="detailsLft">
                    <div class="blogCard" data-aos="fade-up">
                        <div class="bCnt">
                            <h1 class="bTle"><?=$blogdetail->title?></h1>
                            <p class="bPostInfo">Posted On <span class="date"><?=date("d-m-Y", strtotime($blogdetail->date));?></span></p>
                        </div>
                        <div class="bImg">
                            <img src="<?= Yii::$app->homeUrl ?>images/blog/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $blogdetail->id) ?>.<?= $blogdetail->image ?>" alt="<?= $blogdetail->image_alt ?>">
                        </div>
                        <div class="bCnt">
                            <?=$blogdetail->description?>
                           
                        </div>
                    </div>
                </div>
                <div class="detailsRgt">
                    <div class="recentRgtSec">
                        <div class="recentwarp">
                            <?php 
                            foreach($blog as $value)
                            { ?>
                            <a href="<?=Url::toRoute(['site/blog-detail', 'id' => $value->canonical_name]);?>" class="recentItem hoverImg" data-aos="fade-up">
                                <div class="itemImg">
                                    <img src="<?= Yii::$app->homeUrl ?>images/blog/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" class="effectImg" alt="<?= $value->image_alt ?>">
                                </div>
                                <div class="itemCnt">
                                    <h5 class="bTle"><?php $out = strlen($value->title) > 30 ? substr($value->title,0,30)."..." : $value->title;
                            echo $out; ?></h5>
                                    <p class="bPostInfo">Posted On <span class="date"><?php echo date("d-m-Y", strtotime($value->date)); ?></span></p>
                                </div>
                            </a>
                           <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>


