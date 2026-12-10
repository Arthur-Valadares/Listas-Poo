<?php

class Produto {

    const DESCONTO_MAXIMO = 0.20;

    private $nome;
    private $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }

    public function calcularPrecoComDesconto() {
        return $this->preco * (1 - self::DESCONTO_MAXIMO);
    }
}

?>