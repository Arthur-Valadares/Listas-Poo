<?php
class Produto {
    public static $contador = 0;

    private $nome;
    private $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;

        self::$contador++;
    }
}

?>