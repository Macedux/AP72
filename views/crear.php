<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Crear Vehículo</title>
</head>

<body>

    <h1>Añadir Vehículo</h1>

    <form method="POST" action="index.php?action=crear">

        <label>Tipo de vehículo:</label>
        <select name="tipoVehiculo" id="tipoVehiculo">
            <option value="Coche">Coche</option>
            <option value="Motocicleta">Motocicleta</option>
        </select>

        <br><br>

        <label>Marca:</label>
        <input type="text" name="marca" required>

        <br><br>

        <label>Modelo:</label>
        <input type="text" name="modelo" required>

        <br><br>

        <label>Matrícula:</label>
        <input type="text" name="matricula" required>

        <br><br>

        <label>Precio por día:</label>
        <input type="number" step="0.01" name="precioDia" required>

        <br><br>

        <!-- Campos de coche -->
        <div id="camposCoche">

            <label>Número de puertas:</label>
            <input type="number" name="numeroPuertas">

            <br><br>

            <label>Tipo de combustible:</label>
            <select name="tipoCombustible">
                <option value="gasolina">Gasolina</option>
                <option value="diesel">Diésel</option>
                <option value="electrico">Eléctrico</option>
                <option value="hibrido">Híbrido</option>
            </select>

        </div>

        <!-- Campos de moto -->
        <div id="camposMoto" style="display:none;">

            <label>Cilindrada:</label>
            <input type="number" name="cilindrada">

            <br><br>

            <label>Incluye casco:</label>
            <input type="checkbox" name="incluyeCasco" value="1">

        </div>

        <br><br>

        <button type="submit" class="btn btn-primary">Guardar vehículo</button>

    </form>

    <br>

    <a href="index.php">Volver</a>

    <script>

        const tipoVehiculo = document.getElementById("tipoVehiculo");
        const coche = document.getElementById("camposCoche");
        const moto = document.getElementById("camposMoto");

        tipoVehiculo.addEventListener("change", function () {

            if (this.value === "Coche") {
                coche.style.display = "block";
                moto.style.display = "none";
            } else {
                coche.style.display = "none";
                moto.style.display = "block";
            }

        });

    </script>

</body>

</html>