
<?php


class Produto {
    public $nome;
    public $preco;
    public $codigo;

    public function exibirProduto() {
        echo "Nome: " . $this->nome . "\n";
        echo "Código: " . $this->codigo . "\n";
        echo "Preço: R$ " . number_format($this->preco, 2, ',', '.') . "\n";
    }

    public function aplicarDesconto($percentual) {

        // Verificando se o desconto é válido
        if ($percentual < 0 || $percentual > 100) {
            echo "Desconto inválido! \n";
            return;
        }

        $desconto = $this->preco * ($percentual / 100);
        $this->preco = $this->preco - $desconto;

        echo "Desconto de " . $percentual . "% aplicado!\n";
    }
}

class Livro extends Produto {
    public $autor;
    public $isbn;
}

class Eletronico extends Produto {
    public $marca;
    public $garantiaMeses;
}


$livro = new Livro();
$livro->nome = "Livro1";
$livro->preco = 100;
$livro->codigo = "L001";
$livro->autor = "Fulano de tal";
$livro->isbn = "123456789";


$eletronico = new Eletronico();
$eletronico->nome = "Notebook";
$eletronico->preco = 2000;
$eletronico->codigo = "E001";
$eletronico->marca = "Dell";
$eletronico->garantiaMeses = 12;


echo " ---Livro--- \n";
echo "Antes do desconto: \n";
$livro->exibirProduto();

$livro->aplicarDesconto(10);

echo "Depois do desconto:\n";
$livro->exibirProduto();


echo "\n ---Eletrônico--- \n";
echo "Antes do desconto:\n";
$eletronico->exibirProduto();

$eletronico->aplicarDesconto(15);

echo "Depois do desconto:\n";
$eletronico->exibirProduto();


echo "\n ---Teste de desconto inválido!--- \n";

$livro->aplicarDesconto(-5);

echo "Preço atual: R$ " . number_format($livro->preco, 2, ',', '.');
?>
