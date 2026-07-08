<?php

require_once '../utils/json_helper.php';

$participantes =
lerJson('../data/participantes.json');

$dados =
lerJson('../data/rodadas.json');

if(empty($dados))
{
    die("Nenhuma rodada gerada.");
}

$rodadas =
$dados['rodadas'];

$totalRodadas =
count($rodadas);

$rodadaAtual =
$dados['rodadaAtual'];

$rodadaVisualizada =
isset($_GET['rodada'])
? (int) $_GET['rodada']
: $rodadaAtual;

if($rodadaVisualizada < 1)
{
    $rodadaVisualizada = 1;
}

if($rodadaVisualizada > $totalRodadas)
{
    $rodadaVisualizada = $totalRodadas;
}

$torneioEncerrado = !empty($dados['torneioFinalizado']);
if($torneioEncerrado)
{
?>
<div class="success">

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Torneio Encerrado</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

    <div class="form-card">

        <h1>Torneio Encerrado</h1>

        <p style="font-size:18px;margin-top:20px;">
            Todas as partidas foram disputadas com sucesso.
        </p>

        <p style="margin-top:10px;">
            O campeonato foi finalizado e a classificação geral já está disponível.
        </p>

        <br>

        <a href="../classificacao/classificacao.php" class="btn">
            Ver Classificação Final
        </a>

        <br><br>

        <a href="../index.html" class="btn">
            Voltar ao Menu
        </a>

    </div>

</div>

</body>
</html>

<?php
exit;
}

function buscarNome($id, $participantes)
{
    foreach($participantes as $p)
    {
        if($p['id'] == $id)
        {
            return $p['apelido']
            ?: $p['nome'];
        }
    }

    return "Jogador";
}

$rodada =
$rodadas[$rodadaVisualizada - 1];

$temAnterior =
$rodadaVisualizada > 1;

$temProxima =
$rodadaVisualizada < $totalRodadas;

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Rodadas</title>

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
🎾 Rodada <?= $rodadaVisualizada ?> de <?= $totalRodadas ?>
</h2>

<div class="rodada-nav">

<?php if($temAnterior): ?>
<a
href="?rodada=<?= $rodadaVisualizada - 1 ?>"
class="btn">
← Rodada anterior
</a>
<?php else: ?>
<span class="btn btn-disabled">← Rodada anterior</span>
<?php endif; ?>

<?php if($rodadaVisualizada != $rodadaAtual): ?>
<a
href="?rodada=<?= $rodadaAtual ?>"
class="btn">
Rodada atual
</a>
<?php endif; ?>

<?php if($temProxima): ?>
<a
href="?rodada=<?= $rodadaVisualizada + 1 ?>"
class="btn">
Próxima rodada →
</a>
<?php else: ?>
<span class="btn btn-disabled">Próxima rodada →</span>
<?php endif; ?>

</div>

<br>

<?php

foreach(
$rodada['partidas']
as $indice => $partida
):

?>

<div class="partida">

<h3>
Quadra <?= $partida['quadra'] ?>
</h3>

<p>

<strong>

<?= buscarNome(
$partida['duplaA'][0],
$participantes
) ?>

/

<?= buscarNome(
$partida['duplaA'][1],
$participantes
) ?>

</strong>

×

<strong>

<?= buscarNome(
$partida['duplaB'][0],
$participantes
) ?>

/

<?= buscarNome(
$partida['duplaB'][1],
$participantes
) ?>

</strong>

</p>

<br>

<?php if(
$partida['placarA'] === null
&& $rodadaVisualizada == $rodadaAtual
): ?>

<form
action="salvar_placar.php"
method="POST">

<input
type="hidden"
name="rodada"
value="<?= $rodadaVisualizada ?>">

<input
type="hidden"
name="partida"
value="<?= $indice ?>">

<div class="placar">

<input
type="number"
name="placarA"
required
min="0"
max="10">

<span>X</span>

<input
type="number"
name="placarB"
required
min="0"
max="10">

<button
type="submit"
class="btn">

Salvar

</button>

</div>

</form>

<?php elseif(
$partida['placarA'] === null
): ?>

<div class="pendente">

Ainda não jogada

</div>

<?php else: ?>

<div class="success">

Resultado:

<?= $partida['placarA'] ?>

x

<?= $partida['placarB'] ?>

</div>

<?php endif; ?>

</div>

<?php endforeach; ?>

</div>

</div>

<script src="../js/ui.js"></script>

</body>
</html>