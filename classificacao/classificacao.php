<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../utils/json_helper.php';
require_once '../utils/pontuacao.php';

require_once
'../utils/json_helper.php';

require_once
'../utils/pontuacao.php';

$participantes =
lerJson(
'../data/participantes.json'
);

$rodadas =
lerJson(
'../data/rodadas.json'
);

if(empty($rodadas))
{
    die(
    'Nenhuma classificação disponível.'
    );
}

$ranking =
calcularClassificacao(
$participantes,
$rodadas
);

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Classificação
</title>

<link
rel="stylesheet"
href="../css/style.css">

</head>

<body>

<div class="container">

<div class="form-card">

<a
href="../index.html"
class="btn menu-voltar">

← Voltar

</a>

<h2>

🏆 Classificação Geral

</h2>

<br>

<table>

<thead>

<tr>

<th>#</th>

<th>Jogador</th>

<th>PJ</th>

<th>V</th>

<th>D</th>

<th>GP</th>

<th>GC</th>

<th>SG</th>

<th>Pontos</th>

</tr>

</thead>

<tbody>

<?php

foreach(
$ranking
as $posicao => $j
):

?>

<tr
<?= $posicao == 0
? 'class="ranking-top"'
: ''
?>

>

<td>

<?= $posicao + 1 ?>

</td>

<td>

<?= htmlspecialchars(
$j['nome']
) ?>

<?= $posicao == 0
? '🏆'
: ''
?>

</td>

<td>

<?= $j['partidas'] ?>

</td>

<td>

<?= $j['vitorias'] ?>

</td>

<td>

<?= $j['derrotas'] ?>

</td>

<td>

<?= $j['gamesPro'] ?>

</td>

<td>

<?= $j['gamesContra'] ?>

</td>

<td>

<?= $j['saldo'] ?>

</td>

<td>

<strong>

<?= $j['pontos'] ?>

</strong>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</body>

</html>