<?php

namespace backend\controllers;

use Yii;
use common\models\TrainingCentres;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

/**
 * TrainingCentresController manages the centres of the "IT Training Centres Across Kerala" map on the home page.
 */
class TrainingCentresController extends Controller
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
            'query' => TrainingCentres::find(),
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
        $model = new TrainingCentres([
            'status' => TrainingCentres::STATUS_ACTIVE,
            'zoom' => 14,
            'sort_order' => (int)TrainingCentres::find()->max('sort_order') + 1,
        ]);

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $this->loadPhotos($model, []);
            if ($model->validate() && $model->save(false)) {
                if ($this->savePhotos($model)) {
                    Yii::$app->session->setFlash('success', 'Training centre added successfully');
                    return $this->redirect(['index']);
                }
                // A photo could not be written: do not keep a half-saved centre.
                $this->deletePhotoFiles($model);
                $model->delete();
                $model->isNewRecord = true;
                $model->addError('photoFile1', 'A photo could not be saved. Please try again.');
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $old = [1 => $model->photo1, 2 => $model->photo2, 3 => $model->photo3];

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $this->loadPhotos($model, $old);

            if ($model->validate() && $model->save(false)) {
                if (!$this->savePhotos($model)) {
                    $model->photo1 = $old[1];
                    $model->photo2 = $old[2];
                    $model->photo3 = $old[3];
                    $model->save(false);
                    $model->addError('photoFile1', 'A photo could not be saved. Please try again.');
                    return $this->render('update', ['model' => $model]);
                }
                // Extension changed (e.g. jpg -> webp): remove the previous file.
                for ($n = 1; $n <= 3; $n++) {
                    $new = $model->{'photo' . $n};
                    if ($model->{'photoFile' . $n} && $old[$n] && $old[$n] !== $new) {
                        $file = TrainingCentres::imageDir() . '/' . $model->photoFileName($n, $old[$n]);
                        if (is_file($file)) {
                            @unlink($file);
                        }
                    }
                }
                Yii::$app->session->setFlash('success', 'Training centre updated successfully');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $files = [];
        for ($n = 1; $n <= 3; $n++) {
            if ($model->photoFileName($n)) {
                $files[] = TrainingCentres::imageDir() . '/' . $model->photoFileName($n);
            }
        }

        if ($model->delete()) {
            foreach ($files as $file) {
                if (is_file($file)) {
                    @unlink($file);
                }
            }
            Yii::$app->session->setFlash('success', 'Training centre removed successfully');
        }
        return $this->redirect(['index']);
    }

    /**
     * Reads the three uploaded photos; a photo that is not re-uploaded keeps its current extension.
     */
    protected function loadPhotos(TrainingCentres $model, array $old)
    {
        for ($n = 1; $n <= 3; $n++) {
            $file = UploadedFile::getInstance($model, 'photoFile' . $n);
            $model->{'photoFile' . $n} = $file;
            if ($file) {
                $model->{'photo' . $n} = strtolower($file->extension);
            } else {
                $model->{'photo' . $n} = isset($old[$n]) ? $old[$n] : null;
            }
        }
    }

    /**
     * Writes the uploaded photos to frontend/web/images/training-centres/.
     * @return bool
     */
    protected function savePhotos(TrainingCentres $model)
    {
        $dir = TrainingCentres::imageDir();
        FileHelper::createDirectory($dir, 0775, true);
        for ($n = 1; $n <= 3; $n++) {
            $file = $model->{'photoFile' . $n};
            if ($file && !$file->saveAs($dir . '/' . $model->photoFileName($n))) {
                return false;
            }
        }
        return true;
    }

    protected function deletePhotoFiles(TrainingCentres $model)
    {
        for ($n = 1; $n <= 3; $n++) {
            $name = $model->photoFileName($n);
            if ($name && is_file(TrainingCentres::imageDir() . '/' . $name)) {
                @unlink(TrainingCentres::imageDir() . '/' . $name);
            }
        }
    }

    /**
     * @param integer $id
     * @return TrainingCentres
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        if (($model = TrainingCentres::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
