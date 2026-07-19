
<?php
/* @var $this yii\web\View */

use yii\helpers\Url;


if (isset($meta_tags->meta_title) && $meta_tags->meta_title != '') {
    $this->title = $meta_tags->meta_title;
} else {
    $this->title = Yii::$app->params['project_name'];
}
?>
<div id="pageWrapper" class="coursesPage">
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
                <img src="<?= Yii::$app->homeUrl ?>assets/images/circle.png" alt="Course Page Banner">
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
                        <img src="<?= Yii::$app->homeUrl ?>assets/images/wave.png" alt="Course Page">
                    </div>
                    <div class="imgBox">
                        <span class="bgGra"></span>
                        <img src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" loading="lazy" class="lazy"
                            data-src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" alt="<?= $banner->image_alt ?>">
                        <div class="ico">
                            <img src="<?= Yii::$app->homeUrl ?>assets/images/bg-logo.png" alt="Course Page BG Image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="coursesItems">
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
            <div class="accordion" id="accordionCourses">
                <div class="flxBox">
                <?php if(!empty($courses)) {
                foreach($courses as $value)
                { ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingCoursesOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseCoursesOne" aria-expanded="false"
                                aria-controls="collapseCoursesOne">
                                <?=$value->title?>
                            </button>
                        </h2>
                        <div id="collapseCoursesOne" class="accordion-collapse collapse"
                            aria-labelledby="headingCoursesOne" data-bs-parent="#accordionCourses">
                            <div class="accordion-body">
                                <div class="courseCard hoverImg">
                                    <div class="bImg">
                                        <img src="<?= Yii::$app->homeUrl ?>images/cources/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" loading="lazy"
                                            data-src="<?= Yii::$app->homeUrl ?>images/cources/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" class="effectImg lazy"
                                            alt="<?=$value->main_image_alt?>">
                                    </div>
                                    <div class="bCnt">
                                        <div class="bTop">
                                            <div class="bIcon">
                                                <img src="<?= Yii::$app->homeUrl ?>images/cources/icon<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->icon ?>" alt="<?=$value->icon_image_alt?>">
                                            </div>
                                            <h4 class="bTle"><?=$value->title?></h4>
                                            <span class="bDisc"><?=$value->description?></span>
                                            <div class="bBtnWrap">
                                                <a href="<?=Url::toRoute(['site/course-detail', 'id' => $value->canonical_name]);?>" class="vMoreBtn hoveranim"><span>LEARN
                                                        MORE</span></a>
                                            </div>
                                        </div>
                                        <div class="bBttm">
                                            <img src="<?= Yii::$app->homeUrl ?>assets/images/courseCardBtmbg.png" loading="lazy"
                                                data-src="<?= Yii::$app->homeUrl ?>assets/images/courseCardBtmbg.png" class="lazy"
                                                alt="background">
                                            <div class="lft">
                                                <h6 class="duration">Duration: <span><?=$value->duration?> Hrs</span></h6>
                                            </div>
                                            <div class="rgt">
                                                <a href="#!" data-bs-toggle="modal" data-bs-target="#register<?=$value->id?>" class="regBtn hoveranim"><span>Talk to Advisor</span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <div class="modal fade careerPop" id="register<?=$value->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Register Now
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" class="register-course<?=$value->id?>" enctype="multipart/form-data">
                   
                        <div class="row">
                            <div class="col-lg-12">
                             <!-- Create fields for the honeypot -->
			<input name="firstname" type="text" id="firstname" class="hide-robot">
			<!-- honeypot fields end -->
                           
                                <div class="form-group">
                                <input type="hidden" name="id" id="course_id<?=$value->id?>" value="<?=$value->id?>">
                                    <input type="text" id="name<?=$value->id?>" name="name" class="form-control" pattern="[a-zA-Z][a-zA-Z ]{2,}" title="Not Allowed Numbers/Special Characters" required
                                        placeholder="Name" >
                                </div>
                               
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input type="email" id="email1<?=$value->id?>" name="email" class="form-control" required=""
                                        placeholder="Your email address" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$"
                                       title="xyz@gmail.com /xyz@gmail.in" autocomplete="off">
                                </div>
                              
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input type="text" id="phon<?=$value->id?>" name="phone" class="form-control" required=""
                                        placeholder="Your mobile" required onkeypress="return onlyNumberKey(event)" maxlength="15" minlength="10" autocomplete="off">
                                </div>
                               
                            </div>
                           
                            <div id="job-msgs<?=$value->id?>"></div>
                            <button class="send hoveranim" type="submit"><span>Register</span></button>
                           
                        </div>
                    </form>
                   
                </div>
            </div>
        </div>
    </div>
  
   


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script>

    $(".register-course<?=$value->id?>").submit(function (e) {

        e.preventDefault();
        var name = $('#name<?=$value->id?>').val();
        var email = $('#email1<?=$value->id?>').val();
        var phone = $('#phon<?=$value->id?>').val();
        var id = $('#course_id<?=$value->id?>').val();
         var honeypot = $('#firstname').val();
       
       
  
       
        /*grecaptcha.ready(function () {
         grecaptcha.execute('6LfdGSwdAAAAADOrfyE7MwMh5fU4T-jZ5UM0frQL', {
         action: 'contact'
         }).then(function (token) {
         var action = 'contact';*/


        $.ajax({
            type: "POST",
            url: '<?= Yii::$app->homeUrl; ?>site/register-course',
            data: {name:name, phone:phone, email:email, id:id, honeypot:honeypot},
           
            
            success: function (data)
            {

                if (data == 1) {
                   
                    $('#job-msgs<?=$value->id?>').html(
                            '<div id="email-alert" style="color: #f74a4a;font-weight: 100;margin-bottom:10px;border: 1px solid black;margin-top: 7px;padding: 12px 15px;">You Registered for the Course.</div>'
                            );
                        $('#email-alert').delay(2000).fadeOut('slow');
            $('#register<?=$value->id?>').delay(2000).fadeOut('slow');
            $('.modal-backdrop').remove();
            $('.register-course<?=$value->id?>')[0].reset();
            $('body').css('overflow', 'auto');
                }
                else if (data == 0) {
                    $('#job-msgs<?=$value->id?>').html(
                            '<div id="email-alert" style="color: #f74a4a;font-weight: 100;margin-bottom:10px;border: 1px solid red;margin-top: 7px;padding: 12px 15px;">Your Application Not Submitted</div>'
                            );
                }


            }
        });

    });

    function onlyNumberKey(evt) {

        // Only ASCII charactar in that range allowed 
        var ASCIICode = (evt.which) ? evt.which : evt.keyCode
        if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
            return false;
        return true;
    }
</script>
               <?php }   } ?>
           
            </div>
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
                <div class="mainTitle"><?=$titles->why_qis_title?></div>
                <div class="subT"><?=$titles->why_qis_subtitle?></div>
            </div>
            <div class="courseFlx">
                 <?php 
                foreach ($benefits as $value)
                { ?>
                <div class="crseBx">
                    <div class="whyQisCard">
                        <div class="bCnt">
                            <h5 class="mTle"><?=$value->title?></h5>
                            <p class="subTle"><?=$value->sub_title?></p>
                        </div>
                    </div>
                </div>
               <?php } ?>
             
            </div>
        </div>
    </section>
    
    

    <section id="testimonial">
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle"><?=$titles->studentsay_title?></div>
                <div class="subT"><?=$titles->studentsay_sub_title?></div>
            </div>
            <div class="testimonialSlider owl-carousel">
            <?php 
                foreach($studentsays as $value)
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
                            <?=$value->description?>
                        </div>

                    </div>
                </div>
               <?php } ?>
                
             
              


            </div>
        </div>
    </section>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
    integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
    integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.5.1/gsap.min.js"></script>
<script>
// *************************
// - mouse over finder
const nodes = [].slice.call(document.querySelectorAll('.whyQisCard'), 0);
const directions = {
    0: 'top',
    1: 'right',
    2: 'bottom',
    3: 'left'
};
const classNames = ['in', 'out'].map((p) => Object.values(directions).map((d) => `${p}-${d}`)).reduce((a, b) => a
    .concat(b));

const getDirectionKey = (ev, node) => {
    const {
        width,
        height,
        top,
        left
    } = node.getBoundingClientRect();
    const l = ev.pageX - (left + window.pageXOffset);
    const t = ev.pageY - (top + window.pageYOffset);
    const x = (l - (width / 2) * (width > height ? (height / width) : 1));
    const y = (t - (height / 2) * (height > width ? (width / height) : 1));
    return Math.round(Math.atan2(y, x) / 1.57079633 + 5) % 4;
}

class Item {
    constructor(element) {
        this.element = element;
        this.element.addEventListener('mouseover', (ev) => this.update(ev, 'in'));
        this.element.addEventListener('mouseout', (ev) => this.update(ev, 'out'));
    }

    update(ev, prefix) {
        this.element.classList.remove(...classNames);
        this.element.classList.add(`${prefix}-${directions[getDirectionKey(ev, this.element)]}`);
    }
}
nodes.forEach(node => new Item(node));
// *********************************
class HoverButton {
    constructor(el) {
        this.el = el;
        this.hover = false;
        this.calculatePosition();
        this.attachEventsListener();
    }

    attachEventsListener() {
        window.addEventListener('mousemove', e => this.onMouseMove(e));
        window.addEventListener('resize', e => this.calculatePosition(e));
    }

    calculatePosition() {
        gsap.set(this.el, {
            x: 0,
            y: 0,
            scale: 1
        });
        const box = this.el.getBoundingClientRect();
        this.x = box.left + (box.width * 0.5);
        this.y = box.top + (box.height * 0.5);
        this.width = box.width;
        this.height = box.height;
    }

    onMouseMove(e) {
        let hover = false;
        let hoverArea = (this.hover ? 0.7 : 0.5);
        let x = e.clientX - this.x;
        let y = e.clientY - this.y;
        let distance = Math.sqrt(x * x + y * y);
        if (distance < (this.width * hoverArea)) {
            hover = true;
            if (!this.hover) {
                this.hover = true;
            }
            this.onHover(e.clientX, e.clientY);
        }

        if (!hover && this.hover) {
            this.onLeave();
            this.hover = false;
        }
    }

    onHover(x, y) {
        gsap.to(this.el, {
            x: (x - this.x) * 0.4,
            y: (y - this.y) * 0.4,
            scale: 1.15,
            ease: 'power2.out',
            duration: 0.4
        });
        this.el.style.zIndex = 10;
    }
    onLeave() {
        gsap.to(this.el, {
            x: 0,
            y: 0,
            scale: 1,
            ease: 'elastic.out(1.2, 0.4)',
            duration: 0.7
        });
        this.el.style.zIndex = 1;
    }
}

const btn1 = document.querySelector('.circle1');
new HoverButton(btn1);
const btn2 = document.querySelector('.bgShape.bnr .itemWrap .elementSquare.lg');
new HoverButton(btn2);
const btn3 = document.querySelector('.bgShape.bnr .itemWrap .elementSquare.sm');
new HoverButton(btn3);
const btn4 = document.querySelector('.bgShape.bnr .itemWrap .elementSquare.sm.child1');
new HoverButton(btn4);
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
$('#whyQisCarousel').owlCarousel({
    loop: false,
    nav: false,
    dots: false,
    autoplay: true,
    smartSpeed: 500,
    autoplayTimeout: 3500,
    responsive: {
        0: {
            items: 2
        },
        441: {
            items: 3
        },
        600: {
            items: 4
        },
        1000: {
            items: 6
        }
    }
})
</script>
