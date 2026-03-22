<?php
ob_start();
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Gestión de Flota</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <?php

        require_once "autoload.php";

        echo '<h1 style="font-family: Syne, sans-serif; font-size:28px; font-weight:800; margin-bottom:24px;">Gestión de Flota de Vehículos</h1>';

        $gestor = new GestorPDO();
        $controller = new VehiculoController($gestor);

        $action = $_GET["action"] ?? "index";

        switch ($action) {
            case "crear":
                $controller->crear();
                break;
            case "editar":
                $controller->editar();
                break;
            case "eliminar":
                $controller->eliminar();
                break;
            case "calcular":
                $controller->calcular();
                break;
            default:
                $controller->index();
                break;
        }

        ?>

    </div>
</body>

</html>
<?php ob_end_flush(); ?>