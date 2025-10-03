<?php

// Função para validar o valor digitado
function validarEntrada($valor) {
    if (!is_numeric($valor) || $valor <= 0) {
        exibirMensagem("Valor inválido. Digite um número maior que zero.");
    }
}

// Função para exibir mensagens 
function exibirMensagem($mensagem) {
    echo "<p>$mensagem</p>";
    echo '<a href="index.php">Voltar</a>';
    exit;
}

// Captura os dados enviados pelo formulário
$valor = $_POST['valor'] ?? null;
$moeda = $_POST['moeda'] ?? null;

// Valida o valor
validarEntrada($valor);

// Valida a moeda selecionada
if (!$moeda || !in_array($moeda, ['dolar', 'euro', 'aud'])) {
    exibirMensagem(" Moeda não selecionada ou inválida.");
}

// Define a taxa de câmbio e o símbolo da moeda
if ($moeda === 'dolar') {
    $taxa = 5.00;
    $simbolo = 'US$';
} elseif ($moeda === 'euro') {
    $taxa = 5.30;
    $simbolo = '€';
} elseif ($moeda === 'aud') {
    $taxa = 3.20;
    $simbolo = 'A$';
}

// Realiza a conversão
$valorConvertido = $valor / $taxa;

// Formata os valores
$valorRealFormatado = 'R$ ' . number_format($valor, 2, ',', '.');
$valorConvertidoFormatado = $simbolo . ' ' . number_format($valorConvertido, 2, ',', '.');

function converterParaDolar($valorEmReais) {
    $taxaDolar = 5.00; // 1 USD = R$ 5.00
    return $valorEmReais / $taxaDolar;
}

function converterParaEuro($valorEmReais){
$taxaEuro = 5.30; 
return $valorEmReais / $taxaEuro
}

function converterParaAud($valorEmReais){
$taxaAud = 3.20; 
return $valorEmReais / $taxaAud
}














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
        <a href="index.php"> Fazer nova conversão </a>
    </div>
</body>
</html>
