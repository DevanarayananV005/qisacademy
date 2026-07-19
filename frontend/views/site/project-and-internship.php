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
        <img src="<?= Yii::$app->homeUrl ?>assets/images/circle.png" alt="Training And Intership Circle Image">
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
                <img src="<?= Yii::$app->homeUrl ?>assets/images/wave.png" alt="Training And Intership Wave Image">
            </div>
            <div class="imgBox">
                <span class="bgGra"></span>
                <img src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" loading="lazy" class="lazy"
                    data-src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" alt="<?= $banner->image_alt ?>">
                <div class="ico">
                    <img src="<?= Yii::$app->homeUrl ?>assets/images/bg-logo.png" alt="Training And Intership BG Image">
                </div>
            </div>
        </div>
    </div>
</div>
</section>
    <section id="expertise">
        <div class="container">
            <div class="mainHead center">
                <div class="mainTitle">Our Expertise</div>
            </div>
            <div id="expertiseCarousel" >
                <?php 
                foreach($expertise as $value)
                { ?>
                <div class="item">
                    <a href="#<?=$value->canonical_name?>" class="expertiseCard">
                        <div class="bgOp"></div>
                        <div class="bIcon">
                           
                            <img src="<?= Yii::$app->homeUrl ?>images/expertise/icon<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->icon ?>" alt="<?=$value->icon_image_alt?>">
                        </div>
                        <div class="bCnt">
                            <h5 class="mTle"><?=$value->title?></h5>
                        </div>
                    </a>
                </div>
                <?php } ?>
                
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
                <?php 
                foreach($expertise as $value)
                { ?>
                <div class="item" data-aos="fade-up">
                    <div class="courseFullCard hoverImg" id="<?=$value->canonical_name?>">
                        <div class="lft">
                            <div class="bImg">
                                <div class="shape3">
                                    <img src="<?= Yii::$app->homeUrl ?>assets/images/wave.png" alt="<?=$value->title?> wave animation">
                                </div>
                                <div class="bImgWrap">
                                    <span class="bgGra"></span>
                                    <img src="<?= Yii::$app->homeUrl ?>images/expertise/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" loading="lazy"
                                        data-src="<?= Yii::$app->homeUrl ?>images/expertise/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" class="effectImg lazy"
                                        alt="<?=$value->image_alt?>">
                                </div>
                            </div>
                        </div>
                        <div class="rgt">
                            <div class="bCnt">
                                <h3 class="bTle"><?=$value->title?></h3>
                                <span class="bDisc"><?=$value->description?></span>
                                <ul class="bUlWrap">
                                   <?=strip_tags($value->specialisation, "<li>")?>
                                </ul>
                            </div>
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
const nodes = [].slice.call(document.querySelectorAll('.expertiseCard'), 0);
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
$('#expertiseCarousel').owlCarousel({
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
