<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $model common\models\Slider */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="slider-form form-inline">
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'main_title')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'main_subtitle')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'main_image')->fileInput(['maxlength' => true])->hint('Diamension : 1194 * 901') ?>
    <?php
            if ($model->main_image != '' && $model->id != "") {
                $main_image = explode(',', $model->main_image);
                if (!empty($main_image)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/lilo_images/main_image' . $id . '.' . $model->main_image . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div>

    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'main_image_alt')->textInput(['maxlength' => true]) ?>
    </div>
    </div>
    <div class="row">
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title1')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'subtitle1')->textInput(['maxlength' => true]) ?>
    </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title2')->textInput(['maxlength' => true]) ?>
    </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'subtitle2')->textInput(['maxlength' => true]) ?>
    </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title3')->textInput(['maxlength' => true]) ?>
    </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'subtitle3')->textInput(['maxlength' => true]) ?>
    </div>
    </div>
    <div class="row">
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon1')->fileInput(['maxlength' => true])->hint('Diamension : 60 * 52') ?>
    <?php
            if ($model->icon1 != '' && $model->id != "") {
                $icon1 = explode(',', $model->icon1);
                if (!empty($icon1)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/lilo_images/icon1' . $id . '.' . $model->icon1 . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div>

    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon1_alt')->textInput(['maxlength' => true]) ?>
    </div>
    </div>
    <div class="row">

    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon2')->fileInput(['maxlength' => true])->hint('Diamension : 60 * 52') ?>
    <?php
            if ($model->icon2 != '' && $model->id != "") {
                $icon2 = explode(',', $model->icon2);
                if (!empty($icon2)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/lilo_images/icon2' . $id . '.' . $model->icon2 . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon2_alt')->textInput(['maxlength' => true]) ?>
    </div>
    </div>
    <div class="row">

    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon3')->fileInput(['maxlength' => true])->hint('Diamension : 60 * 52') ?>
    <?php
            if ($model->icon3 != '' && $model->id != "") {
                $icon3 = explode(',', $model->icon3);
                if (!empty($icon3)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/lilo_images/icon3' . $id . '.' . $model->icon3 . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon3_alt')->textInput(['maxlength' => true]) ?>
    </div>
   
    <!-- <?= $form->field($model, 'CB')->textInput() ?>

    <?= $form->field($model, 'UB')->textInput() ?>

    <?= $form->field($model, 'DOC')->textInput() ?>

    <?= $form->field($model, 'DOU')->textInput() ?> -->

    <div class="row">
        <div class='col-md-12 col-sm-12 col-xs-12'>
            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-block btn-success btn-sm', 'style' => 'float:right;']) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
