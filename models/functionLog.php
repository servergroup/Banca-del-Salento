<?php

namespace app\models;

use Exception;
use yii\web\Cookie;
use Yii;
use app\models\User;
use app\models\Conto;
use InvalidArgumentException;
use yii\base\Model;


//classe utilizzata per riportare le funzioni utilizzate nell'applicativo
class functionLog extends Model
{

    //funzione per la crezione di un nuovo conto
    public  function newConto($idCliente)
    {
        try {
            $conto = new Conto();
            $cokies = Yii::$app->request->cookies;

            $value_cookie = Yii::$app->request->cookies->getValue('utente');

            $conto->id_cliente = $idCliente;
            $conto->saldo = 0.0;
            $conto->disponibile = 8000;
            $conto->fido = 7000;

            if ($conto->fido > 7000) {
                Yii::$app->session->setFlash('error', 'Fido troppo alto');

?>



            <?php
            } else {
                $conto->save();
                return true;
            }
        } catch (Exception $e) {
            ?>
            <script>
                window.location.href = "index.php?r=site/login";
            </script>
<?php
        }
    }

    // funzione per la registrazione di un nuovo utente
    public function register($nome, $cognome, $username, $password, $codice_fiscale, $email)
    {

        $user = new User();

        $user->nome = $nome;
        $user->cognome = $cognome;
        $user->username = $username;
        $user->password = Yii::$app->security->generatePasswordHash($password);
        $user->auth_key = Yii::$app->security->generateRandomString();
        $user->access_token = Yii::$app->security->generateRandomString();
        $user->codice_fiscale = $codice_fiscale;
        $user->email = $email;

        $esistUser = User::findOne(['username' => $username]);
        if ($esistUser) {
            $this->addError('username', 'username gia \' esistente');
            return false;
        }


        if ($user->save()) {
            if ($this->newConto($user->id)) {
                return true;
            }
            return true;
        }

        return true;
    }

    //funzione per dare modo all'utente di depositare del denaro nel suo conto
    public function deposito($importo)
    {

        $cookies = Yii::$app->request->cookies;
        $conto = Conto::findOne(['id_cliente' => $cookies->getValue('utente')]);

        $conto->disponibile += $importo;
        $conto->saldo -= $importo;

        if ($conto->saldo < 0) {
            $conto->saldo = 0;
        }
        if ($conto->disponibile > $conto->fido) {
            return false;
        }

        $storico = new Storico();

        $storico->id_cliente = $cookies->getValue('utente');

        $storico->id_operazione = $conto->id;

        $storico->tipo_operazione = "DEPOSITO";

        $conto->save();
        $storico->save();
        return true;
    }

    //funzione di prelievo di denaro dal conto

    public function prelievo($importo)
    {

        $cookies = Yii::$app->request->cookies;
        $conto = Conto::findOne(['id_cliente' => $cookies->getValue('utente')]);

        $conto->disponibile -= $importo;
        $conto->saldo += $importo;

        if ($conto->disponibile < $importo) {
            return false;
        }

        if ($conto->disponibile < 0) {
            $conto->disponibile = 0;
            return false;
        }

        $storico = new Storico();

        $storico->id_cliente = $cookies->getValue('utente');

        $storico->id_operazione = $conto->id;

        $storico->tipo_operazione = "PRELIEVO";

        $conto->save();

        $storico->save();
        return true;
    }

    //fuznione di aumento del fido
    public function aumentaFido()
    {
        $cookies = Yii::$app->request->cookies;
        $conto = Conto::findOne(['id_cliente' => $cookies->getValue('utente')]);

        if ($conto->fido >= 8000) {
          Yii::$app->session->setFlash('error','Fido troppo alto');
            $conto->fido = 8000;
            return false;
        }else{
        $conto->fido += 1000;
        $conto->disponibile += 1000;
        $conto->save();
        return true;
    }
    }

    //funzione che permette all'utente di un conto di inviare bonifico presso un'altro conto
    public function bonifico($id, $importo)
    {
        $cookies = Yii::$app->request->cookies;

        $mittente = Conto::findOne(['id_cliente' => $cookies->getValue('utente')]);
        $destinatario = Conto::findOne(['id_cliente'=>$id]);

        if ($mittente === null) {
            Yii::$app->session->setFlash('error', 'Conto mittente inesistente');
            return false;
        }

        if ($destinatario === null) {
            Yii::$app->session->setFlash('error', 'Conto destinatario inesistente');
            return false;
        }

        if ($mittente->disponibile < $importo) {
            Yii::$app->session->setFlash('error', 'Saldo insufficiente');
            return false;
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $mittente->disponibile -= $importo;
            $destinatario->disponibile += $importo;

            if (!$mittente->save() || !$destinatario->save()) {
                throw new \Exception('Errore nel salvataggio');
            }

            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Errore durante il bonifico');
            return false;
        }
    }

    //funzione che permette  di inviare una notifica alla banca nel momento in cui in cliente effettua un cambio password
    public function contact($email)
    {
        $ip = Yii::$app->request->userIP;

        if ($this->validate()) {
            Yii::$app->mailer->compose()
                ->setTo($email)
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                ->setReplyTo([$email => 'amministrazione'])
                ->setSubject("Modifica password")
                ->setTextBody('Modifica password effettuata da' . $ip . 'in data ' . Yii::$app->formatter->asDate('now', 'php:Y-m-d'))
                ->send();

            return true;
        }
        return false;
    }
    //funzione che modifica la password
    public function updatePassword($username, $password)
    {
        $user = User::findOne(['username' => $username]);



        if (Yii::$app->security->validatePassword($password, $user->password)) {
            $this->addError('password', 'La nuova password coincide con quella attuale');
            return false;
        }
        $user->password = Yii::$app->security->generatePasswordHash($password);
        $user->save();

        $this->contact($user->email);
        return true;
    }
}


?>