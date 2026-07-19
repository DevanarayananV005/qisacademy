<?php

namespace frontend\controllers;

use Yii;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use common\components\SlugHelper;
use yii\imagine\Image;
use \common\models\ContactEnquiry;
use \common\models\ProfileEvaluation;
use \common\models\JobApplications;
use \common\models\NewsletterSubscription;
use \common\models\TalkToExpert;

class AjaxController extends \yii\web\Controller {

    public function beforeAction($action) {
        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
    }




/**
     * Submit Job application.
     *
     * @return mixed
     */




    public function actionJobApply() {
        $model   = new JobApplications();
       
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
           
            $model->file = UploadedFile::getInstance($model, 'file');
            $imgName=SlugHelper::slug($model->name).'-'.Yii::$app->EncryptDecrypt->encrypt('encrypt',date('Y-m-d H:i:s'));
            $model->file->saveAs(Yii::$app->basePath . '/../frontend/web/images/job-applications/' . $imgName . '.' . $model->file->extension);
            $model->file = $imgName . '.' . $model->file->extension;
            $model->date            =  date('Y-m-d');  
          
            	if( ! empty($model->firstname) ){
		return; //you may add code here to echo an error etc.
	}else {
            if ( $model->validate()  && $model->save()) {
            $this->sendJobMail($model);
                    return 1;
            } else {
                
                return 0;
            }
	}
             }
        
    }
    
        public function sendJobMail($model) {
        $path = Yii::$app->basePath . '/../frontend/web/images/job-applications';
         $imgName=SlugHelper::slug($model->name).'-'.Yii::$app->EncryptDecrypt->encrypt('encrypt',date('Y-m-d H:i:s'));
        $message = Yii::$app->mailer->compose('job-mail', ['model' => $model]) // a view rendering result becomes the message body here
                ->setFrom(['qisacademysmtp@gmail.com' => 'Enquiry From Qis Academy'])
                ->setTo([Yii::$app->params['supportEmail']])
               
                ->attach($path . '/' . $model->file)
                ->setSubject('Enquiry From Qis Academy');
                // ->attach($path . $imgName . '.' . $model->resume->extension);
        $message->send();
        
        return TRUE;
    }
 

}