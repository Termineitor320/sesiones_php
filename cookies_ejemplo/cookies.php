<?php
// 1. leer la cookie actual. si no existe, empezar en 0.
$visitas = isset($_COOKIE["contador"]) ? $_COOKIE["contador"] : 0;

// 2. Sumar 1 a lavisita actual.
$visitas++;

// 3. Guardar el nuevo valor en la cookie, con una duración de 1 día.
setcookie("contador", $visitas, time() + 86400);
?>
<h1>has visitado esta página <?php echo $visitas; ?> veces.</h1>
<p>Refresca la página (F5) para ver el contador incrementarse.</p>