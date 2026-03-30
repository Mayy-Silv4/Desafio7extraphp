<?php require_once 'LocadoraVeiculo.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Locadora</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h1>🚗 Locadora</h1>

<form method="POST">
    <input type="text" name="modelo" placeholder="Modelo" required>
    <input type="number" name="diaria" placeholder="Valor da diária" required>
    <input type="number" name="kmInicial" placeholder="KM Inicial" required>
    <input type="number" name="kmFinal" placeholder="KM Final" required>
    <input type="number" name="dias" placeholder="Dias" required>
    <input type="number" name="limite" placeholder="KM grátis" required>
    <input type="number" name="valorKm" placeholder="Valor por KM" required>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_POST) {
    $loc = new LocadoraVeiculo(
        $_POST['modelo'],
        $_POST['diaria'],
        $_POST['kmInicial'],
        $_POST['kmFinal']
    );

    echo "<div class='resultado'>";
    echo $loc->gerarFatura($_POST['dias'], $_POST['limite'], $_POST['valorKm']);
    echo "</div>";
}
?>

</div>

</body>
</html>