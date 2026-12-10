<?php

class Produto {
    public static $estoqueTotal = 0;

    private $nome;
    private $quantidade;

    public function __construct($nome, $quantidade) {
        $this->nome = $nome;
        $this->quantidade = $quantidade;

        self::$estoqueTotal += $quantidade;
    }
}

?>