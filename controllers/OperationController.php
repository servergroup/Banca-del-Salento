<?php


namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use app\models\Conto;
use app\models\functionLog;

class OperationController extends \yii\web\Controller
{
    //Access control relativo alle operazioni
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'only' => [
                    'deposito',
                    'create-deposito',
                    'prelievo',
                    'create-prelievo',
                    'bonifico',
                    'create-bonifico',
                    'up-fido',
                    'info',
                    
                ],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // solo utenti loggati
                    ],
                ],
                //Se l'utente non è loggato lancio un'eccezione  inviitandolo  a loggarsi
                'denyCallback' => function ($rule, $action) {
                    throw new \yii\web\ForbiddenHttpException('Non sei autorizzato.');
                },
            ],
        ];
    }

    //rotta per l'indirizzamento  dell'operazione di depostio
    public function actionCreateDeposito()
    {
        $funzoni = new functionLog();
        $importo = Yii::$app->request->post('importo');
        if ($funzoni->deposito($importo)) {
            Yii::$app->session->setFlash('success', 'Deposito effettuato correttamente');
        } else {
            Yii::$app->session->setFlash('success', 'Deposito non effettuato correttamente');
        }

        return $this->render('deposito');
    }

    //rotta per il form di deposito
    public function actionDeposito()
    {



        return $this->render('deposito');
    }

//rotta per l'indirizzamento dell'operazione prelievo
    public function actionCreatePrelievo()
    {

        $importo = Yii::$app->request->post('importo');
        $funzioni = new functionLog();

        $funzioni->prelievo($importo);

        return $this->render('prelievo');
    }

    //rotta per il form di prelievo
    public function actionPrelievo()
    {
        return $this->render('prelievo');
    }

    //rotta per indirizzamento funzione aumento fido
    public function actionUpFido()
    {

        $funzioni = new functionLog();
          $cookie=Yii::$app->request->cookies;
        $conto=Conto::findOne(['id_cliente'=>$cookie->getValue('utente')]);

        

        if ($funzioni->aumentaFido()) {
            Yii::$app->session->setFlash('success', 'Aumento fido effettuato correttamente');
        } else {
            Yii::$app->session->setFlash('error', 'Aumento fido non effettuato');
        }
        return $this->render('myCount',['conto'=>$conto]);
    }


    //rotta per form di bonifico
    public function actionBonifico()
    {

  

        if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
          $id = Yii::$app->request->post('id');
        $importo = Yii::$app->request->post('importo');
        $funzioni = new functionLog();
        $funzioni->bonifico($id, $importo);
        
    }
    return $this->render('bonifico');return $this->render('bonifico');
    }

    public function actionInfo(){
        $cookie=Yii::$app->request->cookies;
        $conto=Conto::findOne(['id_cliente'=>$cookie->getValue('utente')]);

        return $this->render('myCount',['conto'=>$conto]);
    }
}
