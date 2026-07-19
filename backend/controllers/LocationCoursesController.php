<?php

namespace backend\controllers;

use Yii;
use common\models\LocationCourses;
use common\models\Locations;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class LocationCoursesController extends Controller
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
        $courses = LocationCourses::find()->orderBy(['sort_order' => SORT_ASC])->all();
        return $this->render('index', ['courses' => $courses]);
    }

    public function actionCreate()
    {
        $model = new LocationCourses();

        // Fetch all locations from database
        $locations = \yii\helpers\ArrayHelper::map(
            \common\models\Locations::find()->all(),
            'id',
            'location'
        );

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Course added successfully.');
            return $this->redirect(['index']);
        }

        // Pass $locations to the view
        return $this->render('create', [
            'model' => $model,
            'locations' => $locations,
        ]);
    }


    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $locations = \yii\helpers\ArrayHelper::map(
            \common\models\Locations::find()->all(),
            'id',
            'location'
        );

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Course updated successfully.');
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
        Yii::$app->session->setFlash('success', 'Course deleted successfully.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = LocationCourses::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested course does not exist.');
    }
}
