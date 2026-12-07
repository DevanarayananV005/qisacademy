<?php

namespace backend\controllers;

use Yii;
use common\models\HomeAbout;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

/**
 * HomeAboutController manages the single "About" record of the home page.
 *
 * - index         : shows the record with View / Update / Delete / status buttons, or "Add Home About" when none exists
 * - create        : adds the record (only possible while none exists)
 * - view, update  : show / edit the record
 * - delete        : removes the record and its image (POST)
 * - toggle-status : switches the record between Active and Inactive (POST)
 */
class HomeAboutController extends Controller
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

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                    'toggle-status' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->render('index', [
            'model' => HomeAbout::find()->orderBy('id')->one(),
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate()
    {
        // Only one record is allowed.
        if (HomeAbout::find()->exists()) {
            return $this->redirect(['index']);
        }

        $model = new HomeAbout(['status' => HomeAbout::STATUS_ACTIVE, 'button_text' => 'See More', 'button_link' => '/about']);
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            if ($model->imageFile) {
                $model->bg_image = $model->imageFile->extension;
            }
            if ($model->validate() && $model->save(false)) {
                if ($this->saveImage($model)) {
                    Yii::$app->session->setFlash('success', 'Home about added successfully');
                    return $this->redirect(['index']);
                }
                // The image could not be written: do not keep a record without its image.
                $model->delete();
                $model->isNewRecord = true;
                $model->addError('imageFile', 'The image could not be saved. Please try again.');
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldExtension = $model->bg_image;

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            // Keep the current image when no new one is chosen.
            $model->bg_image = $model->imageFile ? $model->imageFile->extension : $oldExtension;

            if ($model->validate() && $model->save(false)) {
                if ($model->imageFile) {
                    if (!$this->saveImage($model)) {
                        $model->addError('imageFile', 'The image could not be saved. Please try again.');
                        $model->bg_image = $oldExtension;
                        $model->save(false);
                        return $this->render('update', ['model' => $model]);
                    }
                    // Extension changed (e.g. png -> webp): remove the previous file.
                    if ($oldExtension && $oldExtension !== $model->bg_image) {
                        $old = HomeAbout::imageDir() . '/' . $model->imageFileName($oldExtension);
                        if (is_file($old)) {
                            @unlink($old);
                        }
                    }
                }
                Yii::$app->session->setFlash('success', 'Home about updated successfully');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $file = $model->imageFileName() ? HomeAbout::imageDir() . '/' . $model->imageFileName() : null;

        if ($model->delete()) {
            if ($file && is_file($file)) {
                @unlink($file);
            }
            Yii::$app->session->setFlash('success', 'Home about removed successfully');
        }
        return $this->redirect(['index']);
    }

    public function actionToggleStatus($id)
    {
        $model = $this->findModel($id);
        $model->status = $model->status == HomeAbout::STATUS_ACTIVE ? HomeAbout::STATUS_INACTIVE : HomeAbout::STATUS_ACTIVE;
        if (Yii::$app->SetValues->Attributes($model) && $model->save(false, ['status', 'UB', 'DOU'])) {
            Yii::$app->session->setFlash('success', 'Status changed to ' . $model->getStatusLabel());
        }
        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    /**
     * Writes the uploaded image to frontend/web/images/home-about/.
     * @return bool
     */
    protected function saveImage(HomeAbout $model)
    {
        if (!$model->imageFile) {
            return true;
        }
        $dir = HomeAbout::imageDir();
        FileHelper::createDirectory($dir, 0775, true);
        return $model->imageFile->saveAs($dir . '/' . $model->imageFileName());
    }

    /**
     * @param integer $id
     * @return HomeAbout
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        if (($model = HomeAbout::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
