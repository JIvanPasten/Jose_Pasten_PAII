<?php

class Evento
{
    // Propiedades
    public $descripcion;
    public $tipo;
    public $lugar;
    public $fecha;
    public $hora;

    // Constructor
    public function __construct($descripcion, $tipo, $lugar, $fecha, $hora)
    {
        $this->descripcion = $descripcion;
        $this->tipo = $tipo;
        $this->lugar = $lugar;
        $this->fecha = $fecha;
        $this->hora = $hora;
    }

    // Mostrar la información del evento
    public function mostrarEvento()
    {
        echo "<h3>$this->descripcion</h3>";
        echo "<p><strong>Tipo:</strong> $this->tipo</p>";
        echo "<p><strong>Lugar:</strong> $this->lugar</p>";
        echo "<p><strong>Fecha:</strong> $this->fecha</p>";
        echo "<p><strong>Hora:</strong> $this->hora</p>";
        echo "<hr>";
    }

    // Filtrar por tipo de evento
    public function filtrarPorTipo($tipoBuscado)
    {
        if (strtolower($this->tipo) == strtolower($tipoBuscado)) {
            $this->mostrarEvento();
        }
    }
}

?>