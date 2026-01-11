<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Conto $model */
/** @var ActiveForm $form */
?>
<div class="app-operation-bonifico">

    <form method="post" action="bonifico">

<input type="hidden" name="_csrf" value="<?= Yii::$app->request->csrfToken ?>">
<label>Id</label>
<input type="number" name="id">
<label>Importo</label>
<input type="number" name="importo">
<button type="submit" class="btn btn-primary">Bonifico</button>
    </form>
        </div>
    

</div><!-- app-operation-bonifico -->
