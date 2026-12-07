<?php

namespace backend\controllers;

use Yii;
use common\models\TrainingTools;
use common\models\TrainingToolsCategory;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * TrainingToolsCategoryController manages the categories (tabs) of the "Tools For Training" section.
 * The tools of a category are shown on the category's view page and managed by TrainingToolsController.
 */
class TrainingToolsCategoryController extends Controller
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
            'query' => TrainingToolsCategory::find(),
            'sort' => ['defaultOrder' => ['sort_order' => SORT_ASC, 'id' => SORT_ASC]],
            'pagination' => ['pageSize' => 30],
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    /**
     * Shows a category and the training tools that belong to it.
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $toolsProvider = new ActiveDataProvider([
            'query' => TrainingTools::find()->where(['category_id' => $model->id]),
            'sort' => ['defaultOrder' => ['sort_order' => SORT_ASC, 'id' => SORT_ASC]],
            'pagination' => ['pageSize' => 30],
        ]);

        return $this->render('view', [
            'model' => $model,
            'toolsProvider' => $toolsProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new TrainingToolsCategory(['status' => TrainingToolsCategory::STATUS_ACTIVE, 'sort_order' => 0]);

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Category added successfully. You can now add training tools to it.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && Yii::$app->SetValues->Attributes($model) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Category updated successfully');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    /**
     * Deletes a category together with all its training tools (and their image files).
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $tools = TrainingTools::find()->where(['category_id' => $model->id])->all();

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $files = [];
            foreach ($tools as $tool) {
                if ($tool->imageFileName()) {
                    $files[] = TrainingTools::imageDir() . '/' . $tool->imageFileName();
                }
                $tool->delete();
            }
            $model->delete();
            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'The category could not be deleted.');
            return $this->redirect(['index']);
        }

        foreach ($files as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
        Yii::$app->session->setFlash('success', 'Category removed successfully' . (count($tools) ? ' along with its ' . count($tools) . ' tools' : ''));
        return $this->redirect(['index']);
    }

    /**
     * @param integer $id
     * @return TrainingToolsCategory
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        if (($model = TrainingToolsCategory::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
