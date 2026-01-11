<?php

namespace app\controllers;

use yii\web\Controller;

class GuideController extends Controller
{

    //AccessContol per lagestione delle rotte autorizzate
    public function behaviors()
{
    return [
        'access' => [
            'class' => \yii\filters\AccessControl::class,
            'only' => ['index'],
            'rules' => [
                [
                    'allow' => true,
                    'roles' => ['@'], // solo utenti loggati
                ],
            ],
            'denyCallback' => function ($rule, $action) {
                throw new \yii\web\ForbiddenHttpException('Non sei autorizzato.');
            },
        ],
    ];
}

//rotta per l'indirizzamento alla pagina di guida del portale
    public function actionIndex()
    {
        return $this->render('guide');
    }
}
