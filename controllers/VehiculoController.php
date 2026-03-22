<?php

class VehiculoController
{
    private $gestor;

    public function __construct($gestor)
    {
        $this->gestor = $gestor;
    }

    public function index()
    {
        $vehiculos = $this->gestor->listar();
        include "views/listar.php";
    }

    public function calcular()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $id   = $_POST["id"];
            $dias = intval($_POST["dias"]);

            $vehiculo = $this->gestor->buscarPorId($id);

            if ($vehiculo && $dias > 0) {
                $resultado = $vehiculo->calcularAlquiler($dias);

                $_SESSION['calculos'][$id] = [
                    'dias'      => $dias,
                    'resultado' => $resultado
                ];
            }
        }

        header("Location: index.php");
        exit();
    }

    public function crear()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $tipoVehiculo = $_POST["tipoVehiculo"];
            $marca        = $_POST["marca"];
            $modelo       = $_POST["modelo"];
            $matricula    = $_POST["matricula"];
            $precioDia    = $_POST["precioDia"];

            if ($tipoVehiculo == "Coche") {
                $vehiculo = new Coche(
                    $_POST["numeroPuertas"],
                    $_POST["tipoCombustible"],
                    null,
                    $marca,
                    $modelo,
                    $matricula,
                    $precioDia
                );
            } elseif ($tipoVehiculo == "Motocicleta") {
                $vehiculo = new Motocicleta(
                    $_POST["cilindrada"],
                    isset($_POST["incluyeCasco"]) ? 1 : 0,
                    null,
                    $marca,
                    $modelo,
                    $matricula,
                    $precioDia
                );
            }

            if (isset($vehiculo)) {
                $this->gestor->insertar($vehiculo);
            }

            header("Location: index.php");
            exit();
        }

        include "views/crear.php";
    }

    public function editar()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $id        = $_POST["id"];
            $marca     = $_POST["marca"];
            $modelo    = $_POST["modelo"];
            $matricula = $_POST["matricula"];
            $precioDia = $_POST["precioDia"];

            $vehiculoActual = $this->gestor->buscarPorId($id);

            if ($vehiculoActual instanceof Coche) {
                $vehiculo = new Coche(
                    $_POST["numeroPuertas"],
                    $_POST["tipoCombustible"],
                    $id,
                    $marca,
                    $modelo,
                    $matricula,
                    $precioDia
                );
            } elseif ($vehiculoActual instanceof Motocicleta) {
                $vehiculo = new Motocicleta(
                    $_POST["cilindrada"],
                    isset($_POST["incluyeCasco"]) ? 1 : 0,
                    $id,
                    $marca,
                    $modelo,
                    $matricula,
                    $precioDia
                );
            }

            if (isset($vehiculo)) {
                $this->gestor->actualizar($vehiculo);
            }

            header("Location: index.php");
            exit();
        }

        if (isset($_GET["id"])) {
            $vehiculo = $this->gestor->buscarPorId($_GET["id"]);
            include "views/editar.php";
        }
    }

    public function eliminar()
    {
        if (isset($_GET['id'])) {
            $this->gestor->eliminar($_GET['id']);
        }

        header("Location: index.php");
        exit();
    }
}