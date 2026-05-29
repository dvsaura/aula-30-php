<?php
/*require_once "pessoa.php";
require_once "PessoaDAO.php";

$pessoa = new Pessoa(
    "Ana",
    "123.456.789-00",
    "ana@gmail.com",
    28
);

$pessoaDAO = new PessoaDAO();
echo "Novo Registro: " . $pessoaDAO->create($pessoa);

echo "\n", "Nome:" . $pessoa->getNome() , "\n","Idade:" . $pessoa->getIdade() , "\n","Cpf:" . $pessoa->getCpf() , "\n","Email:" . $pessoa->getEmail();
*/
require_once "Pessoa.php";
require_once "PessoaDAO.php";

$dao = new PessoaDAO();
$lista = [
    ["Ana",    "000000-00", "ana@gmail.com",   28],
    ["Bruno",  "111111-11", "bruno@gmail.com", 30],
    ["Carla",  "222222-22", "carla@gmail.com", 25],
    ["Diego",  "333333-33", "diego@gmail.com", 35],
    ["Elisa",  "444444-44", "dlisa@gmail.com", 27]
];

foreach ($lista as $dados) {
    $pessoa = new Pessoa($dados[0], $dados[1], $dados[2], $dados[3]);
    $dao->create($pessoa);
    echo "Inserido: " . $pessoa . " | ID: " . $pessoa->getId() . "\n";
}