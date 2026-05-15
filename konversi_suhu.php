<?php
$celcius = readline("Masukkan suhu dalam Celcius: ");
$fahrenheit = ($celcius * 9/5) + 32;
$kelvin = $celcius + 273.15;
echo "Suhu dalam Fahrenheit: " . $fahrenheit . "°F\n";
echo "Suhu dalam Kelvin: " . $kelvin . "K\n";
?>