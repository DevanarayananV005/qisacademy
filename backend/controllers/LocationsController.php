<?php

namespace backend\controllers;

use Yii;
use common\models\Locations;
use common\models\LocationsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use yii\filters\VerbFilter;

class LocationsController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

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

    public function actionIndex()
    {
        $searchModel = new LocationsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new Locations();
        $model->setScenario('create');

        if ($model->load(Yii::$app->request->post())) {
            $image = UploadedFile::getInstance($model, 'why_choose_image');
            $model->why_choose_image = $image ? $image->extension : null;

            if ($model->validate() && $model->save()) {
                $this->uploadImage($image, $model);
                Yii::$app->session->setFlash('success', "Location added successfully.");
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldModel = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            $image = UploadedFile::getInstance($model, 'why_choose_image');
            $model->why_choose_image = $image ? $image->extension : $oldModel->why_choose_image;

            if ($model->validate() && $model->save()) {
                $this->uploadImage($image, $model);
                Yii::$app->session->setFlash('success', "Location updated successfully.");
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        $imagePath = Yii::$app->basePath . '/../frontend/web/images/locations/location' . $id . '.' . $model->why_choose_image;

        if ($model->delete() && file_exists($imagePath)) {
            unlink($imagePath);
        }

        Yii::$app->session->setFlash('success', "Location removed successfully.");
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Locations::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }

    protected function uploadImage($image, $model)
    {
        if ($image) {
            $path = Yii::$app->basePath . '/../frontend/web/images/locations';
            FileHelper::createDirectory($path, 0775, true);
            $name = 'location' . $model->id;
            $image->saveAs($path . '/' . $name . '.' . $image->extension);
        }
    }
}
