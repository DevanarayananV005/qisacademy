<style>
     .bDisc ul {
        list-style: disc !important;
        margin-left: 20px !important;
    }

    .accordion-button {
        font-size: 16px;
        /* Reduce text size */
        background: #f7f7f7;
        color: #000;
        font-weight: 600;
        padding: 8px 14px;
        /* Reduce height */
        line-height: 1.2;
        /* Tighten text spacing */
    }

    .accordion-item {
        margin-bottom: 6px;
    }

    .accordion-button:not(.collapsed) {
        background: #5762e2;
        color: #fff;
    }

    .accordion-body ul {
        list-style-type: disc !important;
        margin-left: 22px !important;
        padding-left: 0;
    }

    .accordion-body li {
        margin-bottom: 6px;
    }

    .accordion-body ul.bUlWrap.half li {
        list-style: disc !important;
    }
    
    
    .hide-btn .btnBox {
    display: none !important;
}



  @media only screen and (max-width: 576px) {

    .special-course .coursesPage #PageBanner .imgBox,
    .special-course .coursesDetailPage #PageBanner .imgBox {
        display: block !important;
    }

    .special-course #PageBanner .row .leftSec {
        padding: 0px 11px 43px 18px;
        display: block !important;
    }

}


</style>


<?php 
$specialSlugs = [
    'data-science-course-kerala',
    'embedded-systems-course-kerala',
    'data-analytics-course-kerala'
];

if (in_array($detail->canonical_name, $specialSlugs)) {
    echo '<script>document.body.classList.add("special-course");</script>';
}
?>



<?php
/* @var $this yii\web\View */

use yii\helpers\Url;


if (isset($detail->meta_title) && $detail->meta_title != '') {
    $this->title = $detail->meta_title;
} else {
    $this->title = Yii::$app->params['project_name'];
}


if ($detail->canonical_name == 'artificial-and-machine-language-training-institute') {
    $this->registerMetaTag([
        'name' => 'robots',
        'content' => 'noindex, nofollow'
    ]);
}

?>

<div id="pageWrapper" class="coursesDetailPage">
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
                <img src="<?= Yii::$app->homeUrl ?>assets/images/circle.png" alt="><?=$detail->title?> Banner Image">
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="BannerContent">
                        <h1 class="MainTitle"><?=$detail->detail_page_title?></h1>
                        
                        
                        
                        
                            <?php if (
              $detail->canonical_name == 'data-science-course-kerala' ||
              $detail->canonical_name == 'embedded-systems-course-kerala' ||
              $detail->canonical_name == 'data-analytics-course-kerala'
                          ) : ?>
                       
                         
                         
                            <div class="trust-badges-inline">
                                <span>✔ 100% Placement Rate</span>

                                <span>🎯 1:1 Mentorship Support</span>
                            </div>   <br>
                        <?php endif; ?>
                        
                        
                        
                        
                        
                        <div class="subT"><?=$detail->description2?></div>
                    </div>
                </div>
                <div class="col-md-6 leftSec">
                    <div class="shape3">
                        <img src="<?= Yii::$app->homeUrl ?>assets/images/wave.png" alt="><?=$detail->title?> Wave Image">
                    </div>
                    <div class="imgBox">
                        <span class="bgGra"></span>
                        <img src="<?= Yii::$app->homeUrl ?>images/cources/banner_image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $detail->id) ?>.<?= $detail->banner_image ?>" loading="lazy" class="lazy"
                            data-src="<?= Yii::$app->homeUrl ?>images/cources/banner_image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $detail->id) ?>.<?= $detail->banner_image ?>" alt="<?=$detail->banne_image_alt?>">
                            <div class="ico">
                            <img src="<?= Yii::$app->homeUrl ?>assets/images/bg-logo.png" alt="><?=$detail->title?> BG image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    
              <?php if (
    !empty($detail->courseDuration) ||
    !empty($detail->placement) ||
    !empty($detail->average_salary) ||
    !empty($detail->batch)
): ?>


    <section class="value-proposition-section py-5" id="courseAreas">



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
            <h1 class="text-center mb-4"><b>Why Choose This Course?</b></h1>

            <div class="row text-center g-4">
                <div class="col-md-3 col-6">
                    <div class="vp-box p-3 shadow-sm rounded">
                        <h4 class="fw-bold"><?= $detail->courseDuration ?></h4>
                        <p>Course Duration</p>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="vp-box p-3 shadow-sm rounded">
                        <h4 class="fw-bold"><?= $detail->placement ?></h4>
                        <p>Placement Rate</p>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="vp-box p-3 shadow-sm rounded">
                        <h4 class="fw-bold"><?= $detail->average_salary ?></h4>
                        <p>Average Salary</p>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="vp-box p-3 shadow-sm rounded">
                        <h4 class="fw-bold"><?= $detail->batch ?></h4>
                        <p>Starting Soon</p>
                    </div>
                </div>
            </div><br>

            <div class="btnsec">
                <a class="btn btn-primary btn-lg open-course-modal" data-bs-toggle="modal" data-bs-target="#courseEnquiryModal">
                    <span> Enquire Now</span>
                </a>
            </div>


        </div>
    </section>

    <?php endif; ?>
    
    
    
    
    
    
    
    
    
    
    <section id="courseDetail">
        
        <div class="container">
             <div class="btnBox">
                <a href="<?=Url::toRoute(['site/courses']);?>" class="viewCouseBox">
                    <span>view all</span><br>
                    courses
                </a>
            </div>
            <div class="flxBox">
                <div class="item" data-aos="fade-up">
                    <div class="cDtlsFullBx">
                        <div class="bIcon">
                              <?php 
                            if(!empty($detail->icon2))
                            { ?>
                            <img src="<?= Yii::$app->homeUrl ?>images/cources/icon2<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $detail->id) ?>.<?= $detail->icon2 ?>" alt="<?=$detail->image_alt?>">
                            <?php } else { ?>
                            <img src="<?= Yii::$app->homeUrl ?>assets/images/cDtlsFullIcon-1.png" alt="<?=$detail->title?>">
                            <?php } ?>
                        </div>
                        <div class="bTle">
                            <h2><?=$detail->title1?></h2>
                        </div>
                        <div class="bDisc">
                           <?=$detail->title1_description?>
                        </div>
                    </div>
                </div>
                <div class="item" data-aos="fade-up">
                    <div class="cDtlsFullBx">
                        <div class="bIcon">
                            <?php 
                            if(!empty($detail->icon3))
                            { ?>
                             <img src="<?= Yii::$app->homeUrl ?>images/cources/icon3<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $detail->id) ?>.<?= $detail->icon3 ?>" alt="<?=$detail->image_alt2?>">
                             <?php } else { ?>
                            <svg viewBox="0 0 682.7 610">
                                <g id="g2703" transform="matrix(1.3333333,0,0,-1.3333333,0,682.66667)">
                                    <g id="g2705" transform="translate(292.1709,117.4688)">
                                        <path id="path2707" class="st0" d="M0,27l24.3,24.3" />
                                    </g>
                                    <g id="g2709" transform="translate(295.1479,163.1113)">
                                        <path id="path2711" class="st0" d="M0,27L-24.3,2.7" />
                                    </g>
                                    <g id="g2713">
                                        <g>
                                            <defs>
                                                <rect id="SVGID_1_" x="-85.3" y="-58.3" width="682.7" height="682.7" />
                                            </defs>
                                            <clipPath id="SVGID_00000061443398258906893990000002239665217016383420_">
                                                <use xlink:href="#SVGID_1_" style="overflow:visible;" />
                                            </clipPath>
                                            <g id="g2715"
                                                style="clip-path:url(#SVGID_00000061443398258906893990000002239665217016383420_);">
                                                <g id="g2721" transform="translate(302.375,77.8901)">
                                                    <path id="path2723" class="st0"
                                                        d="M0,27h118.5c24.6,0,44.5,19.9,44.5,44.5v24.7" />
                                                </g>
                                                <g id="g2725" transform="translate(465.3228,321.6069)">
                                                    <path id="path2727" class="st0" d="M0,27v32.1c0,24.6-19.9,44.5-44.5,44.5h-368.9c-24.6,0-44.5-19.9-44.5-44.5v-231.4
                                                    c0-24.6,19.9-44.5,44.5-44.5h108.5" />
                                                </g>
                                                <g id="g2729" transform="translate(7.5,322.7979)">
                                                    <path id="path2731" class="st0"
                                                        d="M0,27c0-44.5,36.1-80.6,80.6-80.6h0.9" />
                                                </g>
                                                <g id="g2733" transform="translate(130.5928,242.2012)">
                                                    <path id="path2735" class="st0" d="M0,27h140.6" />
                                                </g>
                                                <g id="g2737" transform="translate(230.6675,43.9922)">
                                                    <path id="path2739" class="st0" d="M0,27l61.2,61.2c3.5,3.5,3.5,9.2,0,12.7l-20.6,20.6c-3.5,3.5-9.2,3.5-12.7,0l-61.2-61.2
                                                    c-9.2-9.2-9.2-24.1,0-33.3C-24.1,17.8-9.2,17.8,0,27z" />
                                                </g>
                                                <g id="g2741" transform="translate(245.0361,124.9727)">
                                                    <path id="path2743" class="st0" d="M0,27L33.3-6.3" />
                                                </g>
                                                <g id="g2745" transform="translate(470.2935,151.7607)">
                                                    <path id="path2747" class="st0" d="M0,27c-45.6-45.6-119.6-45.6-165.2,0c-45.6,45.6-45.6,119.6,0,165.2
                                                    c45.6,45.6,119.6,45.6,165.2,0C45.6,146.6,45.6,72.6,0,27z" />
                                                </g>
                                                <g id="g2749" transform="translate(468.4004,216.7148)">
                                                    <path id="path2751" class="st0" d="M0,27C-3.2,12.1-10.7-2.2-22.3-13.8c-32.2-32.3-84.5-32.3-116.8,0s-32.2,84.5,0,116.8
                                                    s84.5,32.3,116.8,0C-10.7,91.4-3.3,77.2,0,62.3" />
                                                </g>
                                                <g id="g2753" transform="translate(109.8076,186.854)">
                                                    <path id="path2755" class="st0" d="M0,27L0,27c-11.5,0-20.8,9.3-20.8,20.8v48.3c0,11.5,9.3,20.8,20.8,20.8s20.8-9.3,20.8-20.8
                                                    V47.8C20.8,36.3,11.5,27,0,27z" />
                                                </g>
                                                <g id="g2757" transform="translate(130.5928,223.1934)">
                                                    <path id="path2759" class="st0" d="M0,27h-41.6" />
                                                </g>
                                                <g id="g2761" transform="translate(322.1704,398.2095)">
                                                    <path id="path2763" class="st0"
                                                        d="M0,27v33.6c0,23.8-19.3,43.1-43.1,43.1h-85.4c-23.8,0-43.1-19.3-43.1-43.1V27" />
                                                </g>
                                                <g id="g2765" transform="translate(181.6523,398.2095)">
                                                    <path id="path2767" class="st0"
                                                        d="M0,27v33.6c0,6.7,5.4,12.1,12.1,12.1h85.4c6.7,0,12.1-5.4,12.1-12.1V27" />
                                                </g>
                                            </g>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                           <?php } ?>
                        </div>
                        <div class="bTle">
                            <h2><?=$detail->title2?></h2>
                        </div>
                        <div class="bDisc">
                          <p><?=$detail->job_you_can_apply?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="courseAreas">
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
                <div class="lft scrollfix">
                    <div class="item">
                        <div class="discCard" data-aos="fade-up">
                            <h3 class="bTle"><?=$detail->title3?></h3>
                            <p class="bDisc"><?=$detail->title3_description?></p>
                            <div class="inrCardWrap">
                                <div class="inrCard">
                                    <div class="inrCardlft">
                                        <div class="inrBIcon">
                                            <svg viewBox="0 0 512 512">
                                                <path d="M256,512C114.8,512,0,397.2,0,256S114.8,0,256,0s256,114.8,256,256S397.2,512,256,512z M256,42.7
                                                    C138.4,42.7,42.7,138.4,42.7,256S138.4,469.3,256,469.3S469.3,373.6,469.3,256S373.6,42.7,256,42.7z M362.7,256
                                                    c0-11.8-9.5-21.3-21.3-21.3h-64V128c0-11.8-9.6-21.3-21.3-21.3s-21.3,9.5-21.3,21.3v128c0,11.8,9.6,21.3,21.3,21.3h85.3
                                                    C353.1,277.3,362.7,267.8,362.7,256z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="inrCardrgt">
                                        <div class="inrBCnt">
                                            <h3 class="inrBTle"><?=$detail->duration?> hrs</h3>
                                            <p class="inrBDisc">Learning content</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="inrCard">
                                    <div class="inrCardlft">
                                        <div class="inrBIcon">
                                            <img src="<?= Yii::$app->homeUrl ?>assets/images/wrench-icon.svg" alt="<?=$detail->title?> Icon Image">
                                        </div>
                                    </div>
                                    <div class="inrCardrgt">
                                        <div class="inrBCnt">
                                            <h3 class="inrBTle"><?=$detail->lang_and_tool_count?>+</h3>
                                            <p class="inrBDisc">Languages & Tools</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           <div class="btnWrap">
                                <?php if (!empty($detail->brochure)) : ?>
                                    <a href="#!" class="dwldBtn hoveranim open-brochure-modal"
                                        data-bs-toggle="modal"
                                        data-bs-target="#downloadBrochureModal"
                                        data-brochure="<?= Yii::$app->homeUrl ?>images/cources/<?= $detail->brochure ?>">
                                        <span><?= $titles->brochure_download_title ?></span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php 
                        if(!empty($tools))
                        { ?>
                        <div class="discCard" data-aos="fade-up">
                            <h3 class="bTle">Tools Covered</h3>
                            <div id="toolsCarousel" class="owl-carousel owl-theme">
                           
                            <?php 
                          
                           
                           
                          foreach (array_chunk(explode(',', $tools->tools),12) as $tool) {
                              ?>
                     
                              <div class="item">
                                    <ul class="toolsSlide">
                                   
                                    
                                    <?php
                                        $i = 0;
                                        foreach ($tool as $value) {
                                            
                                    $val = \common\models\Tools::find()->where(['id'=> $value])->one();
                                    if(!empty($val))
                                    {
                                          ?>
                                     
                                        <li>
                                        <img src="<?= Yii::$app->homeUrl ?>images/tools/tools<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $val->id) ?>.<?= $val->tools ?>" alt="<?=$detail->title?> Tools">  
                                        </li>
                                      <?php
                                    }
                                      } ?>
                                    </ul>
                                </div>
                                <?php } ?>
                              
                            
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                
                
<?php if (
    $detail->canonical_name == 'data-science-course-kerala' ||
    $detail->canonical_name == 'embedded-systems-course-kerala' ||
    $detail->canonical_name == 'data-analytics-course-kerala'
) : ?>
       
                 
                    <div class="rgt">
 
                        <div class="accordion" id="learnAccordion">
                     <!--<h1 class="text-center mb-4"><b><?= $titles->what_learn_title ?></b></h1>-->
                     
                     
                     <h1 class="text-center mb-4">
            <b>
                <?php if ($detail->canonical_name == 'data-science-course-kerala') : ?>
                    From learning Python to earning your dream job - we guide you every step
                <?php else : ?>
                    <?= $titles->what_learn_title ?>
                <?php endif; ?>
            </b>
        </h1>


                            <?php $i = 0;
                            foreach ($learn as $value) {
                                $i++; ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading<?= $i ?>">
                                        <button class="accordion-button <?= ($i == 1 ? '' : 'collapsed') ?>"
                                            type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse<?= $i ?>"
                                            aria-expanded="<?= ($i == 1 ? 'true' : 'false') ?>"
                                            aria-controls="collapse<?= $i ?>">
                                            <?= $value->title ?>
                                        </button>
                                    </h2>

                                    <div id="collapse<?= $i ?>"
                                        class="accordion-collapse collapse <?= ($i == 1 ? 'show' : '') ?>"
                                        aria-labelledby="heading<?= $i ?>"
                                        data-bs-parent="#learnAccordion">
                                        <div class="accordion-body">
                                            <ul class="bUlWrap half">
                                                <?= strip_tags($value->points, "<li>") ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        
                          <br>
                        <div class="btnsec">
                            <a class="btn btn-primary btn-lg open-course-modal" data-bs-toggle="modal" data-bs-target="#courseEnquiryModal">
                                <span> Enquire Now</span>
                            </a>
                        </div>

                    </div>

                <?php else: ?>

                 
                
                <div class="rgt">
                    <div class="item">
                        <?php 
                        if(!empty($learn))
                        { ?>
                        <div class="discCard" data-aos="fade-up">
                            <div class="learnDtlsBx">
                                <h2 class="bTle"><?=$titles->what_learn_title?></h2>
                                <?php 
                                foreach($learn as $value)
                                { ?>
                                <div class="learnDtlsInfo">
                                    <div class="infoSec">
                                        <h4 class="infoTle"><?=$value->title?></h4>
                                        <ul class="bUlWrap half">
                                       <?=strip_tags($value->points, "<li>")?> 
                                        </ul>
                                    </div>
                                </div>
                                <?php } ?>
                            
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                
                
                 <?php endif; ?>
                
                
                
                
                
                
                
                
            </div>
        </div>
    </section>
   
<?php if(!empty($studentsays))
                { ?>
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
                            <img src="<?= Yii::$app->homeUrl ?>images/testimonials/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $value->id) ?>.<?= $value->image ?>" alt="<?= $value->name ?>">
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
     <?php } ?>
     
     
<?php if (
    $detail->canonical_name == 'data-science-course-kerala' ||
    $detail->canonical_name == 'embedded-systems-course-kerala'
) : ?>        
        
        <section class="value-proposition-section py-5" id="courseAreas">



            <div class="btnsec">
                <a class="btn btn-primary btn-lg open-course-modal" data-bs-toggle="modal" data-bs-target="#courseEnquiryModal">
                    <span> Enquire Now</span>
                </a>
            </div>



        </section>
    <?php endif; ?>
    
    
    
</div>




<div class="modal fade careerPop" id="downloadBrochureModal" tabindex="-1" aria-labelledby="brochureLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Download Brochure </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="brochureForm">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->csrfToken ?>">
                    <input type="hidden" name="brochure" id="brochureFile">

                    <div class="form-group mb-3">
                        <input type="text" name="name" id="name" class="form-control" placeholder="Name" required>
                    </div>

                    <div class="form-group mb-3">
                        <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
                    </div>

                    <div class="form-group mb-3">
                        <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone" required>
                    </div>
                    <div class="form-group mb-3 d-none" id="otp-div">
                        <input type="text" name="otp" id="otp" class="form-control" placeholder="OTP">
                    </div>
                    
                      <div class="form-group mb-3">
                        <input type="hidden" id="gclid-field" name="gclid-value" class="form-control" placeholder="gclid-value">
                    </div>

                    <!--<div class="form-group mb-3">-->
                    <!--    <textarea name="message" class="form-control" placeholder="Message"></textarea>-->
                    <!--</div>-->

                    <div id="brochure-msg"></div>

                    <button type="submit" id="submit-button" class="btn btn-primary w-100">Submit & Download</button>
                    <button id="reset-form-btn" onclick="resetForm()" class="badge bg-primary mt-2 d-none">Change Number</button>
                </form>
            </div>
        </div>
    </div>
</div>



<!-- SCROLL_MAGIC -->

<script src="//cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.8/ScrollMagic.min.js"
    integrity="sha512-8E3KZoPoZCD+1dgfqhPbejQBnQfBXe8FuwL4z/c8sTrgeDMFEnoyTlH3obB4/fV+6Sg0a0XF+L/6xS4Xx1fUEg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>




<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
    integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
    integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.5.1/gsap.min.js"></script>



<script>
    
 document.addEventListener("DOMContentLoaded", function () {
    const path = window.location.pathname;

    if (
        path.includes("data-science-course-kerala") ||
        path.includes("embedded-systems-course-kerala") ||
        path.includes("data-analytics-course-kerala")
    ) {
        document.body.classList.add("hide-btn");
    }
});


</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    let brochureLink = '';

    const form = document.getElementById('brochureForm');
    const msgBox = document.getElementById('brochure-msg');
    const otpDiv = document.getElementById('otp-div');
    const otpField = document.getElementById('otp');
    const submitButton = document.getElementById('submit-button');
    const resetFormButton = document.getElementById('reset-form-btn');

    // Capture brochure URL when opening modal
    document.querySelectorAll('.open-brochure-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            brochureLink = this.dataset.brochure || '';
            document.getElementById('brochureFile').value = brochureLink;
        });
    });

    // Form submission
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        fetch('<?= Yii::$app->urlManager->createUrl(['site/brochure-enquiry']) ?>', {
            method: 'POST',
            body: new FormData(form)
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                const errors = Array.isArray(data.error)
                    ? data.error.join('<br>')
                    : Object.values(data.error || {}).flat().join('<br>');
                msgBox.innerHTML = `<div class="alert alert-danger">${errors}</div>`;
                return;
            }

            switch (data.action) {
                case 'verify':
                    showOtpStep();
                    break;

                case 'download':
                    resetForm(); // reset everything after success
                    const modalEl = document.getElementById('downloadBrochureModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();

                    const a = document.createElement('a');
                    a.href = brochureLink;
                    a.setAttribute('download', '');
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    break;

                default:
                    console.warn(`Unhandled action: ${data.action}`);
                    break;
            }
        })
        .catch(err => {
            console.error('Request failed:', err);
            msgBox.innerHTML = `<div class="alert alert-danger">Something went wrong. Please try again later.</div>`;
        });
    });

    function showOtpStep() {
        otpDiv.classList.remove('d-none');
        otpField.required = true;
        resetFormButton.classList.remove('d-none');

        submitButton.innerHTML = 'Verify OTP & Download';
        submitButton.disabled = true;

        ['name', 'phone', 'email'].forEach(id => {
            const field = document.getElementById(id);
            if (field) {
                field.readOnly = true;
                field.classList.add('bg-light');
            }
        });

        otpField.addEventListener('keyup', function () {
            submitButton.disabled = !/^\d{6}$/.test(otpField.value);
        });
    }

    function resetForm() {
        form.reset();
        resetFormButton.classList.add('d-none');
        msgBox.innerHTML = '';
        otpDiv.classList.add('d-none');
        otpField.required = false;
        otpField.value = '';

        ['name', 'phone', 'email'].forEach(id => {
            const field = document.getElementById(id);
            if (field) {
                field.readOnly = false;
                field.classList.remove('bg-light');
            }
        });

        submitButton.innerHTML = 'Submit';
        submitButton.disabled = false;
    }

    // expose resetForm globally if needed
    window.resetForm = resetForm;
});
</script>



<script>
    // Extract gclid from URL
    var urlParams = new URLSearchParams(window.location.search);
    var gclid = urlParams.get("gclid");
 

    if (gclid) {
      // Set gclid to hidden input
      document.getElementById("gclid-field").value = gclid;

    
     
    }
</script>









<script>


//  hidebutton

$(document).ready(function() {
    var controller = new ScrollMagic.Controller();

    var scene = new ScrollMagic.Scene({
            triggerElement: '#courseDetail',
            triggerHook: 0.5
        })
        .setClassToggle('#courseDetail', 'isVisible')
        .on("enter", function() {
            $('.btnBox').addClass('show')
        })

        // scene.on("leave", function(event) {
        //     alert("Scene left.");
        // })

        .reverse(true)
        .addTo(controller);




});
$(document).ready(function() {
    var controller = new ScrollMagic.Controller();

    var scene1 = new ScrollMagic.Scene({
            triggerElement: '#testimonial',
            triggerHook: 0.9
        })
        .setClassToggle('#testimonial', 'isVisible')
        .on("enter", function() {
            $('#courseDetail .btnBox').removeClass('show')

        })

        scene1.on("leave", function(event) {
            $('#courseDetail .btnBox').addClass('show')
        })

        .reverse(true)
        .addTo(controller);




});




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
// Tools slider 
$('#toolsCarousel').owlCarousel({
    loop: false,
    margin: 0,
    nav: false,
    dots: true,
    responsive: {
        0: {
            items: 1
        },
        600: {
            items: 1
        },
        1000: {
            items: 1,
        }
    }
});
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
