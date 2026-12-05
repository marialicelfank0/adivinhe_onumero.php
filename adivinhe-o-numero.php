<?php
$num_tentativas = 0;
$numAleatorio = mt_rand($min, $max);
$min = (int) readline("informe o valor minimo do intervalo: ");
$max = (int) readline("informe o valor maximo do intervalo: ");


do {


$chute = (int) readline("\ndigite um número: \n");
$num_tentativas++;



if($chute === $numAleatorio );
{
 print("você venceu!"); 
} else {
 print("você perdeu!");
 
 if($chute >= $numAleatorio){
 print("\nvocê chutou um número alto.");
} else {
 print("\nvocê chutou um número baixo.");
 }
 }
}while($chute != $numAleatorio);


print("você tentou $num_tentativa vezes.");

// professor, se o código estiver dando erro, é porque não deu pra testar ele em casa, tava dando algum erro na escola, mas eu copiei e colei e não sei onde que o erro está
// tá pedindo pra baixar o php pro código conseguir rodar e ainda não tive tempo, só baixei o vscode e as extensões.
