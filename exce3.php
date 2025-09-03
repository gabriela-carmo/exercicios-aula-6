<?php
// Pega o valor do formulário (ou vazio se não foi enviado ainda)
$dia_semana = $_POST['dia'] ?? "";
$resultado = "";

// Só executa se o usuário escolheu algum dia
if ($dia_semana != "") {
    switch ($dia_semana) {
        case 1:
            $resultado = "Domingo - Fim de semana!";
            break;
        case 2:
            $resultado = "Segunda-feira - Dia útil.";
            break;
        case 3:
            $resultado = "Terça-feira - Dia útil.";
            break;
        case 4:
            $resultado = "Quarta-feira - Dia útil.";
            break;
        case 5:
            $resultado = "Quinta-feira - Dia útil.";
            break;
        case 6:
            $resultado = "Sexta-feira - Dia útil.";
            break;
        case 7:
            $resultado = "Sábado - Fim de semana!";
            break;
        default: 
            $resultado = "Número inválido! Digite um valor de 1 a 7.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dia da Semana</title>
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

<h1>Descubra o Dia da Semana</h1>

<form method="post">
    <label for="dia">Digite um número de 1 a 7:</label><br>
    <input type="number" name="dia" id="dia" min="1" max="10" required
           value="<?= htmlspecialchars($dia_semana) ?>"><br><br>
    <button type="submit">Ver Resultado</button>
</form>

<div class="resultado">
    <?php echo $resultado; ?>
</div>

</body>
</html>
