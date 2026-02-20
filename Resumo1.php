<?php

// Dados
$carrinho = [
    ["id" => 1, "nome" => "SSD 512GB", "preco" => 280.00, "quantidade" => 1],
    ["id" => 2, "nome" => "Memória RAM 8GB", "preco" => 150.00, "quantidade" => 2],
    ["id" => 3, "nome" => "Cabo HDMI 2.0", "preco" => 25.00, "quantidade" => 4],
    ["id" => 4, "nome" => "Mouse Gamer", "preco" => 120.00, "quantidade" => 1],
    ["id" => 5, "nome" => "Teclado Mecânico", "preco" => 350.00, "quantidade" => 1],
    ["id" => 6, "nome" => "Fonte 600W", "preco" => 420.00, "quantidade" => 1],
    ["id" => 7, "nome" => "HD Externo 1TB", "preco" => 390.00, "quantidade" => 1],
    ["id" => 8, "nome" => "Headset USB", "preco" => 180.00, "quantidade" => 2],
];

echo "<h1>Resumo do pedido</h1><br>";

$total = 0;

foreach ($carrinho as $produtos) {

    // cela façon doc on calcule un subtotal.
    $subtotal = $produtos["preco"] * $produtos["quantidade"];
     
    // la valeur total avec le subtotal
    $total += $subtotal;
        // Bonus ID 
    echo "Id: " . $produtos["id"] . "<br>";
    echo "Produto: " . $produtos["nome"] . "<br>";
    echo "Preço: R$ " . number_format($produtos["preco"], 2, ",", ".") . "<br>";
    echo "Quantidade: " . $produtos["quantidade"] . "<br>";
    echo "Subtotal: R$ " . number_format($subtotal, 2, ",", ".") . "<br><br>";
}

// calcular desconto 10/100
$desconto = $total * 0.10;

// total final
$total_final = $total - $desconto;

 /// Mostrar resultado por usuario.
echo "<h3>Total da compra: R$ " . number_format($total, 2, ",", ".") . "</h3>";
echo "<h3>Desconto Aplicado (10%): R$ " . number_format($desconto, 2, ",", ".") . "</h3>";
echo "<h2>Total Final a Pagar: R$ " . number_format($total_final, 2, ",", ".") . "</h2>";

?>