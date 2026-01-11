<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
/** @var app\models\Conto $conto */ 
$this->title="Deposito";


?>

<h1><?= Html::encode($this->title) ?></h1>
<form method="post" action="index.php?r=operation/create-deposito">
    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->csrfToken ?>">
<label>Importo da depsitare;</label>
<input type="number" name="importo" placeholder="inserisci importo da depositare">
<button type="submit" class=" btn btn-primary">Deposita</button>
</form>
