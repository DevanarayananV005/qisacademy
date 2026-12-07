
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
    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'canonical_name')->textInput(['maxlength' => true]) ?>
    </div>
    
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'image')->fileInput(['maxlength' => true])->hint('Diamension 900 * 600') ?>
    <?php
            if ($model->image != '' && $model->id != "") {
                $image = explode(',', $model->image);
                if (!empty($image)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/cources/image' . $id . '.' . $model->image . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div>
      <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'banner_image')->fileInput(['maxlength' => true])->hint('Diamension : 906 * 603') ?>
    <?php
            if ($model->banner_image != '' && $model->id != "") {
                $banner_image = explode(',', $model->banner_image);
                if (!empty($banner_image)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/cources/banner_image' . $id . '.' . $model->banner_image . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div>
   
     </div> 
    <div class="row">
   <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'main_image_alt')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'banne_image_alt')->textInput(['maxlength' => true]) ?>
    </div>
     </div>
     <div class="row">
       <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon')->fileInput(['maxlength' => true])->hint('Diamension : 42 * 41') ?>
    <?php
            if ($model->icon != '' && $model->id != "") {
                $icon = explode(',', $model->icon);
                if (!empty($icon)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/cources/icon' . $id . '.' . $model->icon . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div>
     <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon_image_alt')->textInput(['maxlength' => true]) ?>
    </div>
     <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'duration')->textInput() ?>
    </div>
    </div> 
    <div class="row">
        
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'home_page_hover_points')->textarea(['rows' => 4])->hint('Topics shown when the home card is opened: one topic per line (the first 6 are shown). On a single line, topics are separated with commas.') ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
    </div>
    </div>
    <div class="row">
        <div class='col-md-12 col-sm-12 col-xs-12 left_padd'>
            <h4>Home page course card</h4>
            <p class="text-muted">How this course appears in the "AI Integrated Job-Oriented Courses" cards on the home page. The card uses the title, image (Course page), duration (hours), image alt, hover points and canonical name above.</p>
        </div>
        <div class='col-md-3 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'home_category')->dropDownList(\common\models\Cources::homeCategoryLabels(), ['prompt' => '- None -'])->hint('Filter group and small tag on the card.') ?>
        </div>
        <div class='col-md-3 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'home_modules_text')->textInput(['maxlength' => true, 'placeholder' => '5 Modules'])->hint('Shown next to the hours, e.g. "5 Modules".') ?>
        </div>
        <div class='col-md-3 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'is_new')->dropDownList([0 => 'No', 1 => 'Yes'])->hint('"New Course" badge and the Latest filter.') ?>
        </div>
        <div class='col-md-3 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'is_trending')->dropDownList([0 => 'No', 1 => 'Yes'])->hint('"Trending" badge and the Trending filter.') ?>
        </div>
    </div>
    <div class="row">
<div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'detail_page_title')->textarea(['rows' => 2]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'description2')->textarea(['rows' => 4]) ?>
    </div>
                <div class='col-md-12 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'job_you_can_apply')->textarea(['rows' => 4]) ?>
    </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon2')->fileInput(['maxlength' => true])->hint('Diamension : 115 * 81') ?>
    <?php
            if ($model->icon2 != '' && $model->id != "") {
                $icon2 = explode(',', $model->icon2);
                if (!empty($icon2)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/cources/icon2' . $id . '.' . $model->icon2 . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div>
     
           <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon3')->fileInput(['maxlength' => true])->hint('Diamension : 115 * 81') ?>
    <?php
            if ($model->icon3 != '' && $model->id != "") {
                $icon3 = explode(',', $model->icon3);
                if (!empty($icon3)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/cources/icon3' . $id . '.' . $model->icon3 . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'image_alt')->textInput(['maxlength' => true]) ?>
    </div>
      <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'image_alt2')->textInput(['maxlength' => true]) ?>
    </div>
    </div>
    <div class="row">





    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title1')->textInput(['maxlength' => true]) ?>
    </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title2')->textInput(['maxlength' => true]) ?>
    </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title1_description')->widget(CKEditor::className(), [
		'options' => ['rows' => 4],
		'preset' => 'custom'
	]) ?>
    </div>
 

        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title3_description')->widget(CKEditor::className(), [
		'options' => ['rows' => 4],
		'preset' => 'custom'
	]) ?>
    </div>
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title3')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'lang_and_tool_count')->textInput() ?>
    </div>


     <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'brochure')->fileInput(['maxlength' => true]) ?>
    <?php
            if ($model->brochure != '' && $model->id != "") {
                $brochure = explode(',', $model->brochure);
                if (!empty($brochure)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo "<a target='_blank' href='" . Yii::$app->homeUrl . '../images/cources/' . $model->brochure . "'>View  Brochure</a>";
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div>
     </div>
     <div class="row">



  <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'meta_title')->textarea(['rows'=>6]) ?>
    </div>
    
    
     <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'meta_keyword')->textarea(['rows'=>6]) ?>
    </div> 
    
    
     
     <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'meta_description')->textarea(['rows'=>6]) ?>
    </div>
    
    
    
     
     <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'other_meta_tags')->textarea(['rows'=>6]) ?>
    </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'status')->dropDownList(['1' => 'Enabled', '0' => 'Disabled']) ?> 
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'sort_order')->textInput() ?>
</div>



<div class="row">
        <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'placement')->textInput(['maxlength' => true]) ?>
        </div>

        <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'average_salary')->textInput(['maxlength' => true]) ?>
        </div>

        <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'batch')->textInput(['maxlength' => true]) ?>
        </div>

        <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'courseDuration')->textInput(['maxlength' => true]) ?>
        </div>



    </div>
    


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
