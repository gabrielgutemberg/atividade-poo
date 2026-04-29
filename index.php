<h1>ATIVIDADE - POO CAIXA ELETRÔNICO</h1>

<?php

class Conta {
    public $nome;
    public $saldo;

    public function __construct($nome, $saldo){
        $this->nome = $nome;
        $this->saldo = $saldo;
    }

    public function depositar($valor){
        if($valor > 0){
            $this->saldo += $valor;
            echo "foi realizado um depósito de $valor reais!<br>";
        } else {
            echo "valor inválido <br>";
        }
    }

    public function sacar($valor){
        if($valor <= 0){
            echo "valor inválido.<br>";
        } 
        elseif($valor > $this->saldo){
            echo "Você nao tem saldo o suficiente!<br>";
        } 
        else {
            $this->saldo -= $valor;
            echo "foi realizado um saque de $valor reais <br>";
        }
    }

    public function extrato(){
        echo "<h2>Extrato da conta</h2>";
        echo "Nome: " . $this->nome . "<br>";
        echo "Saldo atual: R$ " . $this->saldo . "<br>";
    }
}


$conta = new Conta("Midas", 1000);

$conta->depositar(500);
$conta->sacar(200);
$conta->extrato();
$conta->sacar(2000); 
$conta->sacar(250);
$conta->extrato();

?>