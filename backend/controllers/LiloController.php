<?php

namespace backend\controllers;

use Yii;
use common\models\Lilo;
use common\models\LiloSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * LiloController implements the CRUD actions for Lilo model.
 */
class LiloController extends Controller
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
     * Lists all Lilo models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new LiloSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Lilo model.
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
     * Creates a new Lilo model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Lilo();

        $model->setScenario('create');
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {

            $main_image = UploadedFile::getInstance($model, 'main_image');
            $model->main_image = $main_image->extension;

            $icon1 = UploadedFile::getInstance($model, 'icon1');
            $model->icon1 = $icon1->extension;

            $icon2 = UploadedFile::getInstance($model, 'icon2');
            $model->icon2 = $icon2->extension;

            $icon3 = UploadedFile::getInstance($model, 'icon3');
            $model->icon3 = $icon1->extension;
            
            if ($model->validate() && $model->save()) {
                $this->Upload($main_image, $icon1, $icon2, $icon3, $model);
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
            $main_image = UploadedFile::getInstance($model, 'main_image');
            $model->main_image = !empty($main_image) ? $main_image->extension : $model_->main_image;

            $icon1 = UploadedFile::getInstance($model, 'icon1');
            $model->icon1 = !empty($icon1) ? $icon1->extension : $model_->icon1;

            $icon2 = UploadedFile::getInstance($model, 'icon2');
            $model->icon2 = !empty($icon2) ? $icon2->extension : $model_->icon2;

            $icon3 = UploadedFile::getInstance($model, 'icon3');
            $model->icon3 = !empty($icon3) ? $icon3->extension : $model_->icon3;

            if ($model->validate() && $model->save()) {
            $this->Upload($main_image, $icon1, $icon2, $icon3, $model);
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
    public function Upload($main_image, $icon1, $icon2, $icon3, $model) {
        $path = Yii::$app->basePath . '/../frontend/web/images/lilo_images';
        FileHelper::createDirectory($path, $mode = 0775, $recursive = true);

        if (!empty($main_image)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'main_image' . $id;
            $main_image->saveAs($path . '/' . $name . '.' . $main_image->extension);
        }

        if (!empty($icon1)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'icon1' . $id;
            $icon1->saveAs($path . '/' . $name . '.' . $icon1->extension);
        }

        if (!empty($icon2)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'icon2' . $id;
            $icon2->saveAs($path . '/' . $name . '.' . $icon2->extension);
        }

        if (!empty($icon3)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'icon3' . $id;
            $icon3->saveAs($path . '/' . $name . '.' . $icon3->extension);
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
        $path = Yii::$app->basePath . '/../frontend/web/images/lilo_images/icon' . $ids . '.' . $model->icon;
        if ($this->findModel($id)->delete()) {
            if (file_exists($path)) {
                unlink($path);
            }
          
            Yii::$app->session->setFlash('success', "Data removed successfully");
        }
        return $this->redirect(['index']);
    }

    /**
     * Finds the Lilo model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Lilo the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Lilo::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
