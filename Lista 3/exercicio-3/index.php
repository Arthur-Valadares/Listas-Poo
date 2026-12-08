
<?php

class Pessoa {
    public $nome;
    public $idade;
    public $email;

    public function apresentar() {
        echo "Nome: " . $this->nome . "\n";
        echo "Idade: " . $this->idade . "\n";
        echo "Email: " . $this->email . "\n";
    }
}

class Aluno extends Pessoa {
    public $matricula;
    public $curso;

    public function estudar() {
        echo $this->nome . " está estudando " . $this->curso . ".\n";
    }
}

class Professor extends Pessoa {
    public $especialidade;
    public $salario;

    public function ministrarAula() {
        echo $this->nome . " está ministrando uma aula de " . $this->especialidade . ".\n";
    }
}


$aluno1 = new Aluno();
$aluno1->nome = "Mariana";
$aluno1->idade = 18;
$aluno1->email = "mariana@email.com";
$aluno1->matricula = "A001";
$aluno1->curso = "Informática";


$aluno2 = new Aluno();
$aluno2->nome = "Pedro";
$aluno2->idade = 20;
$aluno2->email = "pedro@email.com";
$aluno2->matricula = "A002";
$aluno2->curso = "Sistemas de Informação";


$professor = new Professor();
$professor->nome = "Roberto";
$professor->idade = 40;
$professor->email = "roberto@email.com";
$professor->especialidade = "Programação PHP";
$professor->salario = 5500;


echo "---Aluno 1--- \n";
$aluno1->apresentar();
$aluno1->estudar();

echo "\n ---Aluno 2--- \n";
$aluno2->apresentar();
$aluno2->estudar();

echo "\n ---Professor--- \n";
$professor->apresentar();
$professor->ministrarAula();


?>
