
<?php
//6


class Pessoa {
    public $nome;
    public $email;

    public function apresentar() {
        echo "Nome: " . $this->nome . "\n";
        echo "Email: " . $this->email . "\n";
    }
}


class Funcionario extends Pessoa {
    public $salario;
    public $matricula;

    public function trabalhar() {
        echo $this->nome . " está trabalhando. \n";
    }
}


class Programador extends Funcionario {
    public $linguagemPrincipal;

    public function programar() {
        echo $this->nome . " está programando em " .
            $this->linguagemPrincipal . ".\n";
    }
}

class Designer extends Funcionario {
    public $ferramentaPrincipal;

    public function criarLayout() {
        echo $this->nome . " está criando um layout utilizando " .
            $this->ferramentaPrincipal . ". \n";
    }
}

$programador = new Programador();

$programador->nome = "Arthur";
$programador->email = "arthur@gmail.com";
$programador->salario = 5000;
$programador->matricula = "F100";
$programador->linguagemPrincipal = "PHP";


echo " ---Dados do Programador--- \n";

$programador->apresentar();
$programador->trabalhar();
$programador->programar();


?>

