<?php

namespace backend\controllers;

use Yii;
use common\models\ContactInfo;
use common\models\ContactInfoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * ContactInfoController implements the CRUD actions for ContactInfo model.
 */
class ContactInfoController extends Controller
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
     * Lists all ContactInfo models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ContactInfoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ContactInfo model.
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
     * Creates a new ContactInfo model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new ContactInfo();

        $model->setScenario('create');
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $image = UploadedFile::getInstance($model, 'image');
            $model->image = $image->extension;

            $icon = UploadedFile::getInstance($model, 'icon');
            $model->icon = $icon->extension;

            $logo = UploadedFile::getInstance($model, 'logo');
            $model->logo = $logo->extension;

            if ($model->validate() && $model->save()) {
                $this->Upload($image, $icon, $logo, $model);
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
            $image = UploadedFile::getInstance($model, 'image');
            $model->image = !empty($image) ? $image->extension : $model_->image;

            $icon = UploadedFile::getInstance($model, 'icon');
            $model->icon = !empty($icon) ? $icon->extension : $model_->icon;

            $logo = UploadedFile::getInstance($model, 'logo');
            $model->logo = !empty($logo) ? $logo->extension : $model_->logo;


            if ($model->validate() && $model->save()) {
            $this->Upload($image, $icon, $logo, $model);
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
    public function Upload($image, $icon, $logo, $model) {
        $path = Yii::$app->basePath . '/../frontend/web/images/contact';
        FileHelper::createDirectory($path, $mode = 0775, $recursive = true);
        if (!empty($image)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'image' . $id;
            $image->saveAs($path . '/' . $name . '.' . $image->extension);
        }

        if (!empty($icon)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'icon' . $id;
            $icon->saveAs($path . '/' . $name . '.' . $icon->extension);
        }
        if (!empty($logo)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'logo' . $id;
            $logo->saveAs($path . '/' . $name . '.' . $logo->extension);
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
        $path = Yii::$app->basePath . '/../frontend/web/images/contact/image' . $ids . '.' . $model->image;
        $path2 = Yii::$app->basePath . '/../frontend/web/images/contact/icon' . $ids . '.' . $model->icon;
       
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
     * Finds the ContactInfo model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ContactInfo the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ContactInfo::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
