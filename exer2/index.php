<?php require_once 'PedidoRestaurante.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Restaurante</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h1>🍔 Restaurante</h1>

<form method="POST">
    <input type="number" name="consumo" placeholder="Consumo" required>
    <input type="number" name="pessoas" placeholder="Pessoas" required>
    <input type="number" name="couvert" placeholder="Couvert" required>
    <button>Calcular</button>
</form>

<?php
if ($_POST) {
    $res = new PedidoRestaurante($_POST['consumo'], $_POST['pessoas']);
    $res->adicionarCouvert($_POST['couvert']);

    echo "<div class='resultado'>";
    echo $res->exibirConta();
    echo "</div>";
}
?>


</div>

</body>
</html>