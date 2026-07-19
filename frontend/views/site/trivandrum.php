<style>
    #PageBanner .row .leftSec::before {
        display: none !important;
    }

    #expertiseBttm .flxBox .item .courseFullCard .lft .bImg::after {
        display: none !important;

    }

    #courseList {
        font-size: 18px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .tab-pane h5 {
        position: relative;
        display: inline-block;
        margin-bottom: 15px;
    }

    .tab-pane h5::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -5px;
        width: 100px;
        height: 3px;
        background-color: orange;
        border-radius: 2px;
    }


    #courseList .list-group-item {
        padding: 15px 20px;
        border: none;
        border-radius: 0;
        transition: background 0.3s ease;
        border-bottom: 1px solid #ddd;
        /* Adds the HR-like line */
    }

    #courseList .list-group-item:first-child {
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    #courseList .list-group-item:last-child {
        border-bottom-left-radius: 12px;
        border-bottom-right-radius: 12px;
    }

    #courseList .list-group-item.active {
        background-color: #5762e2;
        color: #fff;
        font-weight: 600;
    }


    .courseTab {
        list-style: disc;
        padding-left: 20px;
        margin-top: 15px;
    }

    .courseTab li {
        margin-bottom: 19px;
    }

    .course-tab-content {
        padding-left: 70px !important;
        padding-top: 85px !important;
    }





    .contactLocation .contactCard {
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
        min-height: 180px;
        border: 1px solid #7B5DFF;
        /* Violet border */
    }

    .contactLocation .contactCard h5 {
        font-weight: 600;
        margin-bottom: 10px;
        color: #5762e2;
    }

    .contactLocation .contactCard p {
        margin-bottom: 0;
    }

    .contactLocation .mapWrapper iframe {
        width: 100%;
        height: 400px;
        border-radius: 12px;
    }

    #expertiseBttm .mapWrapper iframe {
        width: 100%;
        height: 100%;
        min-height: 400px;
        border-radius: 12px;
    }

    @media (max-width: 767.98px) {
        .contactLocation .contactCard {
            min-height: auto;
        }
    }


    .no-nav .owl-nav {
        display: none !important;
    }

    @media (max-width: 767.98px) {
        #courseList {
            font-size: 13px;
            margin-bottom: -22px;
        }

        .course-tab-content {
            padding-left: 15px !important;
            padding-top: 20px !important;
        }

        .course-tab-content h3 {
            font-size: 20px;
        }

        .courseTab {
            padding-left: 18px;
        }

        .courseTab li {
            margin-bottom: 12px;
            font-size: 15px;
        }

        /* Stack list and content vertically */
        #courseList,
        .course-tab-content {
            width: 100%;
        }

        .row.course-tab-layout {
            flex-direction: column;
        }
    }


    @media only screen and (max-width: 576px) {

        .coursesPage #PageBanner .imgBox,
        .coursesDetailPage #PageBanner .imgBox {
            display: block !important;
            /* force it to show */
        }

        #PageBanner .row .leftSec {

            padding: 0px 11px 43px 18px;
            display: block !important;
        }



    }
</style>


<?php
$this->title = 'Study in Trivandrum | QIS Academy';
$this->registerMetaTag(['name' => 'description', 'content' => 'Join our professional courses in Trivandrum. Explore programs in Data Science, Full Stack, and more.']);
?>
<?php

use yii\helpers\Url;
use yii\helpers\Html;

?>





<div id="pageWrapper" class="coursesPage placementPage careerPage">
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

            <div class="row">
                <div class="col-md-6">
                    <div class="BannerContent">
                        <h1 class="MainTitle"><?= $banner->page_name ?></h1>
                        <div class="subT"><?= $banner->caption ?> </div>
                        <a href="#" class="readMore hoveranim open-course-modal" data-bs-toggle="modal" data-bs-target="#courseEnquiryModal"><span>ENROLL NOW</span></a>


                    </div>
                </div>
                <div class="col-md-6 leftSec">

                    <div class="imgBox">
                        <!-- <img src="<?= Yii::$app->homeUrl ?>assets/images/kochi.jpg" alt="Banner Image" loading="lazy" class="lazy"> -->

                        <img src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" loading="lazy" class="lazy"
                            data-src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" alt="<?= $banner->image_alt ?>">

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="courses">
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle">Overview</div>
                <p class="subT" style="text-align: justify;"><?= $location->overview ?>
                </p>
            </div>
        </div>
    </section>

    <section id="expertiseBttm">
        <div class="bgShape lft">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="bgGra"></div>
            </div>
        </div>
        <div class="bgShape rgt">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="elementSquare sm child1"></div>
                <div class="bgGra"></div>
            </div>
        </div>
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
            <div class="flxBox">

                <!-- Static Card 1 -->
                <div class="item" data-aos="fade-up">
                    <div class="courseFullCard hoverImg" id="data-science">
                        <div class="lft">
                            <div class="bImg">
                                <div class="shape3">
                                    <img src="<?= Yii::$app->homeUrl ?>assets/images/wave.png" alt="Data Science wave animation">
                                </div>
                                <div class="bImgWrap">
                                    <span class="bgGra"></span>


                                    <img
                                        src="<?= Yii::$app->homeUrl ?>images/locations/location<?= $location->id ?>.<?= $location->why_choose_image ?>"
                                        loading="lazy"
                                        class="effectImg lazy"
                                        alt="<?= Html::encode($location->location) ?> Image">





                                </div>
                            </div>
                        </div>
                        <!-- <div class="rgt">
                            <div class="bCnt">
                                <h3 class="bTle">Why Choose QIS Kochi?
                                </h3>
                                <p class="bDisc">QIS Academy Kochi offers industry-relevant software training with expert faculty, real-world projects, and local placement support in Kerala’s IT hub.


                                </p><br><br>
                                <ul class="bUlWrap">
                                    <li>Hands-On Labs</li>
                                    <li>Local Placement Partners</li>
                                    <li>Live Practical Labs</li>
                                    <li>Proximity to Kerala’s IT Hub</li>
                                    <li>Expert Faculty</li>
                                    <li>Supportive Learning Community
                                    </li>



                                </ul>
                            </div>
                        </div> -->




                        <div class="rgt">
                            <div class="bCnt">
                                <h3 class="bTle">Why Choose QIS <?= Html::encode($location->location) ?>?</h3>

                                <?php
                                // Split lines by newline
                                $lines = explode("\n", $location->why_choose);

                                if (!empty($lines)):
                                ?>
                                    <p class="bDisc"><?= Html::encode(array_shift($lines)) ?></p> <!-- First line as paragraph -->

                                    <ul class="bUlWrap">
                                        <?php foreach ($lines as $line): ?>
                                            <li><?= Html::encode($line) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>






                    </div>
                </div>


            </div>
        </div>
    </section>



    <section id="expertiseBttm">
        <div class="bgShape lft">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="bgGra"></div>
            </div>
        </div>
        <div class="bgShape rgt">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="elementSquare sm child1"></div>
                <div class="bgGra"></div>
            </div>
        </div>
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
            <div class="flxBox">
                <div class="mainHead center mb-4 container">
                    <div class="mainTitle">Curriculum Snapshot – QIS Academy </div>

                    <p class="bDisc" style="text-align: justify;">
                        <?= $location->curriculum_snapshot ?>


                    </p>

                </div>
                <div class="item" data-aos="fade-up">


                    <div class="row ">
                        <!-- Left: Accordion Buttons -->
                        <div class="col-md-5 mb-3 course-list-col">
                            <div class="list-group" id="courseList">
                                <?php $i = 1;
                                foreach ($courses as $course): ?>
                                    <a class="list-group-item list-group-item-action <?= $i === 1 ? 'active' : '' ?>"
                                        data-bs-toggle="list"
                                        href="#course<?= $i ?>">
                                        <?= Html::encode($course->course_name) ?>
                                    </a>
                                <?php $i++;
                                endforeach; ?>
                            </div>
                        </div>

                        <!-- Right: Course Details -->
                        <div class="col-md-7">
                            <div class="tab-content course-tab-content">
                                <?php $i = 1;
                                foreach ($courses as $course): ?>
                                    <div class="tab-pane fade <?= $i === 1 ? 'show active' : '' ?>" id="course<?= $i ?>">
                                        <h5><?= Html::encode($course->course_name) ?></h5>
                                        <?php
                                        $details = trim($course->course_details);
                                        if (!empty($details)) {
                                            $lines = preg_split('/\r\n|\r|\n/', $details);
                                            echo '<ul class="courseTab">';
                                            foreach ($lines as $line) {
                                                echo '<li>' . Html::encode(trim($line)) . '</li>';
                                            }
                                            echo '</ul>';
                                        }
                                        ?>
                                    </div>
                                <?php $i++;
                                endforeach; ?>
                            </div>
                        </div>
                    </div>



                </div>
            </div>
        </div>
    </section>



    <section id="testimonial">
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle">Our Testimonials</div>
                <div class="subT">Success Stories from QIS Academy</div>
            </div>
            <div class="testimonialSlider owl-carousel">
                <?php foreach ($testimonials as $value) { ?>
                    <div class="item" data-aos="fade-up" data-aos-delay="200">
                        <div class="testimonialCard">

                            <div class="name"><br><br> <?= $value->name ?></div>
                            <div class="post"><?= $value->sub_title ?></div>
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
                                <?= $value->description ?>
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
            <div class="workSlider owl-carousel no-nav" data-aos="fade-up" data-aos-delay="100">
                <?php foreach ($companies as $value) { ?>
                    <div class="item">
                        <div class="logoBox">
                            <img src="<?= Yii::$app->homeUrl ?>images/company/logo<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->logo ?>" alt="<?= $value->company_name ?>">
                        </div>
                    </div>
                <?php } ?>
            </div>

        </div>
    </section>

    <section id="expertiseBttm" class="py-8 contactLocation">

        <div class="bgShape lft">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="bgGra"></div>
            </div>
        </div>
        <div class="bgShape rgt">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="elementSquare sm child1"></div>
                <div class="bgGra"></div>
            </div>
        </div>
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
            <div class="mainHead center mb-4">
                <div class="mainTitle">Contact & Location</div>
                <div class="subT">Reach out to us or visit our Trivandrum center</div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-4 mb-4 d-flex">
                    <div class="contactCard p-4 shadow-sm rounded flex-fill">
                        <h5>Address</h5>
                        <p><?= Html::encode($location->address) ?></p>
                    </div>
                </div>
                <div class="col-md-4 mb-4 d-flex">
                    <div class="contactCard p-4 shadow-sm rounded flex-fill">
                        <h5>Phone</h5>
                        <p><a href="tel:<?= Html::encode($location->phone) ?>"><?= Html::encode($location->phone) ?></a></p>
                    </div>
                </div>
                <div class="col-md-4 mb-4 d-flex">
                    <div class="contactCard p-4 shadow-sm rounded flex-fill">
                        <h5>Email</h5>
                        <p><a href="mailto:<?= Html::encode($location->email) ?>"><?= Html::encode($location->email) ?></a></p>
                    </div>
                </div>

            </div>
        </div>
    </section>







    <section id="expertiseBttm">
        <div class="bgShape lft">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="bgGra"></div>
            </div>
        </div>
        <div class="bgShape rgt">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="elementSquare sm child1"></div>
                <div class="bgGra"></div>
            </div>
        </div>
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
                <!-- Left: Google Map -->
                <div class="col-lg-6 leftSec mb-4 mb-lg-0">
                    <div class="mapWrapper">
                        <iframe
                            src="<?= Html::encode($location->map_link) ?>"
                            width="100%"
                            height="450"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>

                <!-- Right: FAQ -->
                <div class="col-lg-6 rtSec">
                    <div class="mainHead">
                        <div class="mainTitle">
                            FAQ
                        </div>
                    </div>
                    <div class="accordion" id="accordFaq">
                        <?php if (!empty($faqs)): ?>
                            <?php foreach ($faqs as $index => $faq): ?>
                                <div class="accordion-item" data-aos="fade-up" data-aos-delay="<?= ($index + 1) * 100 ?>">
                                    <div class="accordion-header" id="heading<?= $index + 1 ?>">
                                        <button class="accordion-button <?= $index === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse<?= $index + 1 ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>"
                                            aria-controls="collapse<?= $index + 1 ?>">
                                            <?= Html::encode($faq->question) ?>
                                        </button>
                                    </div>
                                    <div id="collapse<?= $index + 1 ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>"
                                        aria-labelledby="heading<?= $index + 1 ?>" data-bs-parent="#accordFaq">
                                        <div class="accordion-body">
                                            <p><?= Html::encode($faq->answer) ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>No FAQs available for this location.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>








































</div>


<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
</script>



<script>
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

    $('.workSlider').owlCarousel({
        loop: true,
        rewind: false,
        autoplay: true,
        smartSpeed: 500,
        autoplayTimeout: 3500,
        autoplayHoverPause: true,
        responsiveClass: true,
        nav: true, // keep true if other carousels need arrows
        dots: false,
        items: 3,
        margin: 10,
        dotsEach: 3,
        responsive: {
            468: {
                items: 4,
                margin: 20
            },
            568: {
                items: 5,
                margin: 30
            },
            992: {
                items: 6,
                margin: 40
            },
            1351: {
                items: 7,
                margin: 80
            }
        }
    });
</script>