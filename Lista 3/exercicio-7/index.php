
<?php

class Entrega {
    public $codigo;
    public $destino;
    public $distancia;

    public function exibirDados() {
        echo "Código: " . $this->codigo . "\n";
        echo "Destino: " . $this->destino . "\n";
        echo "Distância: " . $this->distancia . " km \n";
    }
}

class EntregaMoto extends Entrega {
    public $nomeEntregador;
    public $placa;

    public function realizarEntrega() {
        echo "Entrega realizada de moto! \n";
        echo "Entregador: " . $this->nomeEntregador . "\n";
        echo "Placa: " . $this->placa . "\n";
    }
}

class EntregaDrone extends Entrega {
    public $modeloDrone;
    public $autonomiaKm;

    public function realizarEntrega() {

        if ($this->distancia > 20) {
            echo "Entrega não autorizada! \n";
            echo "O drone não pode realizar entregas acima de 20 km.\n";

            return;
        }

        echo "Entrega realizada pelo drone!\n";
        echo "Modelo: " . $this->modeloDrone . "\n";
    }
}

$moto = new EntregaMoto();

$moto->codigo = "M001";
$moto->destino = "Centro";
$moto->distancia = 8;
$moto->nomeEntregador = "Ciclano";
$moto->placa = "ABC1D23";


$drone1 = new EntregaDrone();

$drone1->codigo = "D001";
$drone1->destino = "Bairro A";
$drone1->distancia = 8;
$drone1->modeloDrone = "Drone X";
$drone1->autonomiaKm = 20;


$drone2 = new EntregaDrone();

$drone2->codigo = "D002";
$drone2->destino = "Bairro b";
$drone2->distancia = 25;
$drone2->modeloDrone = "Drone Y";
$drone2->autonomiaKm = 30;

echo " ---Entrega por Moto--- \n";
$moto->exibirDados();
$moto->realizarEntrega();


echo "\n ---Teste de Drone - 8 km--- \n";
$drone1->exibirDados();
$drone1->realizarEntrega();


echo "\n ---Teste de Drone - 25 km--- \n";
$drone2->exibirDados();
$drone2->realizarEntrega();

?>
