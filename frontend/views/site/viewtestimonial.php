
<?php
/* @var $this yii\web\View */

use yii\helpers\Url;

// Initialize counter in view params if not set
if (!isset($this->params['heading_level'])) {
    $this->params['heading_level'] = 2;
}

// Get current heading level and increment for next render
$i = min($this->params['heading_level'], 6); // Cap at h6
$this->params['heading_level']++;
?>

                    <div class="animBx left">
                        <div class="square"></div>
                        <div class="square1"></div>
                        <div class="square2"></div>
                    </div>
                    <div class="animBx1 right">
                        <div class="square"></div>
                        <div class="square1"></div>
                        <div class="square2"></div>
                    </div>
                    <div class="animBx middle">
                        <div class="square"></div>
                        <div class="square1"></div>
                        <div class="square2"></div>
                    </div>
                    <div class="d_flx">
                        <?php if(isset($model->video_link) && $model->video_link !='') { ?>
                        <div class="lft">
                            <a data-fancybox href="<?=$model->video_link;?>" class="imgBx">
                                <img src="<?= Yii::$app->homeUrl ?>images/video-testimonial/thumb_image<?= Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id) ?>.<?= $model->thumb_image ?>" width="780" height="486" loading="lazy" class="lazy"
                                    alt="<?=$model->image_alt_text;?>">
                                <div class="play_btn">
                                    <img src="<?= Yii::$app->homeUrl ?>assets/images/play_btn.svg" width="122" height="122" loading="lazy"
                                        class="lazy" alt="play button">
                                </div>
                            </a>
                        </div>
                        <?php } ?>
                        <div class="rgt">
                            <div class="content">
                                <?php if(isset($model->title) && $model->title !='') { ?>
                                <?php echo "<h{$i} class=\"title\">{$model->title}</h{$i}>"; ?>
                                <?php } ?>
                                <?php if(isset($model->small_description) && $model->small_description !='') { ?>
                                <div class="sub_title">
                                   <?=$model->small_description;?>
                                </div>
                                <?php } ?>
                                <?php if(isset($model->description) && $model->description !='') { ?>
                                    <?=$model->description;?>
                                <?php } ?>
                                <?php if(isset($model->video_link) && $model->video_link !='') { ?>
                                <a href="<?=$model->video_link;?>" class="u_tubelink hoveranim" aria-label="youtube link" target="_blank">
                                    <span class="icon">
                                        <img src="<?= Yii::$app->homeUrl ?>assets/images/utube.svg" width="30" height="21" loading="lazy"
                                            class="lazy" alt="youtube">
                                    </span>
                                    <span class="text">
                                        WATCH ON YOUTUBE
                                    </span>
                                </a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                
                


