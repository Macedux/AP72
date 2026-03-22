<?php

class Coche extends Vehiculo
{
    protected $numeroPuertas;
    protected $tipoCombustible;

    function __construct($numeroPuertas, $tipoCombustible, $id, $marca, $modelo, $matricula, $precioDia)
    {
        parent::__construct($id, $marca, $modelo, $matricula, $precioDia);
        $this->numeroPuertas = $numeroPuertas;
        $this->tipoCombustible = $tipoCombustible;

    }

    public function getNumeroPuertas()
    {
        return $this->numeroPuertas;
    }

    public function setNumeroPuertas($numeroPuertas)
    {
        $this->numeroPuertas = $numeroPuertas;
    }

    public function getTipoCombustible()
    {
        return $this->tipoCombustible;
    }

    public function setTipoCombustible($tipoCombustible)
    {
        $this->tipoCombustible = $tipoCombustible;
    }


    public function calcularAlquiler($dias)
    {
        if ($this->tipoCombustible == "electrico") {
            return ($dias * $this->precioDia) * 1.05;
        } else {
            return $dias * $this->precioDia;
        }

    }
}