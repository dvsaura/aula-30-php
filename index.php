<?php

require_once "pessoa.php";

  // Criando objetos (instâncias)
$lista = [];
for ($i = 0; $i < 10; $i++) {
     $lista[$i] = new pessoa();

    $lista[$i]->nome = "Ana";
    $lista[$i]->idade = 28;
  };
  foreach ($lista as $pessoa) {
   echo $pessoa->nome . '-' . $pessoa->idade . "\n";
  }
