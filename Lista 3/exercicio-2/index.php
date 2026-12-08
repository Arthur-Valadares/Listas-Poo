
<?php

class Funcionario {
    public $nome;
    public $cpf;
    public $salario;

    public function exibirFuncionario() {
        echo "Nome: " . $this->nome . "\n";
        echo "CPF: " . $this->cpf . "\n";
        echo "Salário: R$ " . number_format($this->salario, 2, ',', '.') . "\n";
    }
}

class Gerente extends Funcionario {
    public $setor;

    public function realizarReuniao() {
        echo $this->nome . " está realizando uma reunião no setor " . $this->setor . ".\n";
    }
}

class Desenvolvedor extends Funcionario {
    public $linguagem;

    public function programar() {
        echo $this->nome . " está programando em " . $this->linguagem . ".\n";
    }
}

$gerente = new Gerente();
$gerente->nome = "Ana";
$gerente->cpf = "111.222.333-44";
$gerente->salario = 6500;
$gerente->setor = "Financeiro";


$desenvolvedor = new Desenvolvedor();
$desenvolvedor->nome = "Carlos";
$desenvolvedor->cpf = "555.666.777-88";
$desenvolvedor->salario = 4800;
$desenvolvedor->linguagem = "PHP";


echo "---Gerente--- \n";
$gerente->exibirFuncionario();
$gerente->realizarReuniao();

echo "---Desenvolvedor--- \n";
$desenvolvedor->exibirFuncionario();
$desenvolvedor->programar();


echo "---Teste de programar() no Gerente--- \n";

if (method_exists($gerente, "programar")) {
    $gerente->programar();
} else {
    echo "O método programar() não existe na classe Gerente.";
}


?>

