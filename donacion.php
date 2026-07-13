<?php

function procesarDonacion($nombre, $monto)
{
    $codigo = "DON-" . rand(1000, 9999);

    echo "<h2>Donación registrada</h2>";
    echo "<p>Gracias <strong>$nombre</strong> por tu aporte de $" . number_format($monto, 0, ",", ".") . ".</p>";
    echo "<p>Código de confirmación: <strong>$codigo</strong></p>";
    echo "<p>Esta es una simulación. No se ha realizado ningún pago real.</p>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = htmlspecialchars($_POST["nombre"]);
    $monto = intval($_POST["monto"]);

    procesarDonacion($nombre, $monto);
}

?>