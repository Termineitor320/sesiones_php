<?php
session_start();

if(isset($_POST["usuario"])){
    $_SESSION["usuario"] = $_POST["usuario"];
    header("Location: panel.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Iniciar Sesión</h2>

<form method="POST">
    <input type="text" name="usuario" placeholder="Ingrese su nombre">
    <button type="submit">Entrar</button>
</form>

</body>
</html>