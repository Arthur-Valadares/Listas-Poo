<?php
class Produto {

    const TAXA_DESCONTO = 0.10;

    public static $contador = 0;

    private $nome;
    private $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;

        self::$contador++;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function setPreco($preco) {
        if ($preco >= 0) {
            $this->preco = $preco;
        }
    }

    public function Desconto() {
        return $this->preco * (1 - self::TAXA_DESCONTO);
    }

    public function exibir() {
        echo "Produto: " . $this->nome;

        echo " - Preço com desconto: R$ ";

        echo number_format(
            $this->Desconto(),
            2,
            ",",
            "."
        );

        echo "\n";
    }
}

?>