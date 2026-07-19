

<?php
/* @var $this yii\web\View */

use yii\helpers\Url;


if (isset($meta_tags->meta_title) && $meta_tags->meta_title != '') {
    $this->title = $meta_tags->meta_title;
} else {
    $this->title = Yii::$app->params['project_name'];
}
?>
<style>
img.lazyThrottle {
    opacity: 0;
    transition: opacity 0.4s ease;
}
img.lazyThrottle.loaded {
    opacity: 1;
}
</style>
<div id="pageWrapper" class="placementPage">
<section id="PageBanner" class="Hght">

<div class="container">
    <div class="square"></div>
    <div class="square1"></div>
    <div class="square2"></div>

    <div class="bgShape bnr">
        <div class="itemWrap">
            <div class="elementSquare lg"></div>
            <div class="elementSquare sm"></div>
            <div class="elementSquare sm child1"></div>
        </div>
    </div>

    <div class="circle1">
        <img src="<?= Yii::$app->homeUrl ?>assets/images/circle.png" alt="Placement Support Circle Image">
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="BannerContent">
                <h1 class="MainTitle"><?=$banner->page_name?></h1>
                <div class="subT"><?=$banner->caption?> </div>
                  <a href="<?=Url::toRoute(['site/testimonials']);?>" class="readMore hoveranim"><span>view more videos</span></a>
            </div>
        </div>
        
        <div class="col-md-6 leftSec">
            <div class="shape3">
                <img src="<?= Yii::$app->homeUrl ?>assets/images/wave.png" alt="Placement Support Wave Image">
            </div>
            <div class="imgBox">
                <span class="bgGra"></span>
                <img src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" loading="lazy" class="lazy"  decoding="async"
                    data-src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" alt="<?= $banner->image_alt ?>">
                <div class="ico">
                    <img src="<?= Yii::$app->homeUrl ?>assets/images/bg-logo.png" alt="Placement Support Logo Image">
                </div>
            </div>
        </div>
      

    </div>
</div>
</section>
    <section id="process">
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle">Our Placement Process </div>
            </div>
            <div class="animBx">
                <div class="square"></div>
                <div class="square1"></div>
                <div class="square2"></div>
            </div>
            <div class="processWrap" data-aos="fade-up">
                <div class="start">
                    <div class="startBox">YOU</div>
                </div>
                <div class="itemBox">
                    <div class="topLine"></div>
                    <div class="bottomLine"></div>
                    <div class="leftLine"></div>
                    <div class="rightLine"></div>
                    <div class="flxBox">
                        <?php 
                        foreach($process as $value)
                        { ?>
                        <div class="item">
                            <div class="processBox">
                                <div class="line"></div>
                                <div class="shadowBx">
                                    <img src="assets/images/shadow.png" alt="Placement Support Shadow Image">
                                </div>
                                <div class="leftSec">
                                    <div class="step">
                                        <div class="Txt">Step<br><span><?=$value->steps?></span></div>
                                    </div>
                                </div>
                                <div class="ritsec">
                                    <div class="icon">
                                       
                                        <img src="<?= Yii::$app->homeUrl ?>images/placement-process/icon<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->icon ?>" alt="<?= $value->image_alt ?>">
                                    </div>
                                    <div class="mainTxt"><?=$value->title?></div>
                                    <div class="subT"><?=$value->description?></div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                      
                    </div>
                </div>
                <div class="end">
                    <div class="EndBox">Your Dream Job</div>
                </div>
            </div>
        </div>
    </section>
    <section id="stories">
        <div class="circles"></div>
        <div class="dot"></div>
        <div class="shape3">
            <img src="<?= Yii::$app->homeUrl ?>assets/images/pattern.png" alt="Placement Support Pattern Image">
        </div>
        <div class="dot2">
            <img src="<?= Yii::$app->homeUrl ?>assets/images/dots.png" alt="Placement Support Dots Image">
        </div>
        <div class="circle11">
            <img src="<?= Yii::$app->homeUrl ?>assets/images/circle.png" alt="Placement Support Circle Images">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-6 lftsec">
                    <div class="mainHead" data-aos="fade-up">
                        <div class="mainTitle">
                           <?=$success->title?>
                        </div>
                    </div>
                    <span data-aos="fade-up"><?=$success->description?></span>
                </div>
                <div class="col-md-6 rtsec" data-aos="fade-up">
                    <div class="animBx">
                        <div class="square"></div>
                        <div class="square1"></div>
                        <div class="square2"></div>
                    </div>
                    <a href="<?= Yii::$app->homeUrl ?>images/success-stories/video<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $success->id) ?>.<?= $success->video ?>" class="videoBox" data-fancybox="review">
                        <div class="imgBox">
                            <span class="bgGra"></span>
                            <img src="<?= Yii::$app->homeUrl ?>images/success-stories/thump_image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $success->id) ?>.<?= $success->thump_image ?>" loading="lazy" class="lazy"
                                data-src="<?= Yii::$app->homeUrl ?>images/success-stories/thump_image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $success->id) ?>.<?= $success->thump_image ?>" alt="<?= $success->image_alt ?>">
                        </div>
                        <div class="logoBox">
                            <img src="<?= Yii::$app->homeUrl ?>assets/images/bg-logo.png" alt="Placement Support BG Logo Image">
                        </div>
                        <div class="plyBtn">
                            <div class="icon">
                                <svg viewBox="0 0 147.6 163.9">
                                    <g>
                                        <path
                                            d="M26.7,3.6C12-4.9,0,2.1,0,19.1v125.6c0,17,12,24,26.8,15.5l109.8-63c14.8-8.5,14.8-22.2,0-30.7L26.7,3.6z" />
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </a>
                    <div class="shape3">
                        <img src="<?= Yii::$app->homeUrl ?>assets/images/pattern.png" alt="Placement Support Pattern">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="team">
        <div class="bgIm">
            <img src="<?= Yii::$app->homeUrl ?>assets/images/vcxz.png" alt="Placement Support Page">
        </div>
        <div class="container">
            <div class="flxBox">
                <?php
                foreach($placedstudents as $value)
                { ?>
                <div class="item" data-aos="fade-up" data-aos-delay="100">
                    <div class="teamBox">
                        <div class="imgBox">
                            <img data-src="<?= Yii::$app->homeUrl ?>images/placed-students/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" 
                                 src="<?= Yii::$app->homeUrl ?>assets/images/placeholder.jpg"
                                 alt="<?= $value->image_alt ?>" 
                                 class="lazyThrottle"
                                 decoding="async">
                        </div>
                        <div class="info">
                            <div class="name"><?=$value->name?></div>
                            <div class="post"><?=$value->post?></div>
                            <div class="partnerBox">
                                <?php 
                                $logo = \common\models\Companies::findOne($value->company_logo); ?>
                                <img data-src="<?= Yii::$app->homeUrl ?>images/company/logo<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $logo->id) ?>.<?= $logo->logo ?>" 
                                     src="<?= Yii::$app->homeUrl ?>assets/images/placeholder.jpg"
                                     alt="<?= $logo->company_name ?>" 
                                     class="lazyThrottle"
                                     decoding="async">
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
               
            </div>
        </div>
    </section>
    <section id="works">
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle">Our students working on</div>
            </div>
            <div class="workSlider owl-carousel" data-aos="fade-up" data-aos-delay="100">
                <?php 
                foreach($companies as $value)
                { ?>
                <div class="item">
                    <div class="logoBox">
                        <img src="<?= Yii::$app->homeUrl ?>images/company/logo<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->logo ?>" alt="<?= $value->company_name ?>">
                    </div>
                </div>
                <?php } ?>
               
            </div>
        </div>
    </section>
    <section id="testimonial">
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle">Our Testimonials</div>
                <div class="subT"><?=$subtitles->testimonial_sub_title?></div>
            </div>
            <div class="testimonialSlider owl-carousel" data-aos="fade-up" data-aos-delay="100">
                <?php 
                foreach($testimonials as $value)
                { ?>
                <div class="item">
                    <div class="testimonialCard">
                        <div class="avatar">
                            <img src="<?= Yii::$app->homeUrl ?>images/testimonials/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" alt="<?= $value->image_alt ?>">
                        </div>
                        <div class="name"><?=$value->name?></div>
                        <div class="post"><?=$value->sub_title?></div>
                        <div class="quote">
                            <svg viewBox="0 0 379.7 290.1">
                                <path d="M34.1,266.7C12.8,243.2,0,217.6,0,174.9C0,100.3,53.3,34.1,128,0l19.2,27.7c-70.4,38.4-85.3,87.5-89.6,119.5
                                c10.7-6.4,25.6-8.5,40.5-6.4c38.4,4.3,68.3,34.1,68.3,74.7c0,19.2-8.5,38.4-21.3,53.3c-14.9,14.9-32,21.3-53.3,21.3
                                C68.3,290.1,46.9,279.5,34.1,266.7L34.1,266.7z M247.5,266.7c-21.3-23.5-34.1-49.1-34.1-91.7c0-74.7,53.3-140.8,128-174.9l19.2,27.7
                                c-70.4,38.4-85.3,87.5-89.6,119.5c10.7-6.4,25.6-8.5,40.5-6.4c38.4,4.3,68.3,34.1,68.3,74.7c0,19.2-8.5,38.4-21.3,53.3
                                c-12.8,14.9-32,21.3-53.3,21.3C281.6,290.1,260.3,279.5,247.5,266.7L247.5,266.7z" />
                            </svg>
                        </div>
                        <div class="desc">
                            <?php echo strip_tags($value->description, '<p>')?>
                        </div>

                    </div>
                </div>
                <?php } ?>
               


            </div>
        </div>
    </section>
    <!-- OWL-->

    <link rel="stylesheet" type="text/css"
        href="//cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
    </script>


    <!-- FANCYBOX-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css"
        integrity="sha512-H9jrZiiopUdsLpg94A333EfumgUBpO9MdbxStdeITo+KEIMaNfHNvwyjjDJb+ERPaRS6DpyRlKbvPUasNItRyw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"
        integrity="sha512-uURl+ZXMBrF4AwGaWmEetzrd+J5/8NRkWAvJx5sbPSSuOb0bZLqf+tOzniObO00BjHa/dD7gub9oCGMLPQHtQA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
    // testimonailslider 

    $('.testimonialSlider').owlCarousel({
        // loop: true,
        rewind: false,
        autoplay: true,
        smartSpeed: 500,
        autoplayTimeout: 3500,
        autoplayHoverPause: true,
        responsiveClass: true,
        nav: false,
        dots: true,
        items: 1,
        margin: 50,
        dotsEach: 3,
        stagePadding: 20,
        responsive: {
            468: {
                items: 1.2,
                margin: 70,
            },
            568: {
                items: 2,
                margin: 80,
            },
            992: {
                items: 2.5,
                margin: 80,
            },
            1200: {
                items: 3,
                margin: 113,
            }
        }
    });
    // workSlider 

    $('.workSlider').owlCarousel({
        loop: true,
        rewind: false,
        autoplay: true,
        smartSpeed: 500,
        autoplayTimeout: 3500,
        autoplayHoverPause: true,
        responsiveClass: true,
        nav: false,
        dots: false,
        items: 3,
        margin: 10,
        dotsEach: 3,
        responsive: {
            468: {
                items: 4,
                margin: 20,
            },
            568: {
                items: 5,
                margin: 30,
            },
            992: {
                items: 6,
                margin: 40,
            },
            1351: {
                items: 7,
                margin: 80,
            }
        }
    });


    $(function() {
        var lis_count = $('#process .flxBox .item').length;
        var active_li_index = -1;

        setInterval(function() {
            if ($('#process .flxBox .item.active').index() == lis_count - 1)
                active_li_index = -1;

            else
                active_li_index++;
            $('#process .flxBox .item').eq(active_li_index).addClass('active');

            if (active_li_index != lis_count) {
                $('#process .flxBox.item').eq(active_li_index).addClass('active');
            } else {
                $('#process .flxBox .item.active').removeClass('active');
                active_li_index = -1;
            }
        }, 2000);


    })
    </script>
    <script>
    (function () {
        var CONCURRENCY = 4; // only 4 images load at a time
        var active = 0;
        var queue = [];
    
        function loadNext() {
            while (active < CONCURRENCY && queue.length > 0) {
                (function (img) {
                    active++;
                    var src = img.getAttribute('data-src');
    
                    var tempImg = new Image();
    
                    tempImg.onload = function () {
                        img.src = src;
                        img.classList.add('loaded');
                        active--;
                        loadNext();
                    };
    
                    tempImg.onerror = function () {
                        // Retry after 3 seconds on 429 error
                        setTimeout(function () {
                            var retrySrc = src + '?retry=' + Date.now();
                            img.src = retrySrc;
                        }, 3000);
                        active--;
                        loadNext();
                    };
    
                    tempImg.src = src;
                })(queue.shift());
            }
        }
    
        function init() {
            // Select ALL images with class lazyThrottle
            var imgs = document.querySelectorAll('img.lazyThrottle');
            imgs.forEach(function (img) {
                queue.push(img);
            });
    
            console.log('Throttle queue:', queue.length, 'images'); // remove after testing
            loadNext();
        }
    
        // Run after page is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
    </script>
</div>
