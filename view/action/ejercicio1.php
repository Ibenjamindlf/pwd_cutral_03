<?php 

include_once '../../utils/funciones.php';
include_once '../../controller/ejercicio1.php';

$datos = data_submitted();
// verEstructura($datos);
$objValidadorArchivo = new ValidadorArchivos();
// $objValidadorArchivo->validarArchivo($datos);

if ($objValidadorArchivo->validarArchivo($datos)){
    // Todo ok
    $nombreArchivo = $datos['archivo']['name'];
    header("Location: ../pages/ejercicio1.php?Message=1&archivo=" . urlencode($nombreArchivo));
    exit;
} else {
    // Hay errores
    $message = $objValidadorArchivo->getErrores();
    header("Location: ../pages/ejercicio1.php?Message=0" . urlencode($message[0]));
    exit;
}

?>
