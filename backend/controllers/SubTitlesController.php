<?php

namespace backend\controllers;

use Yii;
use common\models\SubTitles;
use common\models\SubTitlesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * SubTitlesController implements the CRUD actions for SubTitles model.
 */
class SubTitlesController extends Controller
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
     * Lists all SubTitles models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SubTitlesSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single SubTitles model.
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
     * Creates a new SubTitles model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new SubTitles();
        $model->setScenario('create');
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $lilo_image = UploadedFile::getInstance($model, 'lilo_image');
            $model->lilo_image = $lilo_image->extension;

            $faq_image = UploadedFile::getInstance($model, 'faq_image');
            $model->faq_image = $faq_image->extension;

            if ($model->validate() && $model->save()) {
                $this->Upload($lilo_image, $faq_image, $model);
                Yii::$app->session->setFlash('success', "Data added successfully");
                return $this->redirect(['index']);
            }
        }
        return $this->render('create', [
                    'model' => $model,
        ]);
    }
     /**
     * Updates an existing Blog model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model_ = $this->findModel($id);
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $lilo_image = UploadedFile::getInstance($model, 'lilo_image');
            $model->lilo_image = !empty($lilo_image) ? $lilo_image->extension : $model_->lilo_image;

            $faq_image = UploadedFile::getInstance($model, 'faq_image');
            $model->faq_image = !empty($faq_image) ? $faq_image->extension : $model_->faq_image;

            if ($model->validate() && $model->save()) {
            $this->Upload($lilo_image, $faq_image, $model);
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
    public function Upload($lilo_image, $faq_image, $model) {
        $path = Yii::$app->basePath . '/../frontend/web/images/lilo_images';
        $path2 = Yii::$app->basePath . '/../frontend/web/images/faq_images';
        FileHelper::createDirectory($path, $mode = 0775, $recursive = true);
        if (!empty($lilo_image)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'lilo_image' . $id;
            $lilo_image->saveAs($path . '/' . $name . '.' . $lilo_image->extension);
        }
        if (!empty($faq_image)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'faq_image' . $id;
            $faq_image->saveAs($path2 . '/' . $name . '.' . $faq_image->extension);
        }
       
        return TRUE;
    }

    /**
     * Deletes an existing Blog model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $ids = Yii::$app->EncryptDecrypt->encrypt('encrypt', $id);
        $path = Yii::$app->basePath . '/../frontend/web/images/lilo_images/lilo_image' . $ids . '.' . $model->lilo_image;
        if ($this->findModel($id)->delete()) {
            if (file_exists($path)) {
                unlink($path);
            }
          
            Yii::$app->session->setFlash('success', "Data removed successfully");
        }
        return $this->redirect(['index']);
    }

    /**
     * Finds the SubTitles model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return SubTitles the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = SubTitles::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
