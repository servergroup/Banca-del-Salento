<?php

namespace app\controllers;

use Exception;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\functionLog;
use app\models\User;
use app\models\Conto;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    //accessControl del controller relativo all'utente
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'only' => ['logout'],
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


    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */

    //rotta per pagina principale(home)
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */

    //rotta per login
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

         $cookie=Yii::$app->request->cookies;
        $conto=Conto::findOne(['id_cliente'=>$cookie->getValue('utente')]);
        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->render('@app/views/operation/myCount',['conto'=>$conto]);
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */

    //rotta per la sezione relativa ai contatti
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */

    //rotta per la sezione relative al chi siamo
    public function actionAbout()
    {
        return $this->render('about');
    }

    //rotta per la sezione relativa alla registrazione
    public function actionRegister()
    {
        $model = new User();

        $funzioni = new functionLog();


        if ($model->load(Yii::$app->request->post())){ 
        if($funzioni->register($model->nome, $model->cognome, $model->username, $model->password, $model->codice_fiscale, $model->email)) {


            Yii::$app->session->setFlash('success', 'Registrazione avvenuta');
            return $this->redirect('login');
        } else {
            Yii::$app->session->setFlash('error', 'Registrazione non avvenuta');
        }
        }
    

        return $this->render('register', ['model' => $model]);
    }

    // rotta per la sezione relative alla modifica della password
    public function actionUpdate()
    {

        $funzioni = new functionLog();

        $user = new User();



        if ($user->load(Yii::$app->request->post())) {


            $username = $user->username;

            $utente = User::findOne(['username' => $username]);

            if ($funzioni->updatePassword($utente->username, $user->password)) {
                Yii::$app->session->setFlash('success', 'Modifica della password effettuata correttamente');
            } else {
                Yii::$app->session->setFlash('error', 'Modifica della password  non effettuata correttamente');
            }
        }

        return $this->render('updatePass', ['user' => $user]);
    }
}
