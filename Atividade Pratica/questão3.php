<?php

$cardapio = [
    1 => ["produto" => "X-Burguer", "preco" => 18.00],
    2 => ["produto" => "X-Salada", "preco" => 20.00],
    3 => ["produto" => "Batata Frita", "preco" => 15.00],
    4 => ["produto" => "Refrigerante", "preco" => 8.00],
    5 => ["produto" => "Suco Natural", "preco" => 10.00]
];

echo "Digite o nome do cliente: ";
$cliente = trim(fgets(STDIN));

$pedido = [];
$totalGeral = 0;

do {
    echo "\n=== CARDÁPIO ===\n";
    foreach ($cardapio as $codigo => $item) {
        echo "$codigo - {$item['produto']} - R$ " . number_format($item['preco'], 2) . "\n";
    }

    do {
        echo "Digite o código do produto: ";
        $codigoProduto = intval(trim(fgets(STDIN)));

        if (!isset($cardapio[$codigoProduto])) {
            echo "Código inválido! Tente novamente.\n";
        }
    } while (!isset($cardapio[$codigoProduto]));

    do {
        echo "Digite a quantidade desejada: ";
        $quantidade = intval(trim(fgets(STDIN)));

        if ($quantidade <= 0) {
            echo "Quantidade inválida! Digite um valor maior que zero.\n";
        }
    } while ($quantidade <= 0);

    $produto = $cardapio[$codigoProduto]["produto"];
    $preco = $cardapio[$codigoProduto]["preco"];
    $subtotal = $preco * $quantidade;

    $pedido[] = [
        "produto" => $produto,
        "quantidade" => $quantidade,
        "preco" => $preco,
        "subtotal" => $subtotal
    ];

    $totalGeral += $subtotal;

    echo "Deseja adicionar mais produtos? (s/n): ";
    $continuar = strtolower(trim(fgets(STDIN)));

} while ($continuar == "s");

do {
    echo "\nTotal a pagar: R$ " . number_format($totalGeral, 2) . "\n";
    echo "Informe o valor pago pelo cliente: R$ ";
    $valorPago = floatval(trim(fgets(STDIN)));

    if ($valorPago < $totalGeral) {
        echo "Valor insuficiente! O cliente precisa pagar pelo menos R$ " . number_format($totalGeral, 2) . "\n";
    }
} while ($valorPago < $totalGeral);

$troco = $valorPago - $totalGeral;

echo "\n=== RESUMO DO PEDIDO ===\n";
echo "Cliente: $cliente\n";

foreach ($pedido as $item) {
    echo "Produto: {$item['produto']}\n";
    echo "Quantidade: {$item['quantidade']}\n";
    echo "Subtotal: R$ " . number_format($item['subtotal'], 2) . "\n";
    echo "----------------------\n";
}

echo "Total: R$ " . number_format($totalGeral, 2) . "\n";
echo "Valor pago: R$ " . number_format($valorPago, 2) . "\n";
echo "Troco: R$ " . number_format($troco, 2) . "\n";
?>