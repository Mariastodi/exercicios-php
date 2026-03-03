<?php

$peso = readline("Seu peso (kg): ");
$altura = readline("Sua altura (ex: 1.75): ");
echo "Seu IMC é: " . ($peso / ($altura * $altura)) . PHP_EOL;
?>