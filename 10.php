<?php
$valor = readline("Valor do produto: ");
$desc = $valor * 0.07;
echo "Original: $valor | Desconto: $desc | Total: " . ($valor - $desc) . PHP_EOL;
?>