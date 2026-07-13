<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $descripcion = $_POST["descripcion"];
    $tipo = $_POST["tipo"];
    $lugar = $_POST["lugar"];
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];


    echo "<h2>Evento registrado correctamente</h2>";

    echo "<p><strong>Descripción:</strong> $descripcion</p>";
    echo "<p><strong>Tipo de evento:</strong> $tipo</p>";
    echo "<p><strong>Lugar:</strong> $lugar</p>";
    echo "<p><strong>Fecha:</strong> $fecha</p>";
    echo "<p><strong>Hora:</strong> $hora</p>";

}

?>