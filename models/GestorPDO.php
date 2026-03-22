<?php

class GestorPDO extends Connection
{
    public function __construct()
    {
        parent::__construct();
    }

    public function listar()
    {
        $consulta = "SELECT * FROM flotaVehiculos";
        $rtdo = $this->getConn()->query($consulta);
        $arrayVehiculos = [];

        while ($value = $rtdo->fetch(PDO::FETCH_ASSOC)) {

            if ($value['tipoVehiculo'] == "Coche") {
                $vehiculo = new Coche(
                    $value['numeroPuertas'],
                    $value['tipoCombustible'],
                    $value['id'],
                    $value['marca'],
                    $value['modelo'],
                    $value['matricula'],
                    $value['precioDia']
                );
            } elseif ($value['tipoVehiculo'] == "Motocicleta") {
                $vehiculo = new Motocicleta(
                    $value['cilindrada'],
                    $value['incluyeCasco'],
                    $value['id'],
                    $value['marca'],
                    $value['modelo'],
                    $value['matricula'],
                    $value['precioDia']
                );
            }

            $arrayVehiculos[] = $vehiculo;
        }

        return $arrayVehiculos;
    }

    public function buscarPorId($id)
    {
        $consulta = "SELECT * FROM flotaVehiculos WHERE id = $id";
        $rtdo = $this->getConn()->query($consulta);
        $value = $rtdo->fetch(PDO::FETCH_ASSOC);

        if (!$value) return null;

        if ($value['tipoVehiculo'] == "Coche") {
            return new Coche(
                $value['numeroPuertas'],
                $value['tipoCombustible'],
                $value['id'],
                $value['marca'],
                $value['modelo'],
                $value['matricula'],
                $value['precioDia']
            );
        } elseif ($value['tipoVehiculo'] == "Motocicleta") {
            return new Motocicleta(
                $value['cilindrada'],
                $value['incluyeCasco'],
                $value['id'],
                $value['marca'],
                $value['modelo'],
                $value['matricula'],
                $value['precioDia']
            );
        }

        return null;
    }

    public function insertar($vehiculo)
    {
        if ($vehiculo instanceof Coche) {
            $consulta = "INSERT INTO flotaVehiculos
                (tipoVehiculo, marca, modelo, matricula, precioDia, numeroPuertas, tipoCombustible)
                VALUES
                ('Coche', '{$vehiculo->getMarca()}', '{$vehiculo->getModelo()}',
                '{$vehiculo->getMatricula()}', '{$vehiculo->getPrecioDia()}',
                '{$vehiculo->getNumeroPuertas()}', '{$vehiculo->getTipoCombustible()}')";
        }

        if ($vehiculo instanceof Motocicleta) {
            $consulta = "INSERT INTO flotaVehiculos
                (tipoVehiculo, marca, modelo, matricula, precioDia, cilindrada, incluyeCasco)
                VALUES
                ('Motocicleta', '{$vehiculo->getMarca()}', '{$vehiculo->getModelo()}',
                '{$vehiculo->getMatricula()}', '{$vehiculo->getPrecioDia()}',
                '{$vehiculo->getCilindrada()}', '{$vehiculo->getIncluyeCasco()}')";
        }

        return $this->getConn()->query($consulta);
    }

    public function actualizar($vehiculo)
    {
        if ($vehiculo instanceof Coche) {
            $consulta = "UPDATE flotaVehiculos SET
                marca = '{$vehiculo->getMarca()}',
                modelo = '{$vehiculo->getModelo()}',
                matricula = '{$vehiculo->getMatricula()}',
                precioDia = '{$vehiculo->getPrecioDia()}',
                numeroPuertas = '{$vehiculo->getNumeroPuertas()}',
                tipoCombustible = '{$vehiculo->getTipoCombustible()}'
                WHERE id = {$vehiculo->getId()}";
        }

        if ($vehiculo instanceof Motocicleta) {
            $consulta = "UPDATE flotaVehiculos SET
                marca = '{$vehiculo->getMarca()}',
                modelo = '{$vehiculo->getModelo()}',
                matricula = '{$vehiculo->getMatricula()}',
                precioDia = '{$vehiculo->getPrecioDia()}',
                cilindrada = '{$vehiculo->getCilindrada()}',
                incluyeCasco = '{$vehiculo->getIncluyeCasco()}'
                WHERE id = {$vehiculo->getId()}";
        }

        return $this->getConn()->query($consulta);
    }

    public function eliminar($id)
    {
        $consulta = "DELETE FROM flotaVehiculos WHERE id = $id";
        return $this->getConn()->query($consulta);
    }
}