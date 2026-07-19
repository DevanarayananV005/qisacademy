<?php

namespace backend\controllers;

use Yii;
use common\models\LocationFaqs;
use common\models\Locations;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class LocationFaqsController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public function actionIndex()
    {
        $faqs = LocationFaqs::find()->orderBy(['id' => SORT_ASC])->all();
        return $this->render('index', ['faqs' => $faqs]);
    }

    public function actionCreate()
    {
        $model = new LocationFaqs();

        $locations = \yii\helpers\ArrayHelper::map(
            Locations::find()->all(),
            'id',
            'location'
        );

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'FAQ added successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
            'locations' => $locations,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $locations = \yii\helpers\ArrayHelper::map(
            Locations::find()->all(),
            'id',
            'location'
        );

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'FAQ updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'locations' => $locations,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'FAQ deleted successfully.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = LocationFaqs::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested FAQ does not exist.');
    }
}
