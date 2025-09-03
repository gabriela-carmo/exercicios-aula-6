<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cálculo de Desconto</title>
</head>
<body>
    <h1>Calculadora de Desconto</h1>
    <form method="post">
        <label for="valor_compra">Valor da Compra (R$): </label>
        <input type="number" name="valor_compra" id="valor_compra" step="0.01" required><br><br>

        <label for="possui_cupom">Possui cupom de desconto? </label>
        <input type="checkbox" name="possui_cupom" id="possui_cupom"><br><br>

        <input type="submit" value="Calcular Desconto">
    </form>

    <?php
    // Verifica se o formulário foi enviado
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Recebe os valores do formulário
        $valor_compra = $_POST['valor_compra'];
        $possui_cupom = isset($_POST['possui_cupom']) ? true : false;

        // Verifica se o valor da compra é maior que R$150 ou se o cliente possui cupom
        if ($valor_compra >= 150 || $possui_cupom) {
            $desconto = 10;  // 10% de desconto
            $valor_final = $valor_compra - ($valor_compra * $desconto / 100);
        } else {
            $desconto = 0;
            $valor_final = $valor_compra;
        }
        // Mensagem usando operador ternário
        echo "<p>Valor original da compra: R$" . number_format($valor_compra, 2, ',', '.') . "</p>";
        echo "<p><strong>" . ($desconto > 0 ? "Desconto de $desconto% aplicado." : "Sem desconto.") . "</strong></p>";
        echo "<p>Valor final a pagar: R$" . number_format($valor_final, 2, ',', '.') . "</p>";
    }
    ?>
</body>
</html>
