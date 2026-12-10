<?php

require_once "Produto.php";

$produto1 = new Produto(
    "Notebook",
    Produto::STATUS_DISPONIVEL
);

$produto2 = new Produto(
    "Celular",
    Produto::STATUS_VENDIDO
);

$produto3 = new Produto(
    "Tablet",
    Produto::STATUS_RESERVADO
);

$produto1->exibir();
$produto2->exibir();
$produto3->exibir();

?>