<?php
class Produto {

    private static $todos = [];

    private $nome;
    private $preco;

    public function __construct($nome, $preco) {

        $this->nome = $nome;
        $this->preco = $preco;

        self::$todos[] = $this;
    }

    public function exibir() {

        echo "Produto: " . $this->nome;

        echo " - Preço: R$ ";

        echo number_format(
            $this->preco,
            2,
            ",",
            "."
        );

        echo "\n";
    }

    public static function listarTodos() {

        foreach (self::$todos as $objeto) {

            $objeto->exibir();

        }
    }
}