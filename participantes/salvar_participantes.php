<?php

require_once
'../utils/json_helper.php';

if(
!isset($_POST['nome'])
)
{
    die(
    "Nenhum participante enviado."
    );
}

$nomes =
$_POST['nome'];

$apelidos =
$_POST['apelido'];

if(
count($nomes) != 8
)
{
    die(
    "Devem existir exatamente 8 participantes."
    );
}

$participantes = [];

foreach(
$nomes as $indice => $nome
)
{

    $nome =
    trim($nome);

    if(empty($nome))
    {
        die(
        "Todos os participantes precisam ter nome."
        );
    }

    $participantes[] = [

        "id" =>
        $indice + 1,

        "nome" =>
        $nome,

        "apelido" =>
        trim(
        $apelidos[$indice]
        ),

        "ativo" =>
        true

    ];

}

salvarJson(
'../data/participantes.json',
$participantes
);

header(
'Location: ../configuracao/configuracao.php'
);

exit;