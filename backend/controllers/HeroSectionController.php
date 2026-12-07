<?php

namespace backend\controllers;

use Yii;
use common\models\HeroSection;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\UploadedFile;

/**
 * HeroSectionController manages the single hero section record of the home page.
 *
 * - index  : shows the hero section, or an "Add Hero Section" button when there is none
 * - create : adds the hero section (only possible while none exists)
 * - update : edits the existing hero section
 */
class HeroSectionController extends Controller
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
                'actions' => [],
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->render('index', [
            'model' => HeroSection::find()->orderBy('id')->one(),
        ]);
    }

    public function actionCreate()
    {
        // Only one hero section is allowed.
        if (HeroSection::find()->exists()) {
            return $this->redirect(['update']);
        }

        $model = new HeroSection();
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            if ($model->imageFile) {
                $model->hero_image = $model->imageFile->extension;
            }
            if ($model->validate() && $model->save(false)) {
                if ($this->saveImage($model)) {
                    Yii::$app->session->setFlash('success', 'Hero section added successfully');
                    return $this->redirect(['index']);
                }
                // The image could not be written: do not leave a record without its image.
                $model->delete();
                $model->isNewRecord = true;
                $model->addError('imageFile', 'The image could not be saved. Please try again.');
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate()
    {
        $model = HeroSection::find()->orderBy('id')->one();
        if ($model === null) {
            return $this->redirect(['create']);
        }
        $oldExtension = $model->hero_image;

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            // Keep the current image when no new one is chosen.
            $model->hero_image = $model->imageFile ? $model->imageFile->extension : $oldExtension;

            if ($model->validate() && $model->save(false)) {
                if ($model->imageFile) {
                    if (!$this->saveImage($model)) {
                        $model->addError('imageFile', 'The image could not be saved. Please try again.');
                        $model->hero_image = $oldExtension;
                        $model->save(false);
                        return $this->render('update', ['model' => $model]);
                    }
                    // Extension changed (e.g. png -> webp): remove the previous file.
                    if ($oldExtension && $oldExtension !== $model->hero_image) {
                        $old = HeroSection::imageDir() . '/' . $model->imageFileName($oldExtension);
                        if (is_file($old)) {
                            @unlink($old);
                        }
                    }
                }
                Yii::$app->session->setFlash('success', 'Hero section updated successfully');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    /**
     * Writes the uploaded image to frontend/web/images/hero-section/.
     * @return bool
     */
    protected function saveImage(HeroSection $model)
    {
        if (!$model->imageFile) {
            return true;
        }
        $dir = HeroSection::imageDir();
        FileHelper::createDirectory($dir, 0775, true);
        return $model->imageFile->saveAs($dir . '/' . $model->imageFileName());
    }
}
