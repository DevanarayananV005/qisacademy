<?php

namespace backend\controllers;

use Yii;
use common\models\SuccessStories;
use common\models\SuccessStoriesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
/**
 * SuccessStoriesController implements the CRUD actions for SuccessStories model.
 */
class SuccessStoriesController extends Controller
{
    
                /**
     * before action
     */
    
         public function beforeAction($action) {
        if (!parent::beforeAction($action)) {
            return false;
        }
        if (Yii::$app->user->isGuest) {
            $this->redirect(['/site/index']);
            return false;
        }
        return true;
    }
    /**
     * {@inheritdoc}
     */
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

    /**
     * Lists all SuccessStories models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SuccessStoriesSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single SuccessStories model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new SuccessStories model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new SuccessStories();

        $model->setScenario('create');
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $thump_image = UploadedFile::getInstance($model, 'thump_image');
            $model->thump_image = $thump_image->extension;
            $video = UploadedFile::getInstance($model, 'video');
            $model->video = $video->extension;
            if ($model->validate() && $model->save()) {
                $this->Upload($thump_image, $video, $model);
                Yii::$app->session->setFlash('success', "Data added successfully");
                return $this->redirect(['index']);
            }
        }
        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing BannerImages model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model_ = $this->findModel($id);
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $thump_image = UploadedFile::getInstance($model, 'thump_image');
            $model->thump_image = !empty($thump_image) ? $thump_image->extension : $model_->thump_image;
            $video = UploadedFile::getInstance($model, 'video');
            $model->video = !empty($video) ? $video->extension : $model_->video;

            if ($model->validate() && $model->save()) {
            $this->Upload($thump_image, $video, $model);
                Yii::$app->session->setFlash('success', "Data updated successfully");
                return $this->redirect(['update', 'id' => $model->id]);
            }
            return $this->redirect(['view', 'id' => $model->id]);
            } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }
    public function Upload($thump_image, $video, $model) {
        $path = Yii::$app->basePath . '/../frontend/web/images/success-stories';
        FileHelper::createDirectory($path, $mode = 0775, $recursive = true);
        if (!empty($thump_image)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'thump_image' . $id;
            $thump_image->saveAs($path . '/' . $name . '.' . $thump_image->extension);
        }
        if (!empty($video)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'video' . $id;
            $video->saveAs($path . '/' . $name . '.' . $video->extension);
        }
      
        return TRUE;
    }

    /**
     * Deletes an existing BannerImages model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $ids = Yii::$app->EncryptDecrypt->encrypt('encrypt', $id);
        $path = Yii::$app->basePath . '/../frontend/web/images/success-stories/thump_image' . $ids . '.' . $model->thump_image;
        $path2 = Yii::$app->basePath . '/../frontend/web/images/success-stories/video' . $ids . '.' . $model->video;
        if ($this->findModel($id)->delete()) {
            if (file_exists($path)) {
                unlink($path);
            }
            if (file_exists($path2)) {
                unlink($path2);
            }
         
          
            Yii::$app->session->setFlash('success', "Data removed successfully");
        }
        return $this->redirect(['index']);
    }

    /**
     * Finds the SuccessStories model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return SuccessStories the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = SuccessStories::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
