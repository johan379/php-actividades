<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la operaccion</title>
    <link rel="stylesheet" href="formulariotres.css">
    
</head>
<body>
    <h2>RESULTADO</h2>
    <?php
    if ($_SERVER["REQUEST_METHOD"] =="POST"){
        $saldo_inicial = $_POST['saldo_inicial'];
        $operacion = $_POST['operacion'];
        $valor = $_POST['valor'];

        switch($operacion){
            case "depositar":
            $saldo_final = $saldo_inicial + $valor;
            echo "<p> Has depositado <strong> $valor</strong>.</p>";
            echo "<p>Saldo final: <strong>$saldo_final</strong></p>";
            break;

            case "retirar":
              if ($valor > $saldo_inicial) {
                echo "<p class='error'>No puedes retirar más de lo que tienes.</p>";
                echo "<p>Saldo actual: <strong>$saldo_inicial</strong></p>";

        }else{
            $saldo_final = $saldo_inicial - $valor;
            echo "<p>Has retirado <strong>$valor</strong>.</p>";
            echo "<p>Saldo final: <strong>$saldo_final</strong></p>";
        }
        break;
        case "consultar":
        echo "<p> tu saldo actual es: <strong>$saldo_inicial</strong></p>";
        
        break;
        default:
        echo "<p class ='error'> operaccion no valida.</p> ";

    }
}else {
    echo "<p class='error'> no se recibieron datos del formulario.<p/>";
}
    ?>
    
</body>
</html>