<?php
session_start();

if(!isset($_SESSION["usuario"])){
    die("Acceso denegado");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel</title>
</head>
<body>

<h1>Bienvenido <?php echo $_SESSION["usuario"]; ?></h1>

<a href="logout.php">Cerrar Sesión</a>

</body>
</html>