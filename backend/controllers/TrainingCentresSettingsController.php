<?php

namespace backend\controllers;

use Yii;
use common\models\TrainingCentresSettings;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\UploadedFile;

/**
 * TrainingCentresSettingsController edits the heading texts and the Google logo of the
 * "IT Training Centres Across Kerala" section (a single record).
 */
class TrainingCentresSettingsController extends Controller
{
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        if (Yii::$app->user->isGuest) {
            $this->redirect(['/site/index']);
            return false;
        }
        return true;
    }

    public function actionUpdate()
    {
        $model = TrainingCentresSettings::current();
        $oldExtension = $model->google_logo;

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $model->logoFile = UploadedFile::getInstance($model, 'logoFile');
            // Keep the current logo when no new one is chosen.
            $model->google_logo = $model->logoFile ? strtolower($model->logoFile->extension) : $oldExtension;

            if ($model->validate() && $model->save(false)) {
                if ($model->logoFile) {
                    $dir = TrainingCentresSettings::imageDir();
                    FileHelper::createDirectory($dir, 0775, true);
                    if (!$model->logoFile->saveAs($dir . '/' . $model->logoFileName())) {
                        $model->google_logo = $oldExtension;
                        $model->save(false);
                        $model->addError('logoFile', 'The logo could not be saved. Please try again.');
                        return $this->render('update', ['model' => $model]);
                    }
                    if ($oldExtension && $oldExtension !== $model->google_logo) {
                        $old = $dir . '/' . $model->logoFileName($oldExtension);
                        if (is_file($old)) {
                            @unlink($old);
                        }
                    }
                }
                Yii::$app->session->setFlash('success', 'Section content updated successfully');
                return $this->redirect(['/training-centres/index']);
            }
        }

        return $this->render('update', ['model' => $model]);
    }
}
