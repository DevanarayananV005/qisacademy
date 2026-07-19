<?php
/* @var $this yii\web\View */

use yii\helpers\Url;
use yii\widgets\ListView;


if (isset($meta_tags->meta_title) && $meta_tags->meta_title != '') {
    $this->title = $meta_tags->meta_title;
} else {
    $this->title = Yii::$app->params['project_name'];
}
?>

<div id="pageWrapper" class="testimonialPage">

    <section id="testi_sec">
        <div class="container">
            <div class="testi_bx" data-aos="fade-up">
                <div class="animBx left">
                    <div class="square"></div>
                    <div class="square1"></div>
                    <div class="square2"></div>
                </div>
                <div class="animBx1 right">
                    <div class="square"></div>
                    <div class="square1"></div>
                    <div class="square2"></div>
                </div>
                <div class="animBx middle">
                    <div class="square"></div>
                    <div class="square1"></div>
                    <div class="square2"></div>
                </div>
                <div class="d_flx">
                    <div class="lft">
                        <div class="content">
                            <h1 class="title">
                                Our Student Testimonials
                            </h1>
                            <?php if(isset($testimonial_one->small_description) && $testimonial_one->small_description !='') { ?>
                            <div class="sub_title">
                                 <?=$testimonial_one->small_description;?>
                            </div>
                            <?php } ?>
                            <?php if(isset($testimonial_one->description) && $testimonial_one->description !='') { ?>
                            
                                <?=$testimonial_one->description;?>
                            
                            <?php } ?>
                            <?php if(isset($testimonial_one->video_link) && $testimonial_one->video_link !='') { ?>
                            <a href="<?=$testimonial_one->video_link;?>" class="u_tubelink hoveranim" aria-label="youtube link" target="_blank">
                                <span class="icon">
                                    <img src="<?= Yii::$app->homeUrl ?>assets/images/utube.svg" width="30" height="21" loading="lazy"
                                        class="lazy" alt="Testimonial Page">
                                </span>
                                <span class="text">
                                    WATCH ON YOUTUBE
                                </span>
                            </a>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="rgt">
                        <a data-fancybox href="<?=$testimonial_one->video_link;?>" class="imgBx">
                            <img src="<?= Yii::$app->homeUrl ?>images/video-testimonial/thumb_image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $testimonial_one->id) ?>.<?= $testimonial_one->thumb_image ?>" width="770" height="493" loading="lazy" class="lazy"
                                alt="<?= $testimonial_one->image_alt_text ?>">
                            <div class="play_btn">
                                <img src="<?= Yii::$app->homeUrl ?>assets/images/play_btn.svg" width="122" height="122" loading="lazy"
                                    class="lazy" alt="play button">
                            </div>
                            <div class="testi_icon">
                                <img src="<?= Yii::$app->homeUrl ?>assets/images/testi_icon_.svg" width="71" height="61" loading="lazy"
                                    class="lazy" alt="testimonial Icon">
                            </div>
                            <div class="overlay">
                                <img src="<?= Yii::$app->homeUrl ?>assets/images/Color_Overlay.png" width="195" height="204" loading="lazy"
                                    class="lazy" alt="icon Color Overlay">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
           
                <?=
            $dataProvider->totalcount > 0 ? ListView::widget([
                           
                        'dataProvider' => $dataProvider,
                        'itemView' => 'viewtestimonial',
                        'summary' => false,
                        'options' => [
                            'tag' => 'div',
                            'class' => 'common_area'
                        ],
                        'itemOptions' => [
                            'tag' => 'div',
                            'class' => 'item',
                            'data-aos'=>'fade-up'
                        ],
                        
                    ]) : $this->render('noitems');
            ?>
                
            
          


            <div class="career_bx" data-aos="fade-up">
                <div class="d_flx">
                    <div class="lft">
                        <div class="text">
                            Looking to kickstart for your career?
                        </div>
                    </div>
                    <div class="rgt">
                        <a href="<?=Url::toRoute(['site/contact']);?>" class="enq_btn hoveranim">
                            <span>
                                ENQUIRE NOW
                            </span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- FANCYBOX -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"
        integrity="sha512-uURl+ZXMBrF4AwGaWmEetzrd+J5/8NRkWAvJx5sbPSSuOb0bZLqf+tOzniObO00BjHa/dD7gub9oCGMLPQHtQA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css"
        integrity="sha512-H9jrZiiopUdsLpg94A333EfumgUBpO9MdbxStdeITo+KEIMaNfHNvwyjjDJb+ERPaRS6DpyRlKbvPUasNItRyw=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

</div>
<script>
var currentPage= '<?=$currentPage;?>';
        $(document).ready(function() {
            // Remove the div with id 'myDiv' on page load
            $('.summary').remove();
           
        
        
        if (currentPage > 1) { // Assuming first page is data-page = 0
           
            $('.testi_bx ').hide();
        } else {
            $('.testi_bx ').show();
        }
        });
    </script>

