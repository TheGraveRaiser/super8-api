<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Cadastro de Participantes</title>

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
👥 Cadastro dos 8 Participantes
</h2>

<form
action="salvar_participantes.php"
method="POST">

<?php for($i=1;$i<=8;$i++): ?>

<h3 style="margin-top:20px;">
Participante <?= $i ?>
</h3>

<div class="input-group">

<label>
Nome Completo
</label>

<input
type="text"
name="nome[]"
required>

</div>

<div class="input-group">

<label>
Apelido (Opcional)
</label>

<input
type="text"
name="apelido[]">

</div>

<hr style="margin:20px 0;">

<?php endfor; ?>

<button
type="submit"
class="btn">

Salvar Participantes

</button>

</form>

</div>

</div>

<script src="../js/ui.js"></script>

</body>
</html>