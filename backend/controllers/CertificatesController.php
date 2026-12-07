<?php

namespace backend\controllers;

use Yii;
use common\models\Certificates;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

/**
 * CertificatesController manages the certificates shown in the "Certificates You Earn" carousel of the home page.
 */
class CertificatesController extends Controller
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

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Certificates::find(),
            'sort' => ['defaultOrder' => ['sort_order' => SORT_ASC, 'id' => SORT_ASC]],
            'pagination' => ['pageSize' => 30],
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate()
    {
        $model = new Certificates([
            'status' => Certificates::STATUS_ACTIVE,
            'sort_order' => (int)Certificates::find()->max('sort_order') + 1,
        ]);

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            if ($model->imageFile) {
                $model->image = $model->imageFile->extension;
            }
            if ($model->validate() && $model->save(false)) {
                if ($this->saveImage($model)) {
                    Yii::$app->session->setFlash('success', 'Certificate added successfully');
                    return $this->redirect(['index']);
                }
                // The image could not be written: do not keep a certificate without its image.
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
                    // Extension changed (e.g. jpeg -> webp): remove the previous file.
                    if ($oldExtension && $oldExtension !== $model->image) {
                        $old = Certificates::imageDir() . '/' . $model->imageFileName($oldExtension);
                        if (is_file($old)) {
                            @unlink($old);
                        }
                    }
                }
                Yii::$app->session->setFlash('success', 'Certificate updated successfully');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $file = $model->imageFileName() ? Certificates::imageDir() . '/' . $model->imageFileName() : null;

        if ($model->delete()) {
            if ($file && is_file($file)) {
                @unlink($file);
            }
            Yii::$app->session->setFlash('success', 'Certificate removed successfully');
        }
        return $this->redirect(['index']);
    }

    /**
     * Writes the uploaded image to frontend/web/images/certificates/.
     * @return bool
     */
    protected function saveImage(Certificates $model)
    {
        if (!$model->imageFile) {
            return true;
        }
        $dir = Certificates::imageDir();
        FileHelper::createDirectory($dir, 0775, true);
        return $model->imageFile->saveAs($dir . '/' . $model->imageFileName());
    }

    /**
     * @param integer $id
     * @return Certificates
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        if (($model = Certificates::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
