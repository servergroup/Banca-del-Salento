<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var app\models\User $user */

$this->title = "Modifica Password";
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($user, 'username')->textInput(['placeholder' => 'Inserisci username']) ?>



<?= $form->field($user, 'password')->passwordInput(['placeholder' => 'Inserisci la nuova password']) ?>

<?= Html::submitButton('Modifica la password', ['class' => 'btn btn-primary']) ?>

<?php ActiveForm::end(); ?>