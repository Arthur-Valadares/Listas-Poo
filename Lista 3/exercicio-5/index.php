
<?php

class ContaBancaria {
    public $titular;
    public $saldo;

    public function depositar($valor) {
        if ($valor <= 0) {
            echo "Valor de depósito inválido!\n";
            return;
        }

        $this->saldo += $valor;
        echo "Depósito de R$ " . number_format($valor, 2, ',', '.') . " realizado. \n";
    }

    public function sacar($valor) {
        if ($valor <= 0) {
            echo "Valor de saque inválido! \n";
            return;
        }

        if ($valor > $this->saldo) {
            echo "Saque recusado! Saldo insuficiente.\n ";
            return;
        }

        $this->saldo -= $valor;
        echo "Saque de R$ " . number_format($valor, 2, ',', '.') . " realizado. \n";
    }

    public function consultarSaldo() {
        echo "Titular: " . $this->titular . "\n";
        echo "Saldo: R$ " . number_format($this->saldo, 2, ',', '.') . "\n";
    }
}

class ContaCorrente extends ContaBancaria {
    public $limite;

    public function usarLimite($valor) {
        if ($valor <= 0 || $valor > $this->limite) {
            echo "Não foi possível utilizar o limite. \n";
            return;
        }

        $this->limite -= $valor;

        echo "Limite utilizado: R$ " .
            number_format($valor, 2, ',', '.') . "\n ";
    }
}

class ContaPoupanca extends ContaBancaria {
    public $taxaRendimento;

    public function aplicarRendimento() {
        $rendimento = $this->saldo * ($this->taxaRendimento / 100);

        $this->saldo += $rendimento;

        echo "Rendimento aplicado: R$ " .
            number_format($rendimento, 2, ',', '.') . "\n ";
    }
}


$conta = new ContaBancaria();

$conta->titular = "Fulana";
$conta->saldo = 1000;


echo "\n ---Saldo inicial--- \n";
$conta->consultarSaldo();


echo "\n ---Depósito--- \n";
$conta->depositar(500);
$conta->consultarSaldo();


echo "\n ---Saque--- \n";
$conta->sacar(200);
$conta->consultarSaldo();

echo "\n ---Tentativa de saque inválida--- \n";
$conta->sacar(2000);


echo "\n ---Saldo final--- \n";
$conta->consultarSaldo();
?>
