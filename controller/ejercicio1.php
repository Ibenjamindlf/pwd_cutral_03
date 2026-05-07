<?php
class ValidadorArchivos {
    private $maxSize; 
    private $allowedExtensions; 
    private $errores;

    public function __construct() {
        $this->maxSize = 2097152;
        // $this->maxSize = 2097152; // 2 MB en bytes
        $this->allowedExtensions = ["pdf", "doc"]; // Extensiones permitidas
        $this->errores = []; // Array para almacenar errores
    }

    // Métodos GET
    public function getMaxSize() {
        return $this->maxSize;
    }

    public function getAllowedExtensions() {
        return $this->allowedExtensions;
    }

    public function getErrores() {
        return $this->errores;
    }

    // Métodos SET
    public function setMaxSize($maxSize) {
        $this->maxSize = $maxSize;
    }

    public function setAllowedExtensions($allowedExtensions) {
        $this->allowedExtensions = $allowedExtensions;
    }

    public function setErrores($errores) {
        $this->errores = $errores;
    }

    // Método para agregar errores
    public function agregarError($error) {
        $this->errores[] = $error;
    }

    // Saber si hay errores
    public function hayErrores() {
        return !empty($this->errores);
    }

/**
 * Modulo principal para ejecutar la validacion del archivo segun logica del enunciado (tamaño y extension)
 * @param array $file
 * @return bool
 */
public function validarArchivo($file){
    $file = $file['archivo'];
    $archivoValido = false;
    if ($this->existeArchivo($file)){
        // paso la primera
        if ($this->archivoSinErrores($file)){
            // paso la segunda
            if ($this->verificacionTamanio($file)){
                // paso la tercera
                if ($this->verificacionExtension($file)){
                    // paso la cuarta
                    if ($this->guardarArchivo($file)){
                        // paso la quinta
                        $archivoValido = true;
                    }
                }
            }
        }
    }
    return $archivoValido;
}

/**
 * Modulo correspondiente a validar la existencia del archivo
 * @param array $file
 * @return bool
 */
private function existeArchivo($file){
    $existe = true;
    // Si $file['archivo'] NO existe (no está seteado) O el nombre del archivo está vacío:
    if (!isset($file) || empty($file['name'])) {
        // Agrego un error indicando que no se eligió archivo
        $this->agregarError("No se seleccionó ningún archivo.");
        $existe = false;
    }
    return $existe;
}

/**
 * Verifica si el archivo($_FILES) viene sin errores
 * @param array $file
 * @return bool
 */
private function archivoSinErrores($file){
    $sinErrores = true;
    // UPLOAD_ERR_OK (valor 0) significa que PHP no detectó errores al recibirlo.
    // UPLOAD_ERR_OK es una constante predefinida en PHP que vale 0.
    if ($file['error'] !== UPLOAD_ERR_OK) {
        // Si el código NO es OK, registro un error
        $this->agregarError("Error en la carga del archivo.");
        $sinErrores = false;
    }
    return $sinErrores;
}

/**
 * Verifica si el tamaño es admitido (el tamaño maximo esta pre-definido en el atributo $maxSize)
 * @param array $file
 * @return bool
 */
private function verificacionTamanio($file){
    $verifTamaño = true;
    // === Validación de tamaño ===
    // $file['archivo']['size'] trae el tamaño en bytes. Comparo contra el máximo permitido.
    if ($file['size'] > $this->getMaxSize()) {
        $this->agregarError("El archivo excede el tamaño máximo permitido (2MB).");
        $verifTamaño = false;
        }
    return $verifTamaño;
}

/**
 * Verifica si la extension es admitida (las extensiones admitidas estan en el atributo $allowedExtensions)
 * @param array $file
 * @return bool
 */
private function verificacionExtension($file){
    $verifExtension = true;
    // === Validación de extensión ===
    // pathinfo obtiene partes de la ruta/nombre. Con PATHINFO_EXTENSION pido solo la extensión. (Ej: "documento.pdf" devuelve "pdf")
    // strtolower pone la extensión en minúsculas para comparar sin problemas de mayúsculas.
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    // in_array verifica si $extension está dentro del arreglo de extensiones permitidas.
    if (!in_array($extension, $this->getAllowedExtensions())) {
        $this->agregarError("Tipo de archivo no permitido. Solo se aceptan .doc y .pdf.");
        $verifExtension = false;
    }
    return $verifExtension;
}

/**
 * Modulo correspondiente a guardar el archivo en el directorio destino
 * @param array $file
 * @return bool
 */
private function guardarArchivo($file) {
    $guardado = false;
    
    // Definimos el directorio de destino.
    // La ruta arranca desde view/action/ejercicio1.php
    $dir = '../assets/files/';

    // Buena práctica: verificamos si la carpeta no existe, la creamos
    // if (!file_exists($dir)) {
    //     mkdir($dir, 0777, true);
    // }

    // Armamos la ruta completa final
    $rutaDestino = $dir . $file['name'];

    // Intentamos copiar el archivo al servidor usando la lógica de la filmina
    if (copy($file['tmp_name'], $rutaDestino)) {
        $guardado = true;
    } else {
        $this->agregarError("ERROR: no se pudo copiar el archivo al directorio final.");
    }

    return $guardado;
}
}