<?php

class Produto {

    const STATUS_DISPONIVEL = "disponível";
    const STATUS_RESERVADO = "reservado";
    const STATUS_VENDIDO = "vendido";

    private $nome;
    private $status;

    public function __construct($nome, $status) {
        $this->nome = $nome;
        $this->status = $status;
    }

    public function exibir() {
        echo $this->nome;
        echo " - Status: " . $this->status;
        echo "\n";
    }
}

?>