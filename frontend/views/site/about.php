
<?php
/* @var $this yii\web\View */

use yii\helpers\Url;


if (isset($meta_tags->meta_title) && $meta_tags->meta_title != '') {
    $this->title = $meta_tags->meta_title;
} else {
    $this->title = Yii::$app->params['project_name'];
}
?>
<div id="pageWrapper" class="aboutPage">
    <div class="cbgIcon">
        <img src="<?= Yii::$app->homeUrl ?>assets/images/kkk.png" alt="">
    </div>
    <section id="about" data-jarallax data-type="scroll" class="jarallax">
        <img src="<?= Yii::$app->homeUrl ?>images/about/image1<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $about->id) ?>.<?= $about->image1 ?>" data-src="<?= Yii::$app->homeUrl ?>images/about/image1<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $about->id) ?>.<?= $about->image1 ?>" class="lazy jarallax-img" loading="lazy" data-src="<?= Yii::$app->homeUrl ?>images/about/image1<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $about->id) ?>.<?= $about->image1 ?>"
            alt="<?= $about->image_alt ?>">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="aboutBox">
                        <div class="mainHead ">
                            <h1 class="mainTitle white"><?=$about->heading1?> </h1>
                        </div>
                        <div class="contentSec">
                            <ul>
                              <?=strip_tags($about->specialise_points, "<li>")?>
                            </ul>
                        </div>
                        <div class="callBtn">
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
                            <div class="info">
                                <div class="subT"><?=$about->phone_title?></div>
                                <a href="tel:<?=$info->phone3?>"><?=$info->phone3?></a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-md-6">
                    <div class="aboutBox">
                        <div class="mainHead ">
                            <div class="mainTitle white"><?=$about->heading2?> </div>
                        </div>
                        <div class="subT"><?=$about->heading2_subtitle?></div>
                        <ul>
                            <?=strip_tags($about->join_qis_points, "<li>")?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="details">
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
        <div class="container">
            <div class="mainHead center" data-aos="fade-up">
                <div class="mainTitle"> ABOUT US </div>
                <div class="subT"><?=$about->sub_title1?> </div>
            </div>
            <span data-aos="fade-up"><?=$about->description?>
            </span>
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
                    <div class="leftSec" data-aos="fade-up">
                        <div class="imgBox">
                            <img src="<?= Yii::$app->homeUrl ?>images/about/image2<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $about->id) ?>.<?= $about->image2 ?>" data-src="<?= Yii::$app->homeUrl ?>images/about/image2<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $about->id) ?>.<?= $about->image2 ?>" loading="lazy" class="lazy"
                                alt="<?= $about->image_alt2 ?>">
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
                                            <img src="<?= Yii::$app->homeUrl ?>images/features/icon<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->icon ?>" data-src="<?= Yii::$app->homeUrl ?>images/features/icon<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->icon ?>" alt="<?=$value->titl?>">
                                           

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
    <section id="training">
        <div class="animBx">
            <div class="square"></div>
            <div class="square1"></div>
            <div class="square2"></div>
        </div>
        <div class="animBx1">
            <div class="square"></div>
            <div class="square2"></div>
        </div>
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle">
                    <?=$about->main_title2?>
                </div>
                <div class="subT"><?=$about->sub_title3?></div>
            </div>
            <div class="row">
               <?php 
               foreach($training as $value)
               { ?>
            <div class="col-lg-3 col-sm-6" data-aos="fade-up">
                    <a href="#!" class="trainingCard">
                        <div class="imgBox">
                            <img src="<?= Yii::$app->homeUrl ?>images/training-methodology/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" data-src="<?= Yii::$app->homeUrl ?>images/training-methodology/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" alt="<?=$value->title?>">
                        </div>
                        <div class="contentBox">
                            <div class="icon">
                                
                                <img src="<?= Yii::$app->homeUrl ?>images/training-methodology/icon<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->icon ?>" alt="<?=$value->title?>">
                            </div>
                            <div class="subT">
                              <?=$value->title?>
                            </div>
                            <?=$value->description?>
                        </div>
                    </a>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>


    <!-- JARALLAX -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jarallax/2.0.3/jarallax.min.css"
        integrity="sha512-djZM2MOGEKiRnvoeu99OJUvkbkosoy1yIhQ+t6cONb90qjtQ8hxuoCxKK5k5eSvlWqb4887+ld9J82nzlwiqYQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jarallax/2.0.3/jarallax.min.js"
        integrity="sha512-bb6SckWHWfSVlF459oTkPxiprNFEv5nmXvyHSBAH00eG799zXU8w3iM2i7878FHuZsAPZEUjwQqlWM9QKz5DAQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <!-- SCROLL_MAGIC -->

    <script src="//cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.8/ScrollMagic.min.js"
        integrity="sha512-8E3KZoPoZCD+1dgfqhPbejQBnQfBXe8FuwL4z/c8sTrgeDMFEnoyTlH3obB4/fV+6Sg0a0XF+L/6xS4Xx1fUEg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
    $(document).ready(function() {
        var controller = new ScrollMagic.Controller();

        var scene = new ScrollMagic.Scene({
                triggerElement: '#best .countSec',
                triggerHook: 0.9
            })
            .setClassToggle('#best .countSec', 'isVisible')
            .on("enter", function() {
                $('.mainTxt span, .year').each(function() {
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
                $('.mainTxt span, .year').each(function() {
                    $(this).text(0);
                });
            })
            .reverse(true)
            .addTo(controller);
    });
    </script>
</div>
