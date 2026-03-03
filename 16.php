<?php
$km = readline("Distância percorrida (km): ");
$litros = readline("Combustível gasto (litros): ");
echo "Consumo médio: " . ($km / $litros) . " km/l" . PHP_EOL;
?>