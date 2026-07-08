<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../utils/json_helper.php';

$dados = lerJson('../data/rodadas.json');

if (!$dados) {
    die("Erro ao carregar as rodadas.");
}

$rodadaAtual = $dados['rodadaAtual'];

if (!isset($dados['rodadas'][$rodadaAtual - 1])) {
    die("Rodada inválida.");
}

$indicePartida = (int) $_POST['partida'];
$placarA = (int) $_POST['placarA'];
$placarB = (int) $_POST['placarB'];

$dados['rodadas'][$rodadaAtual - 1]['partidas'][$indicePartida]['placarA'] = $placarA;
$dados['rodadas'][$rodadaAtual - 1]['partidas'][$indicePartida]['placarB'] = $placarB;

$todasPreenchidas = true;

foreach ($dados['rodadas'][$rodadaAtual - 1]['partidas'] as $partida) {

    if ($partida['placarA'] === null || $partida['placarB'] === null) {
        $todasPreenchidas = false;
        break;
    }
}

if ($todasPreenchidas) {

    if ($dados['rodadaAtual'] < count($dados['rodadas'])) {

        $dados['rodadaAtual']++;

    } else {

        $dados['torneioFinalizado'] = true;
    }
}

salvarJson('../data/rodadas.json', $dados);

header("Location: rodadas.php");
exit;