<?php require_once 'DesempenhoVendas.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Vendas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h1>💰 Vendas</h1>

<form method="POST">
    <input type="text" name="nome" placeholder="Nome" required>
    <input type="number" name="salario" placeholder="Salário base" required>
    <input type="number" name="vendas" placeholder="Total vendido" required>
    <input type="number" name="meta" placeholder="Meta" required>
    <button>Calcular</button>
</form>

<?php
if ($_POST) {
    $v = new DesempenhoVendas($_POST['nome'], $_POST['salario'], $_POST['vendas']);

    echo "<div class='resultado'>";
    echo $v->exibirContraCheque($_POST['meta']);
    echo "</div>";
}
?>


</div>

</body>
</html>