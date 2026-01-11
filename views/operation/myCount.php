<?php
use app\helpers\Html;
/** @var app\models\Conto $conto  */
use app\models\User;
//ricerco l'utente in base all'id_cliente presente enlla tabella conto, in questo modo filto l'utente interessato
$user=User::findOne($conto->id_cliente);
?>

<!-- Pagina relativa alle informazioni di un singolo conto!-->
<h1></h1>

<p>Info sul tuo conto :</p>

<ol class="list-group list-group-numbered">
  <li class="list-group-item">Utente: <?= $user->username?></li>
  <li class="list-group-item">Fido :<?= $conto->fido ?></li>
  <li class="list-group-item">Disponibilità: <?= $conto->disponibile ?></li>

</ol>


<btn class="btn btn-primary" onclick="window.location.href='up-fido'">aumenta Fido</btn>

<style>
  btn{
    margin-top: 120px;
    margin-left:450px;
  }
</style>