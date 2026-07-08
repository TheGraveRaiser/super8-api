<?php

function lerJson($arquivo)
{
    if (!file_exists($arquivo)) {
        return [];
    }

    $conteudo = file_get_contents($arquivo);

    return json_decode($conteudo, true);
}

function salvarJson($arquivo, $dados)
{
    file_put_contents(
        $arquivo,
        json_encode(
            $dados,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_UNICODE
        )
    );
}