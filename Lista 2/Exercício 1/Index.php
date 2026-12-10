<?php
require_once "Produto.php";

new Produto("Teclado", 120);
new Produto("Mouse", 60);
new Produto("Monitor", 850);

echo "Quantidade de produtos criados: ";
echo Produto::$contador;

?>