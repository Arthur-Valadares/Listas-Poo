
<?php

class Veiculo {
    public $marca;
    public $modelo;
    public $ano;

    public function exibirDados() {
        echo "Marca: " . $this->marca . "\n";
        echo "Modelo: " . $this->modelo . "\n";
        echo "Ano: " . $this->ano . "\n";
    }
}

class Carro extends Veiculo {
    public $quantidadePortas;
}

class Moto extends Veiculo {
    public $cilindradas;
}


$carro = new Carro();
$carro->marca = "Totoya";
$carro->modelo = "Corolla";
$carro->ano = 2024;
$carro->quantidadePortas = 4;


$moto = new Moto();
$moto->marca = "Honda";
$moto->modelo = "CG 160";
$moto->ano = 2025;
$moto->cilindradas = 160;


echo "---Dados do Carro--- \n";
$carro->exibirDados();
echo "Quantidade de portas: " . $carro->quantidadePortas;

echo "\n ---Dados da Moto--- \n";
$moto->exibirDados();
echo "Cilindradas: " . $moto->cilindradas . " cc";


?>