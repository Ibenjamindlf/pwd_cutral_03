<?php 

include_once '../../utils/funciones.php';
include_once '../../controller/ejercicio3.php';

$datos = data_submitted();

// verEstructura($datos);

$objValidadorPersonaje = new ValidadorPersonaje();


if ($objValidadorPersonaje->validarFormulario($datos)){
    // Todo ok
    // Capturamos y codificamos los datos para que viajen seguros por la URL
    $nombre = urlencode($datos['nombre']);
    $categoria = urlencode($datos['categoria']);
    $arma = urlencode($datos['arma']);
    $nombreArchivo = urlencode($datos['archivo']['name']);
    header("Location: ../pages/destinoEjercicio3.php?nombre=$nombre&categoria=$categoria&arma=$arma&imagen=$nombreArchivo");
    exit;
} else {
    // Hay errores
    $message = $objValidadorPersonaje->getErrores();
    header("Location: ../pages/ejercicio3.php?Message=0" . urlencode($message[0]));
    exit;
}

?>