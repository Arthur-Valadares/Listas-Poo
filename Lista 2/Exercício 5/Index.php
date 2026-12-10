<?php
class Teste {

    private $mensagem = "Olá!";

    public static function metodoCorrigido() {
        return 'Método estático corrigido: não utiliza $this.' . "\n";
    }

    public function exibirMensagem() {
        return $this->mensagem;
    }
}

echo " ---Exercício 5--- \n \n";

echo Teste::metodoCorrigido();

echo "\n";

$objeto = new Teste();

echo $objeto->exibirMensagem();

?>