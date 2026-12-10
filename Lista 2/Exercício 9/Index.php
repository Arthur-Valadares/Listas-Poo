<?php
require_once "Produto.php";

new Produto("Câmera", 1200);
new Produto("Impressora", 650);
new Produto("Webcam", 180);

echo " ---Lista de produtos cadastrados--- \n \n";

Produto::listarTodos();