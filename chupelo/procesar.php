<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
</head>
<body>
    <h2>RESULTADO DE LAS OPERACIONES</h2>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $n1 = $_POST['txtnum1'];
        $n2 = $_POST['txtnum2'];
        $oper = $_POST['Operaciones'];

        switch ($oper) {
            case "suma":
                $resultado = $n1 + $n2;
                echo "<p>$n1 + $n2 = <strong>$resultado</strong></p>";
                break;

            case "resta":
                $resultado = $n1 - $n2;
                echo "<p>$n1 - $n2 = <strong>$resultado</strong></p>";
                break;

            case "multiplicacion":
                $resultado = $n1 * $n2;
                echo "<p>$n1 * $n2 = <strong>$resultado</strong></p>";
                break;

            case "divi":
                if ($n2 != 0) {
                    $resultado = $n1 / $n2;
                    echo "<p>$n1 / $n2 = <strong>$resultado</strong></p>";
                } else {
                    echo "<p style='color:red'>No se puede dividir por 0</p>";
                }
                break;

            default:
                echo "<p style='color:red'>Operación no válida</p>";
        }
    } else {
        echo "<p style='color:red'>No se recibieron datos del formulario</p>";
    }
    ?>
</body>
</html>
