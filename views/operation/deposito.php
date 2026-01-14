<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
/** @var app\models\Conto $conto */ 
$this->title="Deposito";


?>
<!-- Ho utilizzato html puro in quanto,aendo bisogno di un'id che va a guardare verso un'altro record esiste e il model non avente la classe
 importo, ho pensato che tale sviluppo avrebbe semplificato le cose !-->
<h1><?= Html::encode($this->title) ?></h1>
<form method="post" action="index.php?r=operation/create-deposito">
    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->csrfToken ?>">
<label>Importo da depsitare;</label>
<input type="number" name="importo" placeholder="inserisci importo da depositare">
<button type="submit" class=" btn btn-primary">Deposita</button>
</form>
