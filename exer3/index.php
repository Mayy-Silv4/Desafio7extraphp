<?php require_once 'SistemaLogin.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h1>🔐 Login</h1>

<form method="POST">
    <input type="text" name="usuario" placeholder="Usuário" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button>Entrar</button>
</form>

<?php
$login = new SistemaLogin("admin", "1234");

if ($_POST) {
    echo "<div class='resultado'>";
    echo $login->exibirStatus($_POST['usuario'], $_POST['senha']);
    echo "</div>";
}
?>


</div>

</body>
</html>