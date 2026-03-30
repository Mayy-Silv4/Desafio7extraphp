<?php require_once 'ClubeFidelidade.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Fidelidade</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h1>🎁 Fidelidade</h1>

<form method="POST">
    <input type="text" name="cliente" placeholder="Nome" required>
    <input type="number" name="pontos" placeholder="Pontos atuais" required>
    <input type="number" name="compra" placeholder="Valor da compra" required>
    <input type="number" name="brinde" placeholder="Custo do brinde" required>
    <button>Calcular</button>
</form>

<?php
if ($_POST) {
    $cli = new ClubeFidelidade($_POST['cliente'], $_POST['pontos'], $_POST['compra']);
    $cli->converterParaPontos();

    $status = $cli->verificarResgate($_POST['brinde']);
    if ($status == "Resgate Autorizado") {
        $cli->aplicarResgate($_POST['brinde']);
    }

    echo "<div class='resultado'>";
    echo $status . "<br>";
    echo $cli->extrato();
    echo "</div>";
}
?>


</div>

</body>
</html>