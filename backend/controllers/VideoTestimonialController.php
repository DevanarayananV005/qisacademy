<?php

namespace backend\controllers;

use Yii;
use common\models\VideoTestimonial;
use common\models\VideoTestimonialSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
/**
 * VideoTestimonialController implements the CRUD actions for Blog model.
 */
class VideoTestimonialController extends Controller
{
    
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
     * Lists all Blog models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new VideoTestimonialSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new VideoTestimonial model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new VideoTestimonial();

        $model->setScenario('create');
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
           
            $image = UploadedFile::getInstance($model, 'thumb_image');
            $model->thumb_image = $image->extension;
            
            if ($model->validate() && $model->save()) {
                $this->Upload($image, $model);
                Yii::$app->session->setFlash('success', "Data added successfully");
                return $this->redirect(['index']);
            }
        }
        return $this->render('create', [
                    'model' => $model,
        ]);
    }
     /**
     * Updates an existing VideoTestimonial model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model_ = $this->findModel($id);
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            
            $image = UploadedFile::getInstance($model, 'thumb_image');
            $model->thumb_image = !empty($image) ? $image->extension : $model_->thumb_image;
            if ($model->validate() && $model->save()) {
            $this->Upload($image, $model);
            Yii::$app->session->setFlash('success', "Data updated successfully");
            return $this->redirect(['index']);
            }
           
        } 
            return $this->render('update', [
                'model' => $model,
            ]);
        
    }
    /*function for upload files*/
    
    public function Upload($image, $model) {
        $path = Yii::$app->basePath . '/../frontend/web/images/video-testimonial';
        FileHelper::createDirectory($path, $mode = 0775, $recursive = true);
        if (!empty($image)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'thumb_image' . $id;
            $image->saveAs($path . '/' . $name . '.' . $image->extension);
        }
       
        return TRUE;
    }

    /**
     * Deletes an existing VideoTestimonial model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $ids = Yii::$app->EncryptDecrypt->encrypt('encrypt', $id);
        $path = Yii::$app->basePath . '/../frontend/web/images/video-testimonial/image' . $ids . '.' . $model->thumb_image;
        if ($this->findModel($id)->delete()) {
            if (file_exists($path)) {
                unlink($path);
            }
          
            Yii::$app->session->setFlash('success', "Data removed successfully");
        }
        return $this->redirect(['index']);
    }
    /**
     * update model  with sort_order click action
     * @return mixed
     */
    public function actionOrder() {
        if (Yii::$app->request->isAjax) {           
         $id = $_POST['id'];      
         $val = $_POST['val'];
         $model =  VideoTestimonial::findOne($id);        
         $model->sort_order=$val;
         $model->update();           
      }
       
   }

    /**
     * Finds the VideoTestimonial model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Blog the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = VideoTestimonial::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
