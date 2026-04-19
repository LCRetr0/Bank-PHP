<?php
$valor= 1000;
$deposito;


echo "***********************\n";
echo "Bem-vindo ao seu Banco\n";
echo "***********************\n";
while($banco != "4"){
echo "Digite a operação que deseja realizar: \n";
echo "1 - Sacar\n";
echo "2 - Depositar\n";
echo "3 - Consultar saldo\n";
echo "4 - Sair\n";
$banco = (int)fgets(STDIN);


    switch($banco){
    case "1":
        echo "Digite o valor que deseja sacar: \n";
        $saque = (float)fgets(STDIN);
        if($saque > $valor) {
            echo "Valor excede o limite de saque.\n";
        } else {
        echo "Você sacou R$ $saque\n";
        $valor -= $saque;
        break;}

    case "2":
        echo "Digite o valor que deseja depositar: \n";
        $deposito = (float)fgets(STDIN);
        $valor += $deposito;
        echo "Você depositou R$ $deposito\n";
        echo "Seu saldo é de R$ $valor\n";
        break;

    case "3":
        echo "Seu saldo é de R$ $valor\n";
        break;

    default:
        echo "Saindo...";
        break;
    
}
}



?>
