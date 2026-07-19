<?php

use yii\helpers\Url;
?>
 

<div class="container py-5 text-center" style="margin-top: 80px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="p-5 rounded shadow" style="background-color: #f8f9fa;">
                <h2 class="mb-3 text-success">Thank You!</h2>
                <p class="lead mb-4">Your course enquiry has been submitted successfully.<br>We’ll get back to you shortly.</p>
                <a href="<?= Url::to(['/site/index']) ?>" class="btn btn-primary mt-3">Back to Home</a>
            </div>
        </div>
    </div>
</div>