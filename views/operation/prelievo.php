<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
/** @var app\models\Conto $conto */ 
$this->title="Prelievo";


?>

<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin([
    'action' => ['operation/create-prelievo'],
    'method' => 'post'
]); ?>

<input type="number" name="importo" step="0.01">

<?= Html::submitButton('Preleva',['class'=> 'btn btn-primary']) ?>

<?php ActiveForm::end(); ?>


