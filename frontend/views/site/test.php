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
</style>


<?php
$this->title = 'Study in Kochi';
$this->registerMetaTag(['name' => 'description', 'content' => 'Join our professional courses in Kochi. Explore programs in Data Science, Full Stack, and more.']);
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
                                    <img src="<?= Yii::$app->homeUrl ?>assets/images/why-choose-trivandrum.jpg" loading="lazy" class="effectImg lazy" alt="Data Science Image">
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
                        At QIS Academy Kochi, our programs are designed to match the latest industry demands. Whether you're focused on full-stack development or data analytics, we combine core skills with Generative AI integration for future-ready careers.


                    </p>

                </div>
                <div class="item" data-aos="fade-up">


                    <div class="row ">
                        <!-- Left: Accordion Buttons -->
                        <div class="col-md-5 mb-3 course-list-col">
                            <div class="list-group" id="courseList">
                                <a class="list-group-item list-group-item-action active" data-bs-toggle="list" href="#course1">Python Full Stack with GenAI
                                </a>
                                <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#course2">.NET Full Stack with GenAI</a>
                                <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#course3">Java Full Stack with GenAI</a>
                                <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#course4">PHP Full Stack with GenAI</a>
                                <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#course5">AI-Powered Advanced Diploma in Embedded & Automotive Systems</a>
                                <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#course6">Advanced Diploma in Full Stack Data Science & AI</a>
                                <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#course7">Advanced Diploma in Data Analytics with GenAI</a>
                                <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#course8">Real-World Projects Included</a>

                            </div>
                        </div>

                        <!-- Right: Course Details -->
                        <div class="col-md-7">
                            <div class="tab-content course-tab-content">
                                <div class="tab-pane fade show active" id="course1">
                                    <h5>Python Full Stack with GenAI</h5>

                                    <ul class="courseTab">
                                        <li>Python Programming, Django Framework, React JS</li>
                                        <li>GenAI Tools Integration</li>
                                        <li>Duration: 300hrs</li>


                                    </ul>


                                </div>
                                <div class="tab-pane fade" id="course2">
                                    <h5>.NET Full Stack with GenAI</h5>

                                    <ul class="courseTab">
                                        <li>C#, ASP.NET, Angular</li>
                                        <li>AI API Integration, Generative AI Projects</li>
                                        <li>Duration: 300hrs</li>


                                    </ul>

                                </div>
                                <div class="tab-pane fade" id="course3">
                                    <h5>Java Full Stack with GenAI</h5>

                                    <ul class="courseTab">
                                        <li>Core Java, Spring Boot, React</li>
                                        <li>Generative AI Use Cases</li>
                                        <li>Duration: 300hrs</li>


                                    </ul>


                                </div>
                                <div class="tab-pane fade" id="course4">
                                    <h5>PHP Full Stack with GenAI</h5>
                                    <ul class="courseTab">
                                        <li>PHP, Laravel, MySQL</li>

                                        <li>Chatbot Integration using GenAI</li>
                                        <li>Duration: 300hrs</li>
                                    </ul>
                                </div>
                                <div class="tab-pane fade" id="course5">
                                    <h5>AI-Powered Advanced Diploma in Embedded & Automotive Systems</h5>
                                    <ul class="courseTab">
                                        <li>Embedded C, Automotive Protocols</li>

                                        <li>AI Model Deployment in Embedded Devices</li>
                                        <li>Duration: 400hrs</li>
                                    </ul>
                                </div>
                                <div class="tab-pane fade" id="course6">
                                    <h5>Advanced Diploma in Full Stack Data Science & AI</h5>
                                    <ul class="courseTab">
                                        <li>Python, Machine Learning, Deep Learning</li>

                                        <li>AI Model Building with GenAI Tools</li>
                                        <li>Duration: 400hrs</li>

                                    </ul>
                                </div>
                                <div class="tab-pane fade" id="course7">
                                    <h5>Advanced Diploma in Data Analytics with GenAI</h5>
                                    <ul class="courseTab">
                                        <li>Excel, Power BI, Python for Data Analytics
                                        </li>

                                        <li>GenAI for Data Insights</li>
                                        <li>Duration: 300hrs</li>
                                    </ul>
                                </div>



                                <div class="tab-pane fade" id="course8">
                                    <h5>Real-World Projects Included</h5>

                                    <ul class="courseTab">
                                        <li>AI Chatbot Development</li>
                                        <li>Predictive Analytics Dashboard</li>
                                        <li>Automotive System Simulation</li>
                                        <li>Full-Stack Web Application (Live Projects)</li>



                                    </ul>
                                </div>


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
                <?php
                foreach ($testimonials as $value) { ?>
                    <div class="item" data-aos="fade-up" data-aos-delay="200">
                        <div class="testimonialCard">
                            <div class="avatar">
                                <img src="<?= Yii::$app->homeUrl ?>images/testimonials/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" alt="<?= $value->image_alt ?>">
                            </div>
                            <div class="name"><?= $value->name ?></div>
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









































    <section id="whyQis">
        <div class="bgShape rgt">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="elementSquare sm child1"></div>
            </div>
        </div>
        <div class="bgShape lft">
            <div class="itemWrap">
                <div class="elementSquare lg"></div>
                <div class="elementSquare sm"></div>
                <div class="elementSquare sm child1"></div>
            </div>
        </div>
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle">Why Choose Us</div>
                <div class="subT">Explore the benefits of our courses</div>
            </div>
            <div class="courseFlx">
                <div class="crseBx">
                    <div class="whyQisCard">
                        <div class="bCnt">
                            <h5 class="mTle">Expert Instructors</h5>
                            <p class="subTle">Learn from industry professionals.</p>
                        </div>
                    </div>
                </div>
                <div class="crseBx">
                    <div class="whyQisCard">
                        <div class="bCnt">
                            <h5 class="mTle">Flexible Timings</h5>
                            <p class="subTle">Schedule at your convenience.</p>
                        </div>
                    </div>
                </div>
                <div class="crseBx">
                    <div class="whyQisCard">
                        <div class="bCnt">
                            <h5 class="mTle">Certified Courses</h5>
                            <p class="subTle">Get recognized certifications.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="testimonial">
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle">What Students Say</div>
                <div class="subT">Testimonials from our learners</div>
            </div>
            <div class="testimonialSlider owl-carousel">
                <div class="item">
                    <div class="testimonialCard">
                        <div class="avatar">
                            <img src="images/testimonials/sample.jpg" alt="Student Image">
                        </div>
                        <div class="name">Jane Doe</div>
                        <div class="post">Web Developer</div>
                        <div class="quote">
                            <svg viewBox="0 0 379.7 290.1">
                                <path d="M34.1,266.7...Z" />
                            </svg>
                        </div>
                        <div class="desc">This course changed my career! The mentors were very helpful and the material was top-notch.</div>
                    </div>
                </div>
                <!-- Repeat more testimonials as needed -->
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
</script>