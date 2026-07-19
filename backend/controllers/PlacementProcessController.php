<?php

namespace backend\controllers;

use Yii;
use common\models\PlacementProcess;
use common\models\PlacementProcessSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * PlacementProcessController implements the CRUD actions for PlacementProcess model.
 */
class PlacementProcessController extends Controller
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
     * Lists all PlacementProcess models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new PlacementProcessSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PlacementProcess model.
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
     * Creates a new PlacementProcess model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new PlacementProcess();

        $model->setScenario('create');
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $icon = UploadedFile::getInstance($model, 'icon');
            $model->icon = $icon->extension;
            
            if ($model->validate() && $model->save()) {
                $this->Upload($icon, $model);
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
            $icon = UploadedFile::getInstance($model, 'icon');
            $model->icon = !empty($icon) ? $icon->extension : $model_->icon;
            if ($model->validate() && $model->save()) {
            $this->Upload($icon, $model);
            Yii::$app->session->setFlash('success', "Data updated successfully");
            return $this->redirect(['index']);
            }
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }
    public function Upload($icon, $model) {
        $path = Yii::$app->basePath . '/../frontend/web/images/placement-process';
        FileHelper::createDirectory($path, $mode = 0775, $recursive = true);
        if (!empty($icon)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'icon' . $id;
            $icon->saveAs($path . '/' . $name . '.' . $icon->extension);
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
        $path = Yii::$app->basePath . '/../frontend/web/images/placement-process/icon' . $ids . '.' . $model->icon;
        if ($this->findModel($id)->delete()) {
            if (file_exists($path)) {
                unlink($path);
            }
          
            Yii::$app->session->setFlash('success', "Data removed successfully");
        }
        return $this->redirect(['index']);
    }

    /**
     * Finds the PlacementProcess model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return PlacementProcess the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = PlacementProcess::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
