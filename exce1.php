<?php  
// Pega a cor enviada pelo formulário (ou vazio se nada foi enviado ainda)
$cor = $_POST['cor'] ?? "";

$resultado = ""; // Variável para guardar a resposta

if ($cor == "vermelho") {   
    $resultado = "PARE";
} elseif ($cor == "Verde") {   
    $resultado = "SIGA";
} elseif ($cor == "Amarelo") {
    $resultado = "ATENÇÃO";
} else {
    $resultado = "Cor inválida!";


}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sinal de Trânsito</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background-color: #f2f2f2;
        }
        select, button {
            padding: 10px;
            font-size: 16px;
        }
        .resultado {
            margin-top: 20px;
            font-size: 24px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>Simulador de Sinal de Trânsito</h1>

<form method="post">
    <label for="cor">Escolha uma cor:</label>
    <select name="cor" id="cor">
        <option value="vermelho">Vermelho</option>
        <option value="Amarelo">Amarelo</option>
        <option value="Verde">Verde</option>
        <option value="Rosa">Rosa</option>
    </select>
    <br><br>
    <button type="submit">Ver Resultado</button>
</form>

<div class="resultado">
    <?php 
        if ($resultado != "") {
            echo $resultado;
        }
    ?>
</div>

</body>
</html>
