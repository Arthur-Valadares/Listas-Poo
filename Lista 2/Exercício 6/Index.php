<?php

require_once "Produto.php";

$produto = new Produto("Fone de ouvido", 250);

echo "Desconto máximo: ";
echo Produto::DESCONTO_MAXIMO * 100 . "%";

echo "\n";

echo "Preço com desconto: R$ ";

echo number_format(
    $produto->calcularPrecoComDesconto(),
    2,
    ",",
    "."
);

?>