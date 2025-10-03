<?php

// Função para validar o valor digitado
function validarEntrada($valor) {
    if (!is_numeric($valor) || $valor <= 0) {
        echo "<p>❌ Valor inválido. Digite um número maior que zero.</p>";
        echo '<a href="index.php">Voltar</a>';
        exit;
    }
}

// Captura os dados enviados pelo formulário
$valor = $_POST['valor'] ?? null;
$moeda = $_POST['moeda'] ?? null;

// Validação usando a função
validarEntrada($valor);

// Validação da moeda (sem função)
if (!$moeda || !in_array($moeda, ['dolar', 'euro', 'aud'])) {
    echo "<p>❌ Moeda não selecionada ou inválida.</p>";
    echo '<a href="index.php">Voltar</a>';
    exit;
}

// Define a taxa de câmbio conforme a moeda escolhida
if ($moeda === 'dolar') {
    $taxa = 5.00; // Exemplo: 1 USD = 5.00 BRL
    $simbolo = 'US$';
} elseif ($moeda === 'euro') {
    $taxa = 5.30; // Exemplo: 1 EUR = 5.30 BRL
    $simbolo = '€';
} elseif ($moeda === 'aud') {
    $taxa = 3.20; // Exemplo: 1 AUD = 3.20 BRL
    $simbolo = 'A$';
}

// Realiza a conversão
$valorConvertido = $valor / $taxa;

// Formata os valores
$valorRealFormatado = 'R$ ' . number_format($valor, 2, ',', '.');
$valorConvertidoFormatado = $simbolo . ' ' . number_format($valorConvertido, 2, ',', '.');

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Conversão</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Resultado da Conversão</h1>
        <p><strong>Valor em Reais:</strong> <?= $valorRealFormatado ?></p>
        <p><strong>Valor Convertido:</strong> <?= $valorConvertidoFormatado ?></p>
        <br>
        <a href="index.php"> Fazer nova conversão</a>
    </div>
</body>
</html>
