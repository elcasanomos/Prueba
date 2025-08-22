<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Datos del Empleado</title>
</head>
<body>
    <h1>Datos del Empleado</h1>
    <form method="POST" action="">
        <label for="Nom">Nombre: </label>
        <input type="text" name="Nombre" required>
        <br><br>
        <label for="Suel">Sueldo: </label>
        <input type="number" name="Sueldo" step="0.01" min="0" required>
        <br><br>
        <label for="Bon">Bono: </label>
        <input type="number" name="Bono" step="0.01" min="0" required>
        <br><br>
        <input type="submit" value="Mostrar Datos">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $Nombre = $_POST['Nombre'];
        $Sueldo = $_POST['Sueldo'];
        $Bono = $_POST['Bono'];

        if (!empty($Nombre) && is_numeric($Sueldo) && $Sueldo >= 0 && is_numeric($Bono) && $Bono >= 0) {
            $descuento = $Sueldo * 0.12;
            $total = $Sueldo + $Bono - $descuento;

            echo "<h2>Resultados:</h2>";
            echo "Nombre: " . ($Nombre) . "<br>";
            echo "Sueldo: $" . ($Sueldo, 2) . "<br>";
            echo "Bono: $" . ($Bono, 2) . "<br>";
            echo "Descuento (12%): $" .($descuento, 2) . "<br>";
            echo "Total: $" . ($total, 2) . "<br>";
        } else {
            echo "<p style='color:red;'>Por favor ingrese datos válidos.</p>";
        }
    }
    ?>
</body>
</html>