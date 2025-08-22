<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h2>Resultado de la Nota</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nota = $_POST['nota'];

        if (is_numeric($nota) && $nota >= 0 && $nota <= 100) {
            if ($nota >= 90) {
                $clasificacion = "Excelente";
            } elseif ($nota >= 80) {
                $clasificacion = "Bueno";
            } elseif ($nota >= 70) {
                $clasificacion = "Aprobado";
            } else {
                $clasificacion = "Reprobado";
            }

            echo "<p>su nota es: $nota. Resultado: <strong>$clasificacion</strong></p>";
        } else {
            echo "<p style='color:red;'>La nota ingresada no es válida. Debe estar entre 0 y 100.</p>";
        }
    } else {
        echo "<p style='color:red;'>No se recibió ningún dato.</p>";
    }
    ?>
</body>
</html>
