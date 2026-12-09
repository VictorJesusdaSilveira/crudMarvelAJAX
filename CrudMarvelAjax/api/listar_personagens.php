<?php
require_once(__DIR__ . "/../controller/PersonagemController.php");

$personagemCont = new PersonagemController();
$personagens = $personagemCont->listar();

$dados = array();

foreach($personagens as $p){
    $dados[] = array(
        "id" => $p->getId(),
        "nome" => $p->getNome()
    );
}

header("Content-type: application/json; charset=UTF-8");

print json_encode($dados, JSON_UNESCAPED_UNICODE);

?>