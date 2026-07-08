<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Configuração do Torneio</title>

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
⚙️ Configuração do Torneio
</h2>

<form
action="gerar_rodadas.php"
method="POST">

<div class="input-group">

<label>

Formato do Torneio

</label>

<select
name="formato"
required>

<option value="">
Selecione
</option>

<option value="rotativas">
Duplas Rotativas
</option>

<option value="fixas">
Duplas Fixas
</option>

</select>

</div>

<br>

<button
type="submit"
class="btn">

Gerar Rodadas

</button>

</form>

</div>

</div>

</body>
</html>