<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var ActiveForm $form */
?>
<div class="register">

    <?php $form = ActiveForm::begin(); ?>
      <?= $form->field($model, 'nome')->textInput() ?>
        <?= $form->field($model, 'cognome')->textInput() ?>
    <?= $form->field($model, 'username')->textInput() ?>
        <?= $form->field($model, 'password')->passwordInput() ?>
        <?= $form->field($model, 'codice_fiscale')->textInput() ?>
       <?= $form->field($model, 'email')->textInput() ?>
    
        <div class="form-group">
            <?= Html::submitButton('Registrati', ['class' => 'btn btn-primary']) ?>
        </div>
    <?php ActiveForm::end(); ?>

</div><!-- register -->
