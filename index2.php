<?php
require_once "pessoa.php";

$pessoa = new Pessoa(
    "Ana",
    "123.456.789-00",
    "ana@gmail.com",
    28
);

echo "\n", "Nome:" . $pessoa->getNome() , "\n","Idade:" . $pessoa->getIdade() , "\n","Cpf:" . $pessoa->getCpf() , "\n","Email:" . $pessoa->getEmail();
