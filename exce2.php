<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$peso = $_POST['peso'] ?? "";
$altura = $_POST['altura'] ?? "";
$resultado = "";

if ($peso != "" && $altura != "") {
    $imc = $peso / ($altura * $altura);

    if ($imc < 18.5) {
        $classificacao = "Abaixo do peso";
    } elseif ($imc >= 18.5 && $imc <= 24.9) {
        $classificacao = "Peso normal";
    } elseif ($imc >= 25 && $imc <= 29.9) {
        $classificacao = "Sobrepeso";
    } elseif ($imc >= 30) {
        $classificacao = "Obesidade";
    }

    $resultado = "Seu IMC é: " . number_format($imc, 2) . "<br>" .
                 "Classificação: " . $classificacao;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de IMC</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 40px;
            background-color: #f2f2f2;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 12px;
            display: inline-block;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        input, button {
            padding: 10px;
            margin: 5px;
            font-size: 16px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        .resultado {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>Calculadora de IMC</h1>

<form method="post">
    <label>Peso (kg):</label><br>
    <input type="number" step="0.1" name="peso" required value="<?= htmlspecialchars($peso) ?>"><br><br>

    <label>Altura (m):</label><br>
    <input type="number" step="0.01" name="altura" required value="<?= htmlspecialchars($altura) ?>"><br><br>

    <button type="submit">Calcular IMC</button>
</form>

<div class="resultado">
    <?php echo $resultado; ?>
</div>

</body>
</html>