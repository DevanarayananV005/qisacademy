<?php
/* @var $this yii\web\View */

use yii\helpers\Url;


$this->title = 'Best Software Training Institute in Kerala | QIS Academy';
if (isset($meta_tags->meta_title) && $meta_tags->meta_title != '') {
    $this->title = $meta_tags->meta_title;
} else {
    $this->title = 'Best Software Training Institute in Kerala | QIS Academy';
}
?>
<div id="pageWrapper" class="homePage">
    <section class="Section1 " id="MainSlider">
        <div class="shape1">
            <img src="<?= Yii::$app->homeUrl ?>assets/images/shape2.png" alt="Home Page Banner">
        </div>
        <!--<div class="shape2">-->
        <!--    <img src="<?= Yii::$app->homeUrl ?>assets/images/shape3.png" alt="">-->
        <!--</div>-->
        <div class="shape13">
            <img src="<?= Yii::$app->homeUrl ?>assets/images/plx.png" alt="Home Page">
        </div>
        <div class="container">
            <div class="shape4">
                <img src="<?= Yii::$app->homeUrl ?>assets/images/dots.png" alt="Home Page Banner Image">
            </div>
            <div class="square"></div>
            <div class="square1"></div>
            <div class="square2"></div>
            <div class="square3"></div>
            <div class="square4"></div>
            <div class="square5"></div>
            <div class="square6"></div>
            <div class="square7"></div>
            <div class="circle"></div>
            <div id="myCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php 
                    $i=0;
                    foreach($slider as $value)
                    { 
                        $i++;
                        ?>
                    <div class="carousel-item <?php if($i==1){ ?> active <?php } ?>" data-bs-interval="5000">
                        <div class="CarouselCntnt">
                            <div class="row">
                                <div class="col-sm-6 leftSec">
                                    <?php echo "<h{$i} class=\"subT\">{$value->title}</h{$i}>"; ?>
                                    <div class="MainTitle">
                                       <?=$value->sub_title?>
                                    </div>
                                    <?php 
                                    if(!empty($value->get_quote_link))
                                    { ?>
                                    <a href="<?=$value->get_quote_link?>" class="readMore hoveranim" target="_blank"><span><?=$value->button_title?></span></a>
                                    <?php } ?>
                                </div>
                                <div class=" col-sm-6">
                                    <div class="imgBox">
                                        <img src="<?= Yii::$app->homeUrl ?>images/sliderimage/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" alt="<?= $value->image_alt ?>" width="450" loading="lazy" fetchpriority="high">
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                   

                </div>

                <div class=" carousel-indicators">
                    <?php
                    $j = 0;
                    $x = 0;
                    foreach($slider as $value)
                    {
                        
                        $j++;
                         ?>
                    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="<?=$x;?>" <?php if($j==1){ ?>class="active" <?php } ?>
                        aria-current="true" aria-label="Slide <?=$x +1;?>"></button>
                        <?php
                        $x++;
                    } ?>
                    <!-- <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2"
                        aria-label="Slide 3"></button> -->

                </div>
            </div>
        </div>
    </section>

    <section id="courses">
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle"><?=$subtitle->our_course_title?></div>
                <div class="subT"><?=$subtitle->cources_subtitle?></div>
            </div>
            <div class="row">
               <?php 
               foreach($cources as $value)
               { ?>
                <div class="col-xl-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="courseCard">
                        <div class="topSec">
                            <div class="icon">
                            <img src="<?= Yii::$app->homeUrl ?>images/cources/icon<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->icon ?>" alt="<?=$value->icon_image_alt?>">


                            </div>
                            <div class="title"><?=$value->title?></div>

                        </div>
                        <div class="bottomSec">
                            <div class="contentBox">
                                <div class="subT">
                                <?=$value->description?>
                                </div>
                            </div>
                            <div class="imgBox">
                                <img src="<?= Yii::$app->homeUrl ?>images/cources/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" alt="<?=$value->main_image_alt?>" data-src="<?= Yii::$app->homeUrl ?>images/cources/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" loading="lazy"
                                    class="lazy">
                            </div>
                            <div class="detailSec">
                                <div class="innerBox">
                                    <ul>
                                    
                                       <?php
                                       foreach (explode(',', $value->home_page_hover_points) as $val) { ?>
                                        <li>
                                            <a href="#!"><?=$val?></a>
                                        </li>
                                        
                                     <?php  } ?>
                                    </ul>
                                    <a href="<?=Url::toRoute(['site/course-detail', 'id' => $value->canonical_name]);?>" class="hoveranim learmore"><span>LEARN MORE</span></a>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
              <?php } ?>
               
            </div>
        </div>
    </section>

    <section id="best">
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle white"><?=$about->main_title1?> </div>
                <div class="subT"><?=$about->subtitle3?></div>
            </div>
            <div class="row">
                <div class="col-lg-6 " data-aos="fade-up">
                    <div class="leftSec">
                        <div class="imgBox">
                            <img src="<?= Yii::$app->homeUrl ?>images/about/image2<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $about->id) ?>.<?= $about->image2 ?>" data-src="<?= Yii::$app->homeUrl ?>images/about/image2<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $about->id) ?>.<?= $about->image2 ?>" loading="lazy" class="lazy"
                                alt="<?=$about->image_alt2?>">
                        </div>
                        <div class="yearBox">
                            <div class="year" data-count="<?=$about->title4_count?>">0</div>
                            <div class="caption"><?=$about->title4?></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 rtSec" data-aos="fade-up">
                    <div class="serviceBox">
                        <ul>
                            <?php 
                            foreach($features as $value)
                            { ?>
                        <li data-aos="fade-up">
                                <a href="#!">
                                    <div class="leftSec">
                                        <div class="icon">
                                            <img src="<?= Yii::$app->homeUrl ?>images/features/icon<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->icon ?>" data-src="<?= Yii::$app->homeUrl ?>images/features/icon<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->icon ?>" alt="<?= $value->icon_alt ?>">
                                           

                                        </div>
                                    </div>
                                    <div class="info">
                                        <div class="mainTxt"><?=$value->titl?></div>
                                        <div class="subT"><?=$value->sub_title?></div>
                                    </div>
                                </a>
                            </li>
                            <?php } ?>
                        </ul>

                    </div>
                    <div class="countSec">
                        <div class="item">
                            <div class="mainTxt"><span data-count="<?=$about->title1_count?>">0</span>+</div>
                            <div class="subT"><?=$about->title1?></div>
                        </div>
                        <div class="item">
                            <div class="mainTxt"><span data-count="<?=$about->title2_count?>">0</span>+</div>
                            <div class="subT"><?=$about->title2?></div>
                        </div>
                        <div class="item">
                            <div class="mainTxt"><span data-count="<?=$about->title3_count?>">0</span>+</div>
                            <div class="subT"><?=$about->title3?></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <section id="projects">
        <div class="custom_container">
            <div class="mainRow">
                <div class="leftBox">
                    <div class="animBx">
                        <div class="square"></div>
                        <div class="square1"></div>
                        <div class="square2"></div>
                    </div>
                    <div class="animBx1">
                        <div class="square"></div>
                        <div class="square1"></div>
                        <div class="square2"></div>
                    </div>
                    <div class="leftSec">
                        <div class="mainHead" data-aos="fade-up">
                            <div class="mainTitle"><?=$project->title?></div>
                        </div>
                        <span data-aos="fade-up"><?=$project->description?> </span>
                        <a href="<?=Url::toRoute(['site/project-and-internship']);?>" data-aos="fade-up" class="hoveranim more"><span>Learn more</span></a>

                    </div>
                </div>
                <div class="ritBox ">
                    <div class="imgBox  ">
                        <img src="<?= Yii::$app->homeUrl ?>images/about-pro-and-internship/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $project->id) ?>.<?= $project->image ?>" loading="lazy" class="lazy " data-src="<?= Yii::$app->homeUrl ?>images/about-pro-and-internship/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $project->id) ?>.<?= $project->image ?>"
                            alt="<?= $project->image_alt ?>">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="testimonial">
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle">Our Testimonials</div>
                <div class="subT"><?=$subtitle->testimonial_sub_title?></div>
            </div>
            <div class="testimonialSlider owl-carousel">
                <?php 
                foreach($testimonials as $value)
                { ?>
                <div class="item" data-aos="fade-up" data-aos-delay="200">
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
                            <?=$value->description?>
                        </div>

                    </div>
                </div>
                <?php } ?>

            </div>
        </div>
    </section>


       <section id="liveInstructor">
        <!-- <div class="bannerBg">
            <img src="assets/images/backbg.png" alt="" class="lazy" loading="lazy" data-src="assets/images/backbg.png">
        </div> -->

        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle"><?=$lilo->main_title?></div>
                <div class="subT"><?=$lilo->main_subtitle?> </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="contenTBox">
                        <div class="item" data-aos="fade-up" data-aos-delay="100">
                            <div class="icon">
                               
                                <img src="<?= Yii::$app->homeUrl ?>images/lilo_images/icon1<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $lilo->id) ?>.<?= $lilo->icon1 ?>" alt="<?=$lilo->icon1_alt?>">
                            </div>
                            <div class="info">
                                <div class="mainTxt"><?=$lilo->title1?> </div>
                                <p><?=$lilo->subtitle1?>
                                </p>
                            </div>
                        </div>
                        <div class="item" data-aos="fade-up" data-aos-delay="200">
                            <div class="icon">
                               
                                <img src="<?= Yii::$app->homeUrl ?>images/lilo_images/icon2<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $lilo->id) ?>.<?= $lilo->icon2 ?>" alt="<?=$lilo->icon2_alt?>">
                            </div>
                            <div class="info">
                               <div class="mainTxt"><?=$lilo->title2?> </div>
                                <p><?=$lilo->subtitle2?>
                                </p>
                            </div>
                        </div>
                        <div class="item" data-aos="fade-up" data-aos-delay="300">
                            <div class="icon">
                               
                                <img src="<?= Yii::$app->homeUrl ?>images/lilo_images/icon3<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $lilo->id) ?>.<?= $lilo->icon3 ?>" alt="<?=$lilo->icon3_alt?>">
                            </div>
                            <div class="info">
                                <div class="mainTxt"><?=$lilo->title3?> </div>
                                <p><?=$lilo->subtitle3?>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ritBx">
                        <img src="<?= Yii::$app->homeUrl ?>images/lilo_images/main_image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $lilo->id) ?>.<?= $lilo->main_image ?>" alt="<?= $lilo->main_image_alt ?>">
                    </div>
                </div>
            </div>
        </div>
       

    </section>


    <section id="faq">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 leftSec">
                    <div class="quoteSec">
                        <img src="<?= Yii::$app->homeUrl ?>images/faq_images/faq_image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $subtitle->id) ?>.<?= $subtitle->faq_image ?>" class="lady lazy" loading="lazy" data-aos="fade-right"
                            data-aos-delay="600" data-aos-duration="1500" data-src="<?= Yii::$app->homeUrl ?>assets/images/lady.png" alt="<?= $subtitle->faq_image_alt ?>">
                        <img src="<?= Yii::$app->homeUrl ?>assets/images/quote.png" class="lazy quote" loading="lazy" data-aos="zoom-in"
                            data-aos-delay="500" data-aos-duration="1000" data-src="<?= Yii::$app->homeUrl ?>assets/images/lady.png" alt="<?= $subtitle->faq_image_alt ?>">
                    </div>
                </div>
                <div class="col-lg-6 rtSec">
                    <div class="mainHead">
                        <div class="mainTitle">
                            Faq
                        </div>
                    </div>
                    <div class="accordion" id="accordFaq">
                        <?php
                        $i = 0;
                        foreach($faq as $value)
                        {
                            $i++;
                            ?>
                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="100">
                            <div class="accordion-header" id="heading<?=$value->id?>">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?=$value->id?>" aria-expanded="true" aria-controls="collapse<?=$value->id?>">
                                    <?=$value->question?>
                                </button>
                            </div>
                            <div id="collapse<?=$value->id?>" class="accordion-collapse collapse <?php if($i==1): ?> show <?php endif?>" aria-labelledby="heading<?=$value->id?>"
                                data-bs-parent="#accordFaq">
                                <div class="accordion-body">
                                    <p> <?=$value->answer?></p>
                                </div>
                            </div>
                        </div>
                       <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- TOUCH_SWIPE -->

    <script type="text/javascript"
        src="//cdnjs.cloudflare.com/ajax/libs/jquery.touchswipe/1.6.19/jquery.touchSwipe.min.js">
    </script>

    <!-- SCROLL_MAGIC -->

    <script src="//cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.8/ScrollMagic.min.js"
        integrity="sha512-8E3KZoPoZCD+1dgfqhPbejQBnQfBXe8FuwL4z/c8sTrgeDMFEnoyTlH3obB4/fV+6Sg0a0XF+L/6xS4Xx1fUEg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- OWL-->

    <link rel="stylesheet" type="text/css"
        href="//cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
    </script>

    <!-- JARALLAX -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jarallax/2.0.3/jarallax.min.css"
        integrity="sha512-djZM2MOGEKiRnvoeu99OJUvkbkosoy1yIhQ+t6cONb90qjtQ8hxuoCxKK5k5eSvlWqb4887+ld9J82nzlwiqYQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jarallax/2.0.3/jarallax.min.js"
        integrity="sha512-bb6SckWHWfSVlF459oTkPxiprNFEv5nmXvyHSBAH00eG799zXU8w3iM2i7878FHuZsAPZEUjwQqlWM9QKz5DAQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>



    <script>
    // slider
    $(".carousel").swipe({
        swipe: function(event, direction, distance, duration, fingerCount, fingerData) {
            if (direction == 'left') $(this).carousel('next');
            if (direction == 'right') $(this).carousel('prev');
        },
        allowPageScroll: "vertical"
    });



    $(document).ready(function() {
        var controller = new ScrollMagic.Controller();

        var scene = new ScrollMagic.Scene({
            triggerElement: '#best .countSec',
            triggerHook: 0.9
        })
        var scene = new ScrollMagic.Scene({
                triggerElement: '#best .yearBox',
                triggerHook: 0.9
            })
            .setClassToggle('#best .countSec', 'isVisible')
            .on("enter", function() {
                $('.mainTxt span').each(function() {
                    var $this = $(this),
                        countTo = $this.attr('data-count');

                    $({
                        countNum: $this.text()
                    }).animate({
                        countNum: countTo
                    }, {

                        duration: 2000,
                        easing: 'linear',
                        step: function() {
                            $this.text(Math.floor(this.countNum));
                        },
                        complete: function() {
                            $this.text((this.countNum))
                        }

                    });

                });
            })
            .setClassToggle('#best .yearBox', 'isVisible')
            .on("enter", function() {
                $('.year').each(function() {
                    var $this = $(this),
                        countTo = $this.attr('data-count');

                    $({
                        countNum: $this.text()
                    }).animate({
                        countNum: countTo
                    }, {

                        duration: 2000,
                        easing: 'linear',
                        step: function() {
                            $this.text(Math.floor(this.countNum));
                        },
                        complete: function() {
                            $this.text((this.countNum))
                        }

                    });

                });
            })
            .on("leave", function() {
                $('.mainTxt span').each(function() {
                    $(this).text(0);
                });
                $('.year').each(function() {
                    $(this).text(0);
                });
            })
            .reverse(true)
            .addTo(controller);



    });


    // testimonailslider 

    $('.testimonialSlider').owlCarousel({
        loop: true,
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
    $(window).on('load', function() {
        setTimeout(function() {
            $('#anouncementmodal').modal('show');
        }, 2000);
    });
    </script>


</div>
