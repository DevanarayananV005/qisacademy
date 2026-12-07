<?php

namespace backend\controllers;

use Yii;
use common\models\FaqEnquiry;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * FaqEnquiryController: the questions sent through the FAQ form of the home page.
 * Admins can read them and mark them as Read or Resolved.
 */
class FaqEnquiryController extends Controller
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
                    'set-status' => ['POST'],
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists the questions; ?status=0|1|2 filters by status.
     */
    public function actionIndex($status = null)
    {
        $query = FaqEnquiry::find();
        if ($status !== null && $status !== '' && array_key_exists((int)$status, FaqEnquiry::statusLabels())) {
            $query->andWhere(['status' => (int)$status]);
        } else {
            $status = null;
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
            'pagination' => ['pageSize' => 20],
        ]);

        $counts = [];
        foreach (array_keys(FaqEnquiry::statusLabels()) as $s) {
            $counts[$s] = (int)FaqEnquiry::find()->where(['status' => $s])->count();
        }

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'status' => $status === null ? null : (int)$status,
            'counts' => $counts,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    /**
     * Changes the status of a question (0 = New, 1 = Read, 2 = Resolved).
     */
    public function actionSetStatus($id, $status)
    {
        $status = (int)$status;
        if (!array_key_exists($status, FaqEnquiry::statusLabels())) {
            throw new BadRequestHttpException('Invalid status.');
        }
        $model = $this->findModel($id);
        $model->status = $status;
        $model->UB = Yii::$app->user->id;
        $model->DOU = date('Y-m-d H:i:s');
        if ($model->save(false)) {
            Yii::$app->session->setFlash('success', 'Question marked as ' . $model->getStatusLabel());
        }
        $return = Yii::$app->request->referrer;
        return $return ? $this->redirect($return) : $this->redirect(['index']);
    }

    public function actionDelete($id)
    {
        if ($this->findModel($id)->delete()) {
            Yii::$app->session->setFlash('success', 'Question deleted');
        }
        return $this->redirect(['index']);
    }

    /**
     * @param integer $id
     * @return FaqEnquiry
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        if (($model = FaqEnquiry::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
