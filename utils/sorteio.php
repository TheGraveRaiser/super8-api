<?php

function gerarRodadasRotativas($participantes)
{
    $rodadas = [];

    for($r=1; $r<=8; $r++)
    {
        shuffle($participantes);

        $rodadas[] = [

            "rodada" => $r,

            "partidas" => [

                [

                    "quadra" => 1,

                    "duplaA" => [
                        $participantes[0]["id"],
                        $participantes[1]["id"]
                    ],

                    "duplaB" => [
                        $participantes[2]["id"],
                        $participantes[3]["id"]
                    ],

                    "placarA" => null,
                    "placarB" => null

                ],

                [

                    "quadra" => 2,

                    "duplaA" => [
                        $participantes[4]["id"],
                        $participantes[5]["id"]
                    ],

                    "duplaB" => [
                        $participantes[6]["id"],
                        $participantes[7]["id"]
                    ],

                    "placarA" => null,
                    "placarB" => null

                ]

            ]

        ];
    }

    return $rodadas;
}

function gerarRodadasFixas($participantes)
{
    shuffle($participantes);

    $duplas = [

        [
            $participantes[0]["id"],
            $participantes[1]["id"]
        ],

        [
            $participantes[2]["id"],
            $participantes[3]["id"]
        ],

        [
            $participantes[4]["id"],
            $participantes[5]["id"]
        ],

        [
            $participantes[6]["id"],
            $participantes[7]["id"]
        ]

    ];

    $rodadas = [];

    $confrontos = [

        [0,1,2,3],
        [0,2,1,3],
        [0,3,1,2],
        [1,2,0,3],
        [1,3,0,2],
        [2,3,0,1],
        [0,1,2,3],
        [0,2,1,3]

    ];

    foreach($confrontos as $indice => $c)
    {
        $rodadas[] = [

            "rodada" => $indice + 1,

            "partidas" => [

                [

                    "quadra" => 1,

                    "duplaA" =>
                    $duplas[$c[0]],

                    "duplaB" =>
                    $duplas[$c[1]],

                    "placarA" => null,
                    "placarB" => null

                ],

                [

                    "quadra" => 2,

                    "duplaA" =>
                    $duplas[$c[2]],

                    "duplaB" =>
                    $duplas[$c[3]],

                    "placarA" => null,
                    "placarB" => null

                ]

            ]

        ];
    }

    return $rodadas;
}