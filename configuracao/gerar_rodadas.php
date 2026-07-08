<?php

require_once
'../utils/json_helper.php';

require_once
'../utils/sorteio.php';

$participantes =
lerJson(
'../data/participantes.json'
);

if(
count($participantes) != 8
)
{
    die(
    "Cadastre exatamente 8 participantes."
    );
}

$formato =
$_POST['formato'] ?? '';

if(
empty($formato)
)
{
    die(
    "Formato não informado."
    );
}

if(
$formato == 'rotativas'
)
{
    $rodadas =
    gerarRodadasRotativas(
    $participantes
    );
}
else
{
    $rodadas =
    gerarRodadasFixas(
    $participantes
    );
}

$dados = [

    "formato" => $formato,

    "rodadaAtual" => 1,

    "rodadas" => $rodadas

];

salvarJson(
'../data/rodadas.json',
$dados
);

header(
'Location: ../rodadas/rodadas.php'
);

exit;