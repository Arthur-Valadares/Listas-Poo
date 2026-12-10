<?php
require_once "Conversor.php";

$temperatura = 25;

$resultado = Conversor::celsiusParaFahrenheit($temperatura);

echo $temperatura . " graus Celsius equivalem a \n";
echo $resultado . " graus Fahrenheit.";