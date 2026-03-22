<?php

class Motocicleta extends Vehiculo
{
    protected $cilindrada;
    protected $incluyeCasco;

    function __construct($cilindrada, $incluyeCasco, $id, $marca, $modelo, $matricula, $precioDia)
    {
        parent::__construct($id, $marca, $modelo, $matricula, $precioDia);
        $this->cilindrada = $cilindrada;
        $this->incluyeCasco = $incluyeCasco;

    }

    public function getCilindrada()
    {
        return $this->cilindrada;
    }

    public function setCilindrada($cilindrada)
    {
        $this->cilindrada = $cilindrada;
    }

    public function getIncluyeCasco()
    {
        return $this->incluyeCasco;
    }

    public function setIncluyeCasco($incluyeCasco)
    {
        $this->incluyeCasco = $incluyeCasco;
    }


    public function calcularAlquiler($dias)
    {
        if ($this->incluyeCasco == 1) {
            return ($dias * $this->precioDia) + 10;
        } else {
            return $dias * $this->precioDia;
        }

    }
}