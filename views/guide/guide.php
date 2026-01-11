<?php
use yii\helpers\Html;
use yii\helpers\Url;
$this->title="Guida del cliente"
?>

<p>

<h1><?= Html::encode($this->title) ?></h1>

<a class="btn btn-primary" href=<?= Yii::getAlias('@web/guida/guida.pdf')?>>💾Scarica la guida</a>
<h1>BONIFICO</h1>


    <div class="card text-bg-dark">
  <img src="<?= Yii::getAlias('@web/immagini/screen1.png') ?>" class="card-img" alt="bonifico">

  </div>


    <p>Per effettuare un bonifico è necessario andare a inserire l'id del destinatario del bonifico e l'importo del bnifico, successivamente fare click sulla voce bonifico</p>

        <div class="card text-bg-dark">
  <img src="<?= Yii::getAlias('@web/immagini/screen2.png') ?>" class="card-img" alt="prelievo">

  </div>
    <h1>Prelievo</h1>
    <p>per effettuare un prelievo è necessario andare a inserire l'importo da prelevare e successivamente premere sulla voce Preleva</p>

        <div class="card text-bg-dark">
  <img src="<?= Yii::getAlias('@web/immagini/screen3.png') ?>" class="card-img" alt="deposito">

  </div>
    <h1>DEPOSITO</h1>
    <p>per effettuare un deposito è necessario andare a inserire l'importo da depositare e successivamente premere sulla voce Deposita</p>

    </html>