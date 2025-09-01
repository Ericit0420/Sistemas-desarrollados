<?php
require 'vendor/autoload.php'; // Asegúrate de incluir el archivo de autoloader generado por Composer

use Picqer\Barcode\BarcodeGeneratorHTML;

// Tu ID autonumérica
$idAutonumerica = 123;

// Instancia del generador de códigos de barras
$generator = new BarcodeGeneratorHTML();

// Genera el código de barras utilizando la ID autonumérica
$codigoBarrasHTML = $generator->getBarcode($idAutonumerica, $generator::TYPE_CODE_128);

// Muestra el código de barras
echo $codigoBarrasHTML;
?>