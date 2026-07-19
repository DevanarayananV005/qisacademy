<?php

namespace backend\controllers;

use Yii;
use common\models\Cources;
use common\models\CourcesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;


/**
 * CourcesController implements the CRUD actions for Cources model.
 */
class CourcesController extends Controller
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
     * Lists all Cources models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CourcesSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Cources model.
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
     * Creates a new Cources model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Cources();

        $model->setScenario('create');
        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $image = UploadedFile::getInstance($model, 'image');
            $model->image = $image->extension;

            $banner_image = UploadedFile::getInstance($model, 'banner_image');
            $model->banner_image = $banner_image->extension;

            $icon = UploadedFile::getInstance($model, 'icon');
            $model->icon = $icon->extension;
            
            $brochure = UploadedFile::getInstance($model, 'brochure');
            // $model->brochure = $brochure->extension;
   if(!empty($model->icon2)){
            $icon2 = UploadedFile::getInstance($model, 'icon2');
            $model->icon2 = $icon2->extension;
} else {$icon2 = NULL; }
if(!empty($model->icon3)){
            $icon3 = UploadedFile::getInstance($model, 'icon3');
            $model->icon3 = $icon3->extension;
} else {$icon3 = NULL; }

 $file = UploadedFile::getInstance($model, 'brochure');
                $path = Yii::$app->basePath . '/../frontend/web/images/cources';
            FileHelper::createDirectory($path, $mode = 0775, $recursive = true);

                if (!empty($file)) {
                    $name = str_replace(' ', '_', $file->getBaseName() . '.pdf');

                    if ($file->saveAs($path . '/' . $name)) {
                        $model->brochure =  $name;
                    }
                }
            

            if ($model->validate() && $model->save()) {
                $this->Upload($image, $icon, $icon2, $icon3, $banner_image, $model);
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

            $banner_image = UploadedFile::getInstance($model, 'banner_image');
            $model->banner_image = !empty($banner_image) ? $banner_image->extension : $model_->banner_image;

            $icon = UploadedFile::getInstance($model, 'icon');
            $model->icon = !empty($icon) ? $icon->extension : $model_->icon;

            $icon2 = UploadedFile::getInstance($model, 'icon2');
            $model->icon2 = !empty($icon2) ? $icon2->extension : $model_->icon2;

            $icon3 = UploadedFile::getInstance($model, 'icon3');
            $model->icon3 = !empty($icon3) ? $icon3->extension : $model_->icon3;
            
            // $brochure = UploadedFile::getInstance($model, 'brochure');
            //  $basename = $brochure->getBaseName();
            //     $extension = $brochure->getExtension();
            //     $newFileName = $basename . '.' . $extension;
            // $model->brochure = !empty($brochure) ? $newFileName : $model_->brochure;
            
            // --- brochure --- 
             $file = UploadedFile::getInstance($model, 'brochure');
                $path = Yii::$app->basePath . '/../frontend/web/images/cources';
            FileHelper::createDirectory($path, $mode = 0775, $recursive = true);

                if (!empty($file)) {
                    $name = str_replace(' ', '_', $file->getBaseName() . '.pdf');

                    if ($file->saveAs($path . '/' . $name)) {
                        $model->brochure =  $name;
                    }
                } else {
                    $model->brochure = $model_->brochure;
                }
            
           
            

            if ($model->validate() && $model->save()) {
            $this->Upload($image, $icon, $icon2, $icon3, $banner_image, $model);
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
    public function Upload($image, $icon, $icon2, $icon3, $banner_image, $model) {
        $path = Yii::$app->basePath . '/../frontend/web/images/cources';
        FileHelper::createDirectory($path, $mode = 0775, $recursive = true);
        if (!empty($image)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'image' . $id;
            $image->saveAs($path . '/' . $name . '.' . $image->extension);
        }

        if (!empty($banner_image)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'banner_image' . $id;
            $banner_image->saveAs($path . '/' . $name . '.' . $banner_image->extension);
        }

        if (!empty($icon)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'icon' . $id;
            $icon->saveAs($path . '/' . $name . '.' . $icon->extension);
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
        
            if (!empty($brochure)) {
            // $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            // $name = 'brochure' . $id;
            // $brochure->saveAs($path . '/' . $name . '.' . $brochure->extension);
            
           
                $basename = $brochure->getBaseName();
                $extension = $brochure->getExtension();
                $newFileName = $basename . '.' . $extension;
               
                $brochure->saveAs($path . '/' .  $newFileName);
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
        $path = Yii::$app->basePath . '/../frontend/web/images/cources/image' . $ids . '.' . $model->image;
        $path2 = Yii::$app->basePath . '/../frontend/web/images/cources/icon' . $ids . '.' . $model->icon;
        $path3 = Yii::$app->basePath . '/../frontend/web/images/cources/icon2' . $ids . '.' . $model->icon2;
        $path4 = Yii::$app->basePath . '/../frontend/web/images/cources/icon3' . $ids . '.' . $model->icon3;
        $path5 = Yii::$app->basePath . '/../frontend/web/images/cources/banner_image' . $ids . '.' . $model->banner_image;
        if ($this->findModel($id)->delete()) {
            if (file_exists($path)) {
                unlink($path);
            }
            if (file_exists($path2)) {
                unlink($path2);
            }
            if (file_exists($path3)) {
                unlink($path3);
            }
            if (file_exists($path4)) {
                unlink($path4);
            }
            if (file_exists($path5)) {
                unlink($path5);
            }
          
            Yii::$app->session->setFlash('success', "Data removed successfully");
        }
        return $this->redirect(['index']);
    }

    /**
     * Finds the Cources model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Cources the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Cources::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
