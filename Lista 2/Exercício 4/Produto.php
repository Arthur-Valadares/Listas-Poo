<?php
class Produto {

    private $nome;
    private $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }

    public static function criarPadrao() {
        return new self("Produto sem nome", 0.00);
    }

    public function exibir() {
        echo "Produto: " . $this->nome;
        echo " | Preço: R$ " . $this->preco;
    }
}

?>