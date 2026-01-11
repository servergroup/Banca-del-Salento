<?php

/** @var yii\web\View $this */
/** @var string $name */

/** @var Exception $exception */

use yii\helpers\Html;

$this->title = $name;
$message='Pagina inesistente,errore 404';
?>
<div class="site-error">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="alert alert-danger">
        <?= nl2br(Html::encode($message)) ?>
    </div>

    <div class="errore">
    <img src="<?= Yii::getAlias('@web/immagini/faccina-triste.jpg') ?> " width="100" height="100">
    <p>
       Purtroppo la pagina è irragiungibile
    </p>
    <p>
        Provi a ricaricare la pagina e a verificare eventuali errori nell'indirizzo digitato
    </p>
</div>
</div>

<style>

.site-error{
    border: 2px solid red;
    gap:20px;
    border-radius:20px;
}

.errore{
    margin-left:80px;
}

.errore img{
     margin-left:150px;
}

.errore p{
    font-family: cursive;
}
</style>