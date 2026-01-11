<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\Cookie;

class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $_user = false;

    public function rules()
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
        ];
    }

    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = User::findByUsername($this->username);
        }

        return $this->_user;
    }

    public function login()
    {
        $user = $this->getUser();

        if (!$user) {
            $this->addError('username', 'Utente non trovato');
            return false;
        }

        if (!Yii::$app->security->validatePassword($this->password, $user->password)) {
            $this->addError('password', 'Password errata');
            return false;
        }

     
         $cookies=Yii::$app->response->cookies;

        $cookies->add(new Cookie([
            'name'=>'utente',
            'value'=>$user->id,
            'expire'=>time() + 99999999
        ]));
        return Yii::$app->user->login(
            $user,
            $this->rememberMe ? 3600 * 24 * 30 : 0
        );


        

    }
}
