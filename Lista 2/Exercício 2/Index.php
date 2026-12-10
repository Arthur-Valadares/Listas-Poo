<?php

require_once "Produto.php";

new Produto("Caderno", 1);
new Produto("Caneta", 30);
new Produto("Borracha", 15);

echo "Estoque total: ";
echo Produto::$estoqueTotal . " Itens";

?>