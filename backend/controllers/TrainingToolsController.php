<?php

namespace backend\controllers;

use Yii;
use common\models\TrainingTools;
use common\models\TrainingToolsCategory;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

/**
 * TrainingToolsController manages the tools inside a training tools category.
 * Tools are always opened from a category (training-tools-category/view), so every action
 * returns to that category's page.
 */
class TrainingToolsController extends Controller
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
                ],
            ],
        ];
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    /**
     * Adds a tool to the category $category_id.
     */
    public function actionCreate($category_id)
    {
        $category = $this->findCategory($category_id);
        $model = new TrainingTools([
            'category_id' => $category->id,
            'status' => TrainingTools::STATUS_ACTIVE,
            'sort_order' => 0,
        ]);

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $model->category_id = $category->id; // never trust a posted category
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            if ($model->imageFile) {
                $model->image = $model->imageFile->extension;
            }
            if ($model->validate() && $model->save(false)) {
                if ($this->saveImage($model)) {
                    Yii::$app->session->setFlash('success', 'Training tool added successfully');
                    return $this->redirect(['training-tools-category/view', 'id' => $category->id]);
                }
                // The image could not be written: do not keep a tool whose image was lost.
                $model->delete();
                $model->isNewRecord = true;
                $model->addError('imageFile', 'The image could not be saved. Please try again.');
            }
        }

        return $this->render('create', ['model' => $model, 'category' => $category]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldExtension = $model->image;

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            // Keep the current image when no new one is chosen.
            $model->image = $model->imageFile ? $model->imageFile->extension : $oldExtension;

            if ($model->validate() && $model->save(false)) {
                if ($model->imageFile) {
                    if (!$this->saveImage($model)) {
                        $model->addError('imageFile', 'The image could not be saved. Please try again.');
                        $model->image = $oldExtension;
                        $model->save(false);
                        return $this->render('update', ['model' => $model]);
                    }
                    // Extension changed (e.g. png -> webp): remove the previous file.
                    if ($oldExtension && $oldExtension !== $model->image) {
                        $old = TrainingTools::imageDir() . '/' . $model->imageFileName($oldExtension);
                        if (is_file($old)) {
                            @unlink($old);
                        }
                    }
                }
                Yii::$app->session->setFlash('success', 'Training tool updated successfully');
                return $this->redirect(['training-tools-category/view', 'id' => $model->category_id]);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $categoryId = $model->category_id;
        $file = $model->imageFileName() ? TrainingTools::imageDir() . '/' . $model->imageFileName() : null;

        if ($model->delete()) {
            if ($file && is_file($file)) {
                @unlink($file);
            }
            Yii::$app->session->setFlash('success', 'Training tool removed successfully');
        }
        return $this->redirect(['training-tools-category/view', 'id' => $categoryId]);
    }

    /**
     * Writes the uploaded image to frontend/web/images/training-tools/.
     * @return bool
     */
    protected function saveImage(TrainingTools $model)
    {
        if (!$model->imageFile) {
            return true;
        }
        $dir = TrainingTools::imageDir();
        FileHelper::createDirectory($dir, 0775, true);
        return $model->imageFile->saveAs($dir . '/' . $model->imageFileName());
    }

    /**
     * @param integer $id
     * @return TrainingTools
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        if (($model = TrainingTools::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * @param integer $id
     * @return TrainingToolsCategory
     * @throws NotFoundHttpException
     */
    protected function findCategory($id)
    {
        if (($category = TrainingToolsCategory::findOne($id)) !== null) {
            return $category;
        }
        throw new NotFoundHttpException('The requested category does not exist.');
    }
}
