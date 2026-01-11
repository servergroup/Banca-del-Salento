<?php
use yii\helpers\Html;

$this->title="CHI SIAMO?";
?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<h1><?= Html::encode($this->title) ?></h1>
       <p>
        La Banca del Salento è un banca nata a Lecce,nel 2025.Il suo scopo principale è di fornire dei servizi a coloro che e hanno bisogno.
    </p>

    <p>La nostra missione è: </p>

    <div class="missione">

           <div class="card mb-3" style="max-width: 540px;">
  <div class="row g-0">
    <div class="col-md-4">
      <img src="<?= Yii::getAlias('@web/immagini/richieste.webp') ?>" class="img-fluid rounded-start" alt="...">
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h5 class="card-title">Comprendere le richieste della clientela</h5>

      </div>
    </div>
  </div>
</div>



       <div class="card mb-3" style="max-width: 540px;">
  <div class="row g-0">
    <div class="col-md-4">
      <img src="<?= Yii::getAlias('@web/immagini/mercato.webp') ?>" class="img-fluid rounded-start" alt="...">
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h5 class="card-title">Seguire l'andamento del mercato</h5>

      </div>
    </div>
  </div>
</div>


    
      <div class="card mb-3" style="max-width: 540px;">
  <div class="row g-0">
    <div class="col-md-4">
      <img src="<?= Yii::getAlias('@web/immagini/clientela.jpg') ?>" class="img-fluid rounded-start" alt="...">
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h5 class="card-title">Guidare la clientela verso la miglior soluzione</h5>

      </div>
    </div>
  </div>
</div>
</div>

<p> La nostra forza sta nella motivazione continua dei nostri operatori</p>



