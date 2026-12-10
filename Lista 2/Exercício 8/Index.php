<?php

require_once "Produto.php";
require_once "Utilitario.php";

$produto1 = new Produto("Teclado", 150);
$produto2 = new Produto("Mouse", 80);

$produto1->exibir();
$produto2->exibir();

echo "\n";

echo "Total de objetos criados: ";
echo Produto::$contador;

echo "\n";

echo "Formatação de preço: ";

echo Utilitario::formatarPreco(99.90);