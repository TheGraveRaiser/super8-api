<?php

function calcularClassificacao(
    $participantes,
    $dadosRodadas
)
{
    $ranking = [];

    foreach($participantes as $p)
    {
        $ranking[$p['id']] = [

            'id' => $p['id'],

            'nome' =>
            !empty($p['apelido'])
            ? $p['apelido']
            : $p['nome'],

            'partidas' => 0,
            'vitorias' => 0,
            'derrotas' => 0,

            'gamesPro' => 0,
            'gamesContra' => 0,

            'saldo' => 0,

            'pontos' => 0
        ];
    }

    foreach(
        $dadosRodadas['rodadas']
        as $rodada
    )
    {
        foreach(
            $rodada['partidas']
            as $partida
        )
        {
            if(
                $partida['placarA']
                === null
            )
            {
                continue;
            }

            $placarA =
            $partida['placarA'];

            $placarB =
            $partida['placarB'];

            $vitoriaA =
            $placarA > $placarB;

            $vitoriaB =
            $placarB > $placarA;

            foreach(
                $partida['duplaA']
                as $jogador
            )
            {
                $ranking[$jogador]['partidas']++;

                $ranking[$jogador]['gamesPro']
                += $placarA;

                $ranking[$jogador]['gamesContra']
                += $placarB;

                $ranking[$jogador]['pontos']
                += $placarA;

                if($vitoriaA)
                {
                    $ranking[$jogador]['vitorias']++;
                    $ranking[$jogador]['pontos'] += 2;
                }
                else
                {
                    $ranking[$jogador]['derrotas']++;
                }
            }

            foreach(
                $partida['duplaB']
                as $jogador
            )
            {
                $ranking[$jogador]['partidas']++;

                $ranking[$jogador]['gamesPro']
                += $placarB;

                $ranking[$jogador]['gamesContra']
                += $placarA;

                $ranking[$jogador]['pontos']
                += $placarB;

                if($vitoriaB)
                {
                    $ranking[$jogador]['vitorias']++;
                    $ranking[$jogador]['pontos'] += 2;
                }
                else
                {
                    $ranking[$jogador]['derrotas']++;
                }
            }
        }
    }

    foreach($ranking as &$r)
    {
        $r['saldo'] =
        $r['gamesPro']
        -
        $r['gamesContra'];
    }

    usort(
        $ranking,
        function($a,$b)
        {
            if(
                $a['pontos']
                ==
                $b['pontos']
            )
            {
                if(
                    $a['saldo']
                    ==
                    $b['saldo']
                )
                {
                    return
                    $b['gamesPro']
                    <=>
                    $a['gamesPro'];
                }

                return
                $b['saldo']
                <=>
                $a['saldo'];
            }

            return
            $b['pontos']
            <=>
            $a['pontos'];
        }
    );

    return $ranking;
}