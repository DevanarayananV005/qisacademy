<?php
/* @var $this yii\web\View */

use yii\helpers\Url;


if (isset($meta_tags->meta_title) && $meta_tags->meta_title != '') {
    $this->title = $meta_tags->meta_title;
} else {
    $this->title = Yii::$app->params['project_name'];
}
?>
<div id="pageWrapper" class="contactPage">
    <div class="bgIcon">
        <img src="<?= Yii::$app->homeUrl ?>assets/images/qaz.png" alt="Contact Page">
    </div>
    <section id="contact">
        <!--<div class="shape3">-->
        <!--    <img src="<?= Yii::$app->homeUrl ?>assets/images/wave.png" alt="">-->
        <!--</div>-->
        <!--<div class="shape3 qw">-->
        <!--    <img src="<?= Yii::$app->homeUrl ?>assets/images/wave.png" alt="">-->
        <!--</div>-->
        <div class="animBx1">
            <div class="square"></div>
            <div class="square1"></div>
            <div class="square2"></div>
        </div>
        <div class="animBx2">
            <div class="square"></div>
            <div class="square1"></div>
            <div class="square2"></div>
        </div>

        <!--<div class="circle1">-->
        <!--    <img src="<?= Yii::$app->homeUrl ?>assets/images/gfds.png" alt="">-->
        <!--</div>-->
        <div class="container">
            <div class="row">
                <div class="col-lg-7">

                    <div class="serviceBox">
                        <div class="contentBox">
                            <ul>
                                <li>
                                    <span><?=$info->title1?></span>
                                    <div class="icon">
                                        <svg viewBox="0 0 426.7 416">
                                            <path
                                                d="M266.5,152.1L320,192c11.9,9,19.5,22.4,21,37.1c13.8-3.3,28.2-5.1,43-5.1h6.2l-45.8-45.8c-4.2-4.2-4.2-10.9,0-15.1
                                        c4.2-4.2,10.9-4.2,15.1,0l64,64c4.2,4.2,4.2,10.9,0,15.1l-64,64c-4.2,4.2-10.9,4.2-15.1,0c-4.2-4.2-4.2-10.9,0-15.1l45.8-45.8H384
                                        c-88.4,0-160,71.6-160,160c0,5.9-4.8,10.7-10.7,10.7s-10.7-4.8-10.7-10.7c0-88.4-71.6-160-160-160h-6.2l45.8,45.8
                                        c4.2,4.2,4.2,10.9,0,15.1c-4.2,4.2-10.9,4.2-15.1,0l-64-64c-4.2-4.2-4.2-10.9,0-15.1l64-64c4.2-4.2,10.9-4.2,15.1,0
                                        c4.2,4.2,4.2,10.9,0,15.1L36.4,224h6.2c14.8,0,29.2,1.8,43,5.1c1.5-14.7,9.1-28.2,21.1-37.1l53.4-40c-19.6-15.6-32.1-39.7-32.1-66.7
                                        C128,38.2,166.2,0,213.3,0c47.1,0,85.3,38.2,85.3,85.3C298.7,112.4,286.1,136.5,266.5,152.1z M246.6,163.9
                                        c-10.2,4.3-21.5,6.7-33.3,6.7c-11.9,0-23.2-2.4-33.4-6.8l-60.4,45.2c-8.1,6-12.8,15.5-12.8,25.6c0,0.3,0,0.6,0,0.9
                                        c49.5,18.7,88.8,58.4,106.7,108.3c18-49.9,57.2-89.6,106.7-108.3c0-0.3,0-0.6,0-0.9c0-10.1-4.7-19.6-12.8-25.6L246.6,163.9z
                                        M213.3,149.3c35.3,0,64-28.7,64-64s-28.7-64-64-64s-64,28.7-64,64S178,149.3,213.3,149.3z" />
                                        </svg>
                                    </div>
                                </li>
                                <li>
                                    <span><?=$info->title2?> </span>
                                    <div class="icon">
                                        <svg viewBox="0 0 400 400">
                                            <g>
                                                <path d="M392,172c-2.1,0-4.2-0.9-5.7-2.3c-1.4-1.5-2.3-3.6-2.3-5.7s0.9-4.2,2.3-5.7c3-3,8.4-3,11.4,0c1.4,1.5,2.3,3.6,2.3,5.7
                                                    c0,2.2-0.9,4.2-2.3,5.7C396.2,171.1,394.1,172,392,172z" />
                                            </g>
                                            <g>
                                                <path d="M120,316c-2.1,0-4.2-0.9-5.7-2.3c-1.4-1.5-2.3-3.6-2.3-5.7s0.9-4.2,2.3-5.7c3-3,8.3-3,11.4,0c1.4,1.5,2.3,3.6,2.3,5.7
                                                    s-0.9,4.2-2.3,5.7C124.2,315.1,122.1,316,120,316L120,316z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M392,236c-4.4,0-8-3.6-8-8v-32c0-4.4,3.6-8,8-8s8,3.6,8,8v32C400,232.4,396.4,236,392,236z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M392,140c-4.4,0-8-3.6-8-8V40c0-4.4,3.6-8,8-8s8,3.6,8,8v92C400,136.4,396.4,140,392,140z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M120,284c-4.4,0-8-3.6-8-8v-94.5c0-4.4,3.6-8,8-8s8,3.6,8,8V276C128,280.4,124.4,284,120,284z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M120,380c-4.4,0-8-3.6-8-8v-32c0-4.4,3.6-8,8-8s8,3.6,8,8v32C128,376.4,124.4,380,120,380z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M225,376.1c-4.4,0-8-3.6-8-8V244c0-4.4,3.6-8,8-8s8,3.6,8,8v124.1C233,372.5,229.5,376.1,225,376.1z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M376,252c-4.4,0-8-3.6-8-8s3.6-8,8-8c4.4,0,8-3.6,8-8c0-4.4,3.6-8,8-8s8,3.6,8,8C400,241.2,389.2,252,376,252z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M376,252H120c-4.4,0-8-3.6-8-8s3.6-8,8-8h256c4.4,0,8,3.6,8,8S380.4,252,376,252z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M344,112H226.9c-4.4,0-8-3.6-8-8s3.6-8,8-8H344c4.4,0,8,3.6,8,8S348.4,112,344,112z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M344,144H235.9c-4.4,0-8-3.6-8-8s3.6-8,8-8H344c4.4,0,8,3.6,8,8S348.4,144,344,144z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M344,176H220c-4.4,0-8-3.6-8-8s3.6-8,8-8h124c4.4,0,8,3.6,8,8S348.4,176,344,176z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M312,80H160c-4.4,0-8-3.6-8-8s3.6-8,8-8h152c4.4,0,8,3.6,8,8S316.4,80,312,80z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M236,32c-4.4,0-8-3.6-8-8V8c0-4.4,3.6-8,8-8s8,3.6,8,8v16C244,28.4,240.4,32,236,32z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M80,80c-4.4,0-8-3.6-8-8V40c0-4.4,3.6-8,8-8s8,3.6,8,8v32C88,76.4,84.4,80,80,80z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M80,48c-4.4,0-8-3.6-8-8c0-13.2,10.8-24,24-24c4.4,0,8,3.6,8,8s-3.6,8-8,8c-4.4,0-8,3.6-8,8C88,44.4,84.4,48,80,48z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M376,32H96c-4.4,0-8-3.6-8-8s3.6-8,8-8h280c4.4,0,8,3.6,8,8S380.4,32,376,32z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M392,48c-4.4,0-8-3.6-8-8c0-4.4-3.6-8-8-8c-4.4,0-8-3.6-8-8s3.6-8,8-8c13.2,0,24,10.8,24,24C400,44.4,396.4,48,392,48z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M30.7,164.8c-3.4,0-6.5-2.2-7.6-5.6c-1.3-4.2,1-8.7,5.2-10c25.8-8.2,53.5-9.9,80.1-4.7c4.3,0.8,7.2,5,6.3,9.4
                                                    c-0.8,4.3-5,7.1-9.4,6.3c-24-4.7-48.9-3.2-72.2,4.2C32.3,164.7,31.5,164.8,30.7,164.8z" />
                                            </g>
                                            <g>
                                                <path d="M106.9,160.4c-3,0-5.9-1.7-7.3-4.6c-1.9-4-0.1-8.8,3.9-10.6l74.4-34.7c4-1.9,8.8-0.1,10.6,3.9c1.9,4,0.1,8.8-3.9,10.6
                                                    l-74.4,34.7C109.1,160.1,108,160.4,106.9,160.4z" />
                                            </g>
                                            <g>
                                                <path d="M194.8,154.7c-3,0-5.9-1.7-7.3-4.6c-1.9-4-0.1-8.8,3.9-10.6c6.4-3,4-9.2,3.4-10.4c-0.6-1.2-3.7-7.1-10.2-4.1
                                                    c-4,1.9-8.8,0.1-10.6-3.9c-1.9-4-0.1-8.8,3.9-10.6c14-6.5,26.4,1,31.4,11.8c5,10.8,2.8,25.2-11.1,31.7
                                                    C197.1,154.4,195.9,154.7,194.8,154.7L194.8,154.7z" />
                                            </g>
                                            <g>
                                                <path d="M120,189.5c-3,0-5.9-1.7-7.3-4.6c-1.9-4-0.1-8.8,3.9-10.6l74.8-34.9c4-1.9,8.8-0.1,10.6,3.9c1.9,4,0.1,8.8-3.9,10.6
                                                    l-74.8,34.9C122.3,189.3,121.1,189.5,120,189.5z" />
                                            </g>
                                            <g>
                                                <path d="M150.2,400c-2.2,0-4.5-0.9-6-2.7c-2.9-3.3-2.6-8.4,0.8-11.3l74.9-65.2c3.3-2.9,8.4-2.6,11.3,0.8c2.9,3.3,2.6,8.4-0.8,11.3
                                                    L155.4,398C153.9,399.4,152,400,150.2,400z" />
                                            </g>
                                            <g>
                                                <path d="M299.9,400c-1.9,0-3.7-0.6-5.2-2l-74.9-65.2c-3.3-2.9-3.7-8-0.8-11.3c2.9-3.3,8-3.7,11.3-0.8l74.9,65.2
                                                    c3.3,2.9,3.7,8,0.8,11.3C304.4,399.1,302.2,400,299.9,400z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M8,278c-4.4,0-8-3.6-8-8v-82.5c0-4.4,3.6-8,8-8s8,3.6,8,8V270C16,274.4,12.4,278,8,278z" />
                                            </g>
                                            <g>
                                                <path d="M8,195.4c-4.4,0-8-3.6-8-8c0-17.8,11.4-33.1,28.4-38.3c4.2-1.3,8.7,1.1,10,5.3c1.3,4.2-1.1,8.7-5.3,10
                                                    c-10.2,3.1-17,12.3-17,23C16,191.9,12.4,195.4,8,195.4z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M40,380c-4.4,0-8-3.6-8-8V196.1c0-4.4,3.6-8,8-8s8,3.6,8,8V372C48,376.4,44.4,380,40,380z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M80,157.5c-25.4,0-46.8-21.4-46.8-46.8S54.6,64,80,64s46.8,21.4,46.8,46.8S105.4,157.5,80,157.5z M80,80
                                                    c-16.7,0-30.8,14.1-30.8,30.8s14.1,30.8,30.8,30.8s30.8-14.1,30.8-30.8C110.8,94.1,96.7,80,80,80z" />
                                            </g>
                                            <g>
                                                <path
                                                    d="M80,380c-4.4,0-8-3.6-8-8V270c0-4.4,3.6-8,8-8s8,3.6,8,8v102C88,376.4,84.4,380,80,380z" />
                                            </g>
                                            <g>
                                                <path d="M24,293.4c-11.9,0-24-8.1-24-23.5c0-4.4,3.6-8,8-8s8,3.6,8,8c0,7.1,6.7,7.5,8,7.5s8-0.4,8-7.5c0-4.4,3.6-8,8-8s8,3.6,8,8
                                                    C48,285.4,35.9,293.4,24,293.4z" />
                                            </g>
                                            <g>
                                                <path d="M100,399.3c-7.2,0-13.9-2.4-19-6.8c-5.8-5-9-12.3-9-20.6c0-4.4,3.6-8,8-8s8,3.6,8,8c0,11,10.8,11.3,12,11.3s12-0.3,12-11.3
                                                    c0-4.4,3.6-8,8-8s8,3.6,8,8C128,390,113.9,399.3,100,399.3z" />
                                            </g>
                                            <g>
                                                <path d="M60,399.3c-7.2,0-13.9-2.4-19-6.8c-5.8-5-9-12.3-9-20.6c0-4.4,3.6-8,8-8s8,3.6,8,8c0,11,10.8,11.3,12,11.3S72,383,72,372
                                                    c0-4.4,3.6-8,8-8s8,3.6,8,8C88,390,73.9,399.3,60,399.3z" />
                                            </g>
                                        </svg>

                                    </div>
                                </li>
                                <li>
                                    <span><?=$info->title3?> </span>
                                    <div class="icon">
                                        <svg viewBox="0 0 496.5 494.9">
                                            <g>
                                                <path
                                                    d="M210.2,86.9c24,0,43.4-19.4,43.4-43.4S234.3,0,210.2,0s-43.4,19.4-43.4,43.4S187,86.9,210.2,86.9z M210.2,15.5
                                            c15.5,0,27.9,12.4,27.9,27.9s-12.4,27.9-27.9,27.9S182.3,59,182.3,43.4S195.5,15.5,210.2,15.5z" />
                                                <path
                                                    d="M197.8,430.5c-3.1-3.1-7.8-3.1-10.9,0l-21.7,21.7c-3.1,3.1-3.1,7.8,0,10.9c3.1,3.1,7.8,3.1,10.9,0l8.5-8.5v32.6
                                            c0,4.7,3.1,7.8,7.8,7.8c4.7,0,7.8-3.1,7.8-7.8v-32.6l8.5,8.5c3.1,3.1,7.8,3.1,10.9,0c3.1-3.1,3.1-7.8,0-10.9L197.8,430.5z" />
                                                <path
                                                    d="M311.9,360c-3.1-3.1-7.8-3.1-10.9,0l-21.7,21.7c-3.1,3.1-3.1,7.8,0,10.9c3.1,3.1,7.8,3.1,10.9,0l8.5-8.5v103.2
                                            c0,4.7,3.1,7.8,7.8,7.8c4.7,0,7.8-3.1,7.8-7.8V384l8.5,8.5c3.1,3.1,7.8,3.1,10.9,0c3.1-3.1,3.1-7.8,0-10.9L311.9,360z" />
                                                <path
                                                    d="M435.2,292.5c-3.1-3.1-7.8-3.1-10.9,0l-21.7,21.7c-3.1,3.1-3.1,7.8,0,10.9c3.1,3.1,7.8,3.1,10.9,0l8.5-8.5v169.9
                                            c0,4.7,3.1,7.8,7.8,7.8s7.8-3.1,7.8-7.8V316.5l8.5,8.5c3.1,3.1,7.8,3.1,10.9,0c3.1-3.1,3.1-7.8,0-10.9L435.2,292.5z" />
                                                <path d="M488.7,251.3H358.4c-4.7,0-7.8,3.1-7.8,7.8v67.5h-27.9v-61.3c0.8-22.5-14-41.9-35.7-47.3l-36.5-9.3l1.6-53.5l20.9,14.7
                                            c31,21.7,59.7,0,78.4-3.9c10.1-3.1,16.3-14,14.7-24c-2.3-13.2-15.5-21.7-28.7-17.1l-21.7,7c-18.6,6.2-27.2-11.6-50.4-27.2
                                            c-17.1-14-31-7.8-92.3-13.2c-13.2-0.8-25.6,4.7-34.1,14.7l-53.5,62.1c-1.6,2.3-3.1,4.7-3.9,7l-11.6,47.3
                                            c-3.9,15.5,8.5,30.3,24,29.5c10.1,0,18.6-7,21.7-17.1c16.3-50.4,14.7-48.1,15.5-48.9l27.9-30.3v60.5c0,6.2,1.6,12.4,3.9,17.8
                                            l-14.7,145.8c-0.8,7.8,2.3,14.7,7,19.4h-35.7c-4.7,0-7.8,3.1-7.8,7.8v67.5H7.8c-4.7,0-7.8,3.1-7.8,7.8c0,4.7,3.1,7.8,7.8,7.8h111.7
                                            c4.7,0,7.8-3.1,7.8-7.8V415h110.9c4.7,0,7.8-3.1,7.8-7.8v-65.2h112.5c4.7,0,7.8-3.1,7.8-7.8v-67.5h122.6c4.7,0,7.8-3.1,7.8-7.8
                                            C496.5,254.4,493.4,251.3,488.7,251.3L488.7,251.3z M120.2,176.1c-1.6,2.3-3.1,4.7-3.9,7l-15.5,48.1c-0.8,3.1-3.9,5.4-7.8,6.2
                                            c-5.4,0-10.1-4.7-8.5-10.1c13.2-49.6,12.4-48.1,13.2-48.9l53.5-62.1c5.4-6.2,13.2-9.3,21.7-9.3c63.6,5.4,72.1,0.8,83,10.1
                                            c20.2,13.2,35.7,40.3,65.2,30.3l21.7-7c3.9-1.6,7.8,1.6,8.5,5.4c0.8,3.1-1.6,6.2-4.7,7c-20.2,4.7-41.9,21.7-64.4,6.2l-32.6-23.3
                                            c-2.3-1.6-5.4-1.6-7.8-0.8c-2.3,1.6-3.9,3.9-3.9,7l-1.6,74.5c0,3.9,2.3,7,6.2,7.8l42.7,10.9c14.7,3.9,24,17.1,23.3,31.8v61.3H287
                                            v-45.8c0-11.6-7.8-20.9-19.4-23.3L197,244.4c-12.4-2.3-20.9-14-20.9-26.4v-81.5c0-3.1-2.3-6.2-4.7-7c-3.1-1.6-6.2,0-8.5,2.3
                                            L120.2,176.1z M193.2,258.3l12.4,3.1L186.2,384c-0.8,5.4-6.2,10.1-11.6,9.3c-6.2-0.8-10.9-5.4-10.1-11.6l13.2-130.3
                                            C181.5,254.4,187,256.8,193.2,258.3L193.2,258.3z M238.2,327.4c-4.7,0-7.8,3.1-7.8,7.8v65.2h-35.7c3.1-3.9,5.4-8.5,7-13.2
                                            l19.4-122.6l42.7,9.3c3.9,0.8,7,4.7,7,8.5v45.8h-32.6V327.4z" />
                                            </g>
                                        </svg>
                                    </div>
                                </li>
                            </ul>
                            <div class="cirBox">
                                <div class="log">
                                    <div class="dot one"><span></span></div>
                                    <div class="dot two"><span></span></div>
                                    <div class="dot three"><span></span></div>
                                    <div class="icon">
                                        <img src="<?= Yii::$app->homeUrl ?>assets/images/log.png" alt="Contact Page Logo Image">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="rtBox">
                            <h1 class="mainTxt">
                                <?=$info->main_title1?>
                            </h1>
                        </div>
                    </div>

                    <div class="TalkBox">
                        <div class="btrIco">
                            <img src="<?= Yii::$app->homeUrl ?>assets/images/sads.png" alt="Contact Page Sads Image">
                        </div>
                        <div class="leftSec">
                            <div class="mainTxt"><?=$info->title4?></div>
                        </div>
                        <div class="rtSec">
                            <ul>

                                <li>
                                    <div class="icon">
                                        <svg viewBox="0 0 433.7 319.5" id="mail">
                                            <g>
                                                <g>
                                                    <path d="M229.4,214.5c-4.1,2.6-8.7,3.6-12.8,3.6s-8.7-1-12.8-3.6L0,90.1v165.4c0,35.3,28.7,64,64,64h305.7c35.3,0,64-28.7,64-64
                                                            V90.1L229.4,214.5z" />
                                                </g>
                                            </g>
                                            <g>
                                                <g>
                                                    <path
                                                        d="M369.7,0H64C33.8,0,8.2,21.5,2,50.2l215,131.1L431.6,50.2C425.5,21.5,399.9,0,369.7,0z" />
                                                </g>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="info">
                                        <a href="mailto:<?=$info->email?>"><?=$info->email?></a>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <svg viewBox="0 0 448 448" id="phone">
                                            <path
                                                d="M438.3,341.8c-14-11.7-96-63.7-109.6-61.3c-6.4,1.1-11.3,6.6-24.4,22.2c-6.1,7.7-12.7,14.9-19.9,21.6
                                                c-13.2-3.2-25.9-7.9-38-14.1c-47.3-23-85.5-61.3-108.5-108.6c-6.2-12.1-10.9-24.8-14.1-38c6.7-7.2,13.9-13.8,21.6-19.9
                                                c15.6-13.1,21.1-18,22.2-24.4c2.4-13.7-49.6-95.6-61.3-109.6c-4.9-5.8-9.3-9.7-15-9.7C74.7,0,0,92.4,0,104.3c0,1,1.6,97.1,123,220.7
                                                c123.5,121.4,219.7,123,220.7,123c12,0,104.3-74.7,104.3-91.2C448,351.1,444.1,346.7,438.3,341.8L438.3,341.8z" />
                                            <path
                                                d="M336,208h32c-0.1-70.7-57.3-127.9-128-128v32C293,112.1,335.9,155,336,208z" />
                                            <path
                                                d="M416,208h32C447.9,93.2,354.8,0.1,240,0v32C337.2,32.1,415.9,110.8,416,208z" />
                                        </svg>
                                    </div>
                                    <div class="info">
                                        <a href="tel:<?=$info->phone1?>"><?=$info->phone1?>, <br><?=$info->phone2?></a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 rtbox">
                    <div class="contactBox">
                        <div class="tittle"><?=$info->main_title2?></div>
                        <p><?=$info->sub_title?></p>
                        <form form action="#" method="post" class="contact-form" id="enquiry_form" data-aos="fade-up">
                            <div class="row">
                                <!-- Create fields for the honeypot -->
                    			<input name="firstname" type="text" id="contact-firstname" class="hide-robot">
                    			<!-- honeypot fields end -->
                                <div class="col-lg-12">
                                    <input type="text" class="form-control" id="contact-name" placeholder="Your Name" pattern="[a-zA-Z][a-zA-Z ]{2,}" title="Not Allowed Numbers/Special Characters" required>
                                </div>
                                <div class="col-lg-12">
                                    <input type="text" class="form-control" id="contact-phone" placeholder="Your Phone No" required onkeypress="return onlyNumberKey(event)" maxlength="15" minlength="10" autocomplete="off">
                                </div>
                                <div class="col-lg-12">
                                    <input type="text" class="form-control" id="contact-email" placeholder="Your Email" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$"
                                       title="xyz@gmail.com /xyz@gmail.in" autocomplete="off">
                                </div>
                                <div class="col-lg-12">
                                    <textarea class="form-control" placeholder="Your Message" id="contact-message" required></textarea>
                                </div>
                                
                                <div class="col-lg-12">
                                    <button type="submit" class="hoveranim btn-submit">
                                        <span>SEND Message</span>
                                        <div class="icon">
                                            <svg viewBox="0 0 402.7 402.7">
                                                <path fill="#FFFFFF" d="M97.2,72.7L289.6,8.5C376-20.3,422.9,26.8,394.3,113.2l-64.2,192.4c-43.1,129.5-113.9,129.5-157,0l-19-57.2
                                                l-57.2-19C-32.3,186.6-32.3,116,97.2,72.7L97.2,72.7z" />
                                                <g>
                                                    <path fill="#020202" d="M204.1,184.1l81.3-81.5L204.1,184.1z" />
                                                    <path fill="#020202"
                                                        d="M204.1,200.1c-4.1,0-8.1-1.5-11.3-4.7c-6.2-6.2-6.2-16.4,0-22.6l81.1-81.5c6.2-6.2,16.4-6.2,22.6,0
                                                    s6.2,16.4,0,22.6l-81.1,81.5C212.2,198.4,208.1,200.1,204.1,200.1z" />
                                                </g>
                                            </svg>
                                        </div>
                                    </button>
                                    <div id="contact-msgs"></div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="getInTouch">
        <div class="imgBg">
            <img src="<?= Yii::$app->homeUrl ?>assets/images/qwerty.png" alt="Contact Page <?=$info->main_title3?> Image">
        </div>
        <div class="container">
            <div class="mainHead">
                <div class="mainTitle"><?=$info->main_title3?></div>
                <div class="subT"><?=$info->sub_title2?></div>
            </div>
            <div class="row">
                <div class="col-lg-7">
                    <div class="flxBox">
                        <?php 
                        foreach($branches as $value)
                        { ?>
                        <div class="item" data-aos="fade-up" data-aos-delay="100">
                            <div class="locationBox">
                                <div class="line">
                                    <img src="<?= Yii::$app->homeUrl ?>assets/images/line.png" alt="<?=$value->branch_name?>">
                                </div>
                                <div class="titleSec">
                                    <a href="<?= $value->link ?>" ><div class="title"><?=$value->branch_name?></div></a>
                                    <a href="<?=$value->map_link?>"  class="icon">
                                        <svg viewBox="0 0 357.7 512">
                                            <g>
                                                <path class="st0"
                                                    d="M230.7,223.5l-53.1,78.5l-78.6,78.2C69.7,343,37.8,307,18.4,263.5l42.4-64.9l65-62.7
                                            c-21.7,26.8-20.1,66.3,4.9,91.2c26.7,26.7,70,26.7,96.7,0C228.4,226,229.6,224.7,230.7,223.5L230.7,223.5z" />
                                                <path class="st1" d="M231.9,222c21.9-26.8,20.3-66.4-4.7-91.5c-26.7-26.7-70-26.7-96.7,0c-1.1,1.1-2.2,2.3-3.2,3.4l44.8-72.8
                                            l60.8-52.8c45.4,14.4,83,46.4,104.6,88l-44.4,71.5L231.9,222z" />
                                                <path class="st2" d="M125.7,135.9L18.4,263.5C7.7,239.7,0.8,213.7,0.1,184C0,182.3,0,180.6,0,178.9C0,135.2,15.7,95.1,41.7,64
                                            L125.7,135.9z" />
                                                <path class="st3"
                                                    d="M125.7,135.9L41.7,64C74.6,24.9,123.8,0,178.9,0c18.8,0,37,2.9,54.1,8.3L125.7,135.9z" />
                                                <path class="st4" d="M357.7,178.9c0-29.8-7.3-57.9-20.2-82.6L98.9,380.1c27.1,34.5,51.9,70,62.2,113.5c0.3,1.4,0.7,3,1.1,4.8
                                            c3.7,18.1,29.6,18.1,33.4,0c0.4-1.8,0.7-3.5,1.1-4.8c27.4-115.9,157.8-175.1,161-309.6C357.7,182.3,357.7,180.6,357.7,178.9
                                            L357.7,178.9z" />
                                            </g>
                                        </svg>
                                    </a>
                                </div>
                                <ul>
                                    <li>
                                        <div class="icon">

                                            <svg viewBox="0 0 20 20">
                                                <g id="Layer_2" data-name="Layer 2">
                                                    <path
                                                        d="m14.412 2.565a7 7 0 0 0 -11.258 3.947 6.978 6.978 0 0 0 2.209 6.727 13.064 13.064 0 0 1 3.09 3.9l.652 1.3a1 1 0 0 0 1.79 0l.651-1.3a10.819 10.819 0 0 1 2.817-3.677 6.994 6.994 0 0 0 .049-10.9zm-4.412 8.435a3 3 0 1 1 3-3 3 3 0 0 1 -3 3z" />
                                                </g>
                                            </svg>
                                        </div>
                                        <div class="info">
                                           <?=$value->address?>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <svg viewBox="0 0 448 448">
                                                <path
                                                    d="M438.3,341.8c-14-11.7-96-63.7-109.6-61.3c-6.4,1.1-11.3,6.6-24.4,22.2c-6.1,7.7-12.7,14.9-19.9,21.6
                                                c-13.2-3.2-25.9-7.9-38-14.1c-47.3-23-85.5-61.3-108.5-108.6c-6.2-12.1-10.9-24.8-14.1-38c6.7-7.2,13.9-13.8,21.6-19.9
                                                c15.6-13.1,21.1-18,22.2-24.4c2.4-13.7-49.6-95.6-61.3-109.6c-4.9-5.8-9.3-9.7-15-9.7C74.7,0,0,92.4,0,104.3c0,1,1.6,97.1,123,220.7
                                                c123.5,121.4,219.7,123,220.7,123c12,0,104.3-74.7,104.3-91.2C448,351.1,444.1,346.7,438.3,341.8L438.3,341.8z" />
                                                <path
                                                    d="M336,208h32c-0.1-70.7-57.3-127.9-128-128v32C293,112.1,335.9,155,336,208z" />
                                                <path
                                                    d="M416,208h32C447.9,93.2,354.8,0.1,240,0v32C337.2,32.1,415.9,110.8,416,208z" />
                                            </svg>
                                        </div>
                                        <div class="info">
                                                <a href="tel:<?= $value->phone1 ?>"><?= $value->phone1 ?></a><br>
                                                <a href="tel:<?= $value->phone2 ?>"><?= $value->phone2 ?></a>                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <svg viewBox="0 0 433.7 319.5">
                                                <g>
                                                    <g>
                                                        <path d="M229.4,214.5c-4.1,2.6-8.7,3.6-12.8,3.6s-8.7-1-12.8-3.6L0,90.1v165.4c0,35.3,28.7,64,64,64h305.7c35.3,0,64-28.7,64-64
                                                            V90.1L229.4,214.5z" />
                                                    </g>
                                                </g>
                                                <g>
                                                    <g>
                                                        <path
                                                            d="M369.7,0H64C33.8,0,8.2,21.5,2,50.2l215,131.1L431.6,50.2C425.5,21.5,399.9,0,369.7,0z" />
                                                    </g>
                                                </g>
                                            </svg>
                                        </div>
                                        <div class="info">
                                            <a href="mailto:<?=$value->email?>"><?=$value->email?></a>
                                        </div>
                                    </li>
                                </ul>

                            </div>
                        </div>
                        <?php } ?>
                       
                    </div>

                </div>
                <div class="col-lg-5">
                    <div class="imgBox">
                        <img src="<?= Yii::$app->homeUrl ?>images/contact/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $info->id) ?>.<?= $info->image ?>" class="lady lazy" loading="lazy" data-aos="zoom-in"
                            data-aos-delay="100" data-src="<?= Yii::$app->homeUrl ?>images/contact/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $info->id) ?>.<?= $info->image ?>" alt="<?= $info->image_alt ?>">
                    </div>
                </div>
            </div>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script>

    // $("#enquiry_form").submit(function (e) {

    //     e.preventDefault();
    //     var name = $('#name').val();
    //     var email = $('#email1').val();
    //     var message = $('#message').val();
    //     var phone = $('#phon').val();
    //      var honeypot = $('#firstname').val();

       
        
    //     /*grecaptcha.ready(function () {
    //      grecaptcha.execute('6LfdGSwdAAAAADOrfyE7MwMh5fU4T-jZ5UM0frQL', {
    //      action: 'contact'
    //      }).then(function (token) {
    //      var action = 'contact';*/


    //     $.ajax({
    //         type: "POST",
    //         url: '<?= Yii::$app->homeUrl; ?>site/contact-enquiry',
    //         data: {name: name, email: email, phone: phone, message: message, honeypot:honeypot},
    //         dataType: 'json',
    //         success: function (data)
    //         {

    //             if (data == 1) {
                   
    //                 $('#contact-msgs').html(
    //                         '<div id="email-alert" style="color: #00FF00;font-weight: 100;margin-bottom:10px;border: 1px solid black;margin-top: 7px;padding: 12px 15px;">Thank you for contacting us. We will get back to you as soon as possible.</div>'
    //                         );
    //                 $('#name').val("");
    //                 $('#email1').val("");
    //                 $('#message').val("");
    //                 $('#phon').val("");
    //                 $('#email-alert').delay(2000).fadeOut('slow');
    //             }
    //             else if (data == 0) {
    //                 $('#contact-msgs').html(
    //                         '<div id="email-alert" style="color: #f74a4a;font-weight: 100;margin-bottom:10px;border: 1px solid red;margin-top: 7px;padding: 12px 15px;">Your Application Not Submitted</div>'
    //                         );
    //             }


    //         }
    //     });

    // });

    function onlyNumberKey(evt) {

        // Only ASCII charactar in that range allowed 
        var ASCIICode = (evt.which) ? evt.which : evt.keyCode
        if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
            return false;
        return true;
    }
</script>
