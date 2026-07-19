<?php
/* @var $this yii\web\View */

use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\widgets\ListView;
use yii\helpers\Html;
if (isset($meta_tags->meta_title) && $meta_tags->meta_title != '') {
    $this->title = $meta_tags->meta_title;
} else {
    $this->title = Yii::$app->params['project_name'];
}
$model  = new \common\models\JobApplications();
?>

<div id="pageWrapper" class="careerPage">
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
        <img src="<?= Yii::$app->homeUrl ?>assets/images/circle.png" alt="Career Page Circle Image">
    </div>
    <?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success alert-dismissable">
         <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
         <?= Yii::$app->session->getFlash('success') ?>
    </div>
<?php endif; ?>
    <div class="row">
        <div class="col-md-6">
            <div class="BannerContent">
                <h1 class="MainTitle"><?=$banner->page_name?></h1>
                <div class="subT"><?=$banner->caption?> </div>
            </div>
        </div>
        <div class="col-md-6 leftSec">
            <div class="shape3">
                <img src="<?= Yii::$app->homeUrl ?>assets/images/wave.png" alt="Career Page Wave Image">
            </div>
            <div class="imgBox">
                <span class="bgGra"></span>
                <img src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" loading="lazy" class="lazy"
                    data-src="<?= Yii::$app->homeUrl ?>images/banner-images/image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $banner->id) ?>.<?= $banner->image ?>" alt="<?= $banner->image_alt ?>">
                <div class="ico">
                    <img src="<?= Yii::$app->homeUrl ?>assets/images/bg-logo.png" alt="Career Page Logo Image">
                </div>
            </div>
        </div>
    </div>
</div>
</section>
    <section id="careers">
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
                <?php 
                foreach($careers as $value)
                { ?>
                <div class="col-md-6">
                    <div class="carrerBox" data-aos="fade-up">
                        <div class="mainTxt"><?=$value->job_title?></div>
                        <p><?=$value->job_description?>
                        </p>
                        <div class="contentBox">
                            <ul>
                                <li>
                                    <div class="icon">
                                        <svg viewBox="0 0 341.3 512.4">
                                            <path
                                                d="M341.3,171C341.5,76.8,265.3,0.2,171,0S0.2,76,0,170.3c-0.1,41.7,15.1,82,42.7,113.3V459c0,29.5,23.9,53.3,53.3,53.3
                                            c12.1,0,23.9-4.1,33.3-11.7l34.7-27.7c3.9-3.1,9.4-3.1,13.3,0l34.7,27.7c23,18.4,56.6,14.7,75-8.3c7.6-9.5,11.7-21.2,11.7-33.3
                                            V283.6C326.2,252.5,341.3,212.5,341.3,171z M170.7,43c70.7,0,128,57.3,128,128s-57.3,128-128,128s-128-57.3-128-128
                                            C42.7,100.4,100,43.1,170.7,43z M250,468.6c-3.7,1.8-8.1,1.3-11.3-1.3L204,439.6c-19.5-15.7-47.2-15.7-66.6,0l-34.7,27.7
                                            c-4.6,3.7-11.3,3-15-1.6c-1.5-1.9-2.3-4.2-2.3-6.6V318.6c52.7,30.8,117.9,30.8,170.7,0V459C256,463.1,253.7,466.9,250,468.6z" />
                                        </svg>
                                    </div>
                                    <span>Experience: <?=$value->experience?></span>
                                </li>
                                <li>
                                    <div class="icon">
                                        <svg viewBox="0 0 512 512">
                                            <path d="M256,512C114.8,512,0,397.2,0,256S114.8,0,256,0s256,114.8,256,256S397.2,512,256,512z M256,42.7
                                            C138.4,42.7,42.7,138.4,42.7,256S138.4,469.3,256,469.3S469.3,373.6,469.3,256S373.6,42.7,256,42.7z M362.7,256
                                            c0-11.8-9.5-21.3-21.3-21.3h-64V128c0-11.8-9.6-21.3-21.3-21.3s-21.3,9.5-21.3,21.3v128c0,11.8,9.6,21.3,21.3,21.3h85.3
                                            C353.1,277.3,362.7,267.8,362.7,256z" />
                                        </svg>
                                    </div>
                                    <span><?php if($value->full_part=="ftime"){ echo "Fulltime Job";} else { echo "Part Time Job"; } ?></span>
                                </li>
                                <li>
                                    <div class="icon">
                                        <svg viewBox="0 0 428.8 512">
                                            <g id="_01_align_center">
                                                <path d="M214.4,512l-14.9-12.7C179,482.1,0,327.5,0,214.4C0,96,96,0,214.4,0s214.4,96,214.4,214.4c0,113.1-179,267.7-199.4,284.9
                                                L214.4,512z M214.4,46.4c-92.8,0.1-167.9,75.3-168,168c0,71,110.1,184.5,168,236.5c57.9-52,168-165.5,168-236.5
                                                C382.3,121.6,307.1,46.5,214.4,46.4z" />
                                                <path
                                                    d="M214.4,299.4c-46.9,0-85-38-85-85s38-85,85-85s85,38,85,85S261.3,299.4,214.4,299.4z M214.4,171.9
                                                c-23.5,0-42.5,19-42.5,42.5s19,42.5,42.5,42.5s42.5-19,42.5-42.5S237.8,171.9,214.4,171.9z" />
                                            </g>
                                        </svg>

                                    </div>
                                    <span><?=$value->location?></span>
                                </li>
                            </ul>
                        </div>
                        <a href="#!" data-bs-toggle="modal" data-bs-target="#career"
                            class="learmore hoveranim Aplybtn" data-id="<?=$value->id?>"><span>Apply
                                Now</span> </a>

                    </div>
                </div>

                <div class="modal fade careerPop" id="career" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Apply Now
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                   
                    <?php $form = ActiveForm::begin(['options' => ['class'=> 'job-apply']]); ?>
                        <div class="row">
                            <div class="col-lg-12">
                             <?= $form->field($model, 'firstname')->textInput(['class' => 'hide-robot'])->label(false) ?>
                            <?= $form->field($model, 'job_id')->hiddenInput()->label(false) ?>
                               
                                <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'placeholder'=> 'Name','required'=>true])->label(false) ?>
                            </div>
                            <div class="col-lg-12">
                               
                                <?= $form->field($model, 'email')->textInput(['type'=>'email', 'maxlength' => true, 'placeholder'=> 'Email','required'=>true])->label(false) ?>
                            </div>
                            <div class="col-lg-12">
                               
                                <?= $form->field($model, 'phone')->textInput(['type' => 'number','maxlength' => '12', 'placeholder'=> 'Phone','required'=>true])->label(false) ?>
                            </div>
                            <div class="col-lg-12">
                                <div class="fileUploadInput">
                                    <div class="form-group required">
                                        <label for="file-upload" class="custom-file-upload">
                                            <i class="fa fa-cloud-upload"></i> Upload Image
                                        </label>
                                      
                                            <?= $form->field($model, 'file')->fileInput(['maxlength' => true, 'placeholder'=> 'Resume', 'accept' => 'application/pdf,application/doc','required'=>true])->label(false) ?>
                                    </div>
                                    <svg viewBox="0 0 455.9 512">
                                        <defs>
                                        </defs>
                                        <path fill="#4D4B58" d="M418.6,37.3c-49.7-49.7-130.6-49.7-180.4,0L48.3,227.2c-5.9,5.9-5.9,15.4,0,21.2s15.4,5.9,21.2,0L259.5,58.5
                                              c36.9-36.8,101.1-36.8,137.9,0c38,38,38,99.9,0,137.9L132.2,464.6c-22.7,22.7-62.2,22.7-84.9,0c-23.4-23.4-23.4-61.5,0-84.9
                                              l254.6-257.6c8.5-8.5,23.3-8.5,31.8,0c8.8,8.8,8.8,23.1,0,31.8l-244,247c-5.1,5.1-5.1,16.2,0,21.2c5.9,5.9,15.4,5.9,21.2,0l244-247
                                              c20.5-20.5,20.5-53.8,0-74.3c-19.8-19.8-54.4-19.8-74.3,0L26.1,358.5c-34.8,34.8-34.8,92.5,0,127.3c17,17,39.6,26.2,63.7,26.2
                                              s46.7-9.2,63.7-26.2l265.2-268.2C468.3,167.9,468.3,87,418.6,37.3z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div id="job-msgs"></div>
                            <button class="send hoveranim"><span>Apply</span></button>
                           
                        </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
   



                <?php } ?>
               
            

            </div>

        </div>
    </section>

   

</div>
    <script>
    $(document).on('click', '.Aplybtn',function(){
        
        $('#jobapplications-job_id').val($(this).data('id'))
    })
    // $('.fileUploadInput .help-block').on('DOMSubtreeModified', function() {
    //     $('.field-jobapplications-resume #jobapplications-resume-error').text($(this).hide().text())
    // })

    $('.job-apply').on('submit', function (e) {
   e.preventDefault();
 

    var formData = new FormData($(this)[0]);

    
    $.ajax({
        url: '<?= Yii::$app->homeUrl; ?>ajax/job-apply',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (data)
    {

        if (data == 1) {
           
            $('#job-msgs').html(
            '<div id="email-alert" style="color: #f74a4a;font-weight: 100;margin-bottom:10px;border: 1px solid black;margin-top: 7px;padding: 12px 15px;">You Applied for the Job successfully.</div>'
            );
          
            $('#email-alert').delay(2000).fadeOut('slow');
            $('#career').delay(2000).fadeOut('slow');
            $('.modal-backdrop').remove();
            $('.job-apply')[0].reset();
            $('body').css('overflow', 'auto');
            // $('#myModal').modal('hide');
            
        }
        else if (data == 0) {
            $('#job-msgs').html(
                    '<div id="email-alert" style="color: #f74a4a;font-weight: 100;margin-bottom:10px;border: 1px solid red;margin-top: 7px;padding: 12px 15px;">Your Application Not Submitted</div>'
                    );
        }


    }
       
    });
    return false;
});

    $('#jobapplications-resume').change(function () {
            var i = $(this).prev('label').clone();
            var file = $('#jobapplications-resume')[0].files[0].name;
            $(this).prev('label').text(file);
        });
</script>
