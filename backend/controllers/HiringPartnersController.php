<?php

namespace backend\controllers;

use Yii;
use common\models\HiringPartners;
use common\models\HiringPartnersSearch;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

/**
 * HiringPartnersController implements the CRUD actions for HiringPartners.
 */
class HiringPartnersController extends Controller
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
        $searchModel = new HiringPartnersSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new HiringPartners([
            'status' => HiringPartners::STATUS_ACTIVE,
            'marquee_row' => HiringPartners::ROW_FIRST,
            'sort_order' => 0,
        ]);

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $model->logoFile = UploadedFile::getInstance($model, 'logoFile');
            if ($model->logoFile) {
                $model->logo = $model->logoFile->extension;
            }
            if ($model->validate() && $model->save(false)) {
                if ($this->saveLogo($model)) {
                    Yii::$app->session->setFlash('success', 'Hiring partner added successfully');
                    return $this->redirect(['index']);
                }
                // The logo could not be written: do not keep a record without its logo.
                $model->delete();
                $model->isNewRecord = true;
                $model->addError('logoFile', 'The logo could not be saved. Please try again.');
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldExtension = $model->logo;

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model)) {
            $model->logoFile = UploadedFile::getInstance($model, 'logoFile');
            // Keep the current logo when no new one is chosen.
            $model->logo = $model->logoFile ? $model->logoFile->extension : $oldExtension;

            if ($model->validate() && $model->save(false)) {
                if ($model->logoFile) {
                    if (!$this->saveLogo($model)) {
                        $model->addError('logoFile', 'The logo could not be saved. Please try again.');
                        $model->logo = $oldExtension;
                        $model->save(false);
                        return $this->render('update', ['model' => $model]);
                    }
                    // Extension changed (e.g. png -> webp): remove the previous file.
                    if ($oldExtension && $oldExtension !== $model->logo) {
                        $old = HiringPartners::imageDir() . '/' . $model->logoFileName($oldExtension);
                        if (is_file($old)) {
                            @unlink($old);
                        }
                    }
                }
                Yii::$app->session->setFlash('success', 'Hiring partner updated successfully');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $file = $model->logoFileName() ? HiringPartners::imageDir() . '/' . $model->logoFileName() : null;

        if ($model->delete()) {
            if ($file && is_file($file)) {
                @unlink($file);
            }
            Yii::$app->session->setFlash('success', 'Hiring partner removed successfully');
        }
        return $this->redirect(['index']);
    }

    /**
     * Writes the uploaded logo to frontend/web/images/hiring-partners/.
     * @return bool
     */
    protected function saveLogo(HiringPartners $model)
    {
        if (!$model->logoFile) {
            return true;
        }
        $dir = HiringPartners::imageDir();
        FileHelper::createDirectory($dir, 0775, true);
        return $model->logoFile->saveAs($dir . '/' . $model->logoFileName());
    }

    /**
     * @param integer $id
     * @return HiringPartners
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        if (($model = HiringPartners::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
