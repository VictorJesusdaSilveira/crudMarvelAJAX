<?php

require_once(__DIR__ . "/../controller/PersonagemController.php");

$id = isset($_GET["id"]) && is_numeric($_GET["id"])
    ? $_GET["id"]
    : 0;

$personagemCont = new PersonagemController();

$personagem = $personagemCont->buscarPorId($id);

$dados = null;

if ($personagem) {

    $dados = array(
        "id" => $personagem->getId(),
        "nome" => $personagem->getNome(),
        "url" => $personagem->getUrl(),
        "poder" => $personagem->getPoder(),
        "tipo" => $personagem->getTipo()->getNome(),
        "filme" => $personagem->getFilme()->getTitulo()
    );
}

header("Content-Type: application/json; charset=UTF-8");

print json_encode($dados, JSON_UNESCAPED_UNICODE);
?>
