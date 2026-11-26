<?php
// Función que recibe el número y genera la tabla
function generarTabla($numero) {
    echo "<h3>Tabla de multiplicar de $numero:</h3>";
    
    // Ciclo for del 1 al 10
    for ($i = 1; $i <= 10; $i++) {
        $resultado = $numero * $i;
        echo "$numero x $i = $resultado<br>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Multiplicar</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 30px auto; padding: 20px; }
        form { background: #f0f0f0; padding: 20px; border-radius: 8px; }
        input, button { padding: 8px; margin: 5px 0; font-size: 16px; }
        button { background: #0066cc; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .resultado { margin-top: 20px; padding: 15px; background: #e8f4ea; border-radius: 8px; }
    </style>
</head>
<body>

    <h2>🔢 Generador de Tablas de Multiplicar</h2>

    <!-- Formulario que envía los datos al mismo archivo -->
    <form method="post" action="">
        <label>Ingresa un número:</label><br>
        <input type="number" name="numero" min="1" max="100" required><br><br>
        <button type="submit">Generar Tabla</button>
    </form>

    <?php
    // Verificamos si el formulario fue enviado
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $num = (int)$_POST["numero"]; // Convertimos a entero
        echo "<div class='resultado'>";
        generarTabla($num); // Llamamos a la función
        echo "</div>";
    }
    ?>

</body>
</html>
