<?php require_once 'MonitorEnergia.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Energia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h1>⚡ Energia</h1>

<form method="POST">
    <input type="number" name="anterior" placeholder="Leitura anterior" required>
    <input type="number" name="atual" placeholder="Leitura atual" required>

    <select name="bandeira">
        <option>Verde</option>
        <option>Amarela</option>
        <option>Vermelha</option>
    </select>

    <button>Calcular</button>
</form>

<?php
if ($_POST) {
    $e = new MonitorEnergia($_POST['anterior'], $_POST['atual'], $_POST['bandeira']);

    echo "<div class='resultado'>";
    echo $e->exibirFatura();
    echo "</div>";
}
?>


</div>

</body>
</html>