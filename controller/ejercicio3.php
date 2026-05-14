<?php
class ValidadorPersonaje {
    // Atributos para las validaciones con Regex de los inputs de texto
    private $regexNombre;
    private $regexCategoria;
    private $regexArma;
    
    // Atributos para la validación del archivo
    private $maxSize; 
    private $allowedExtensions; 
    
    // Atributo para los errores
    private $errores;

    public function __construct() {
        // Armamos el Regex: solo permite letras mayúsculas, minúsculas, espacios, y le sumé acentos y la 'ñ'.Nada de números ni símbolos.
        $patronLetras = '/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/';
        
        // Inicializamos los 3 atributos con el mismo Regex
        $this->regexNombre = $patronLetras;
        $this->regexCategoria = $patronLetras;
        $this->regexArma = $patronLetras;

        // 2MB convertidos a bytes (2 * 1024 * 1024)
        $this->maxSize = 2097152; 
        
        // Arreglo con los formatos de imagen permitidos
        $this->allowedExtensions = ['png', 'jpg', 'jpeg'];
        
        // Inicializamos los errores como un arreglo vacío
        $this->errores = [];
    }

    // ==========================================
    // MÉTODOS GET (Getters)
    // ==========================================

    public function getRegexNombre() {
        return $this->regexNombre;
    }

    public function getRegexCategoria() {
        return $this->regexCategoria;
    }

    public function getRegexArma() {
        return $this->regexArma;
    }

    public function getMaxSize() {
        return $this->maxSize;
    }

    public function getAllowedExtensions() {
        return $this->allowedExtensions;
    }

    public function getErrores() {
        return $this->errores;
    }

    // ==========================================
    // MÉTODOS SET (Setters)
    // ==========================================

    public function setRegexNombre($regexNombre) {
        $this->regexNombre = $regexNombre;
    }

    public function setRegexCategoria($regexCategoria) {
        $this->regexCategoria = $regexCategoria;
    }

    public function setRegexArma($regexArma) {
        $this->regexArma = $regexArma;
    }

    public function setMaxSize($maxSize) {
        $this->maxSize = $maxSize;
    }

    public function setAllowedExtensions($allowedExtensions) {
        $this->allowedExtensions = $allowedExtensions;
    }

    public function setErrores($errores) {
        $this->errores = $errores;
    }

    /**
     * Módulo principal para ejecutar la validación completa del personaje y guardar la imagen
     * @param array $datos (Arreglo que contiene los textos y el sub-arreglo del archivo)
     * @return bool
     */
    public function validarFormulario($datos) {
        // Inicializamos la bandera en true.
        $esValido = true;

        // 1. Validamos los campos de texto
        if (!$this->validarNombre($datos['nombre'])) {
            $esValido = false;
        }

        if (!$this->validarCategoria($datos['categoria'])) {
            $esValido = false;
        }

        if (!$this->validarArma($datos['arma'])) {
            $esValido = false;
        }

        // 2. Validamos la imagen (tamaño y extensión)
        if (isset($datos['archivo']) && !empty($datos['archivo']['name'])) {
            
            $archivo = $datos['archivo']; 
            
            if (!$this->verificacionTamanio($archivo)) {
                $esValido = false;
            }
            
            if (!$this->verificacionExtension($archivo)) {
                $esValido = false;
            }
            
        } else {
            $erroresActuales = $this->getErrores();
            $erroresActuales[] = "Es obligatorio subir una imagen del personaje.";
            $this->setErrores($erroresActuales);
            
            $esValido = false;
        }

        // 3. Si TODO es válido hasta este punto, recién ahí guardamos el archivo
        if ($esValido) {
            if (!$this->guardarArchivo($datos['archivo'])) {
                // Si falla el guardado por un tema de permisos o carpetas, invalidamos el formulario
                $esValido = false;
            }
        }

        // Retornamos si todo el proceso (incluido el guardado) fue exitoso
        return $esValido;
    }

    /**
     * Módulo correspondiente a validar el nombre del personaje
     * @param string $nombre
     * @return bool
     */
    private function validarNombre($nombre) {
        $esValido = true;
        
        // 1. Verificamos que no venga vacío
        if (empty(trim($nombre))) {
            $erroresActuales = $this->getErrores();
            $erroresActuales[] = "El campo 'Nombre' no puede estar vacío.";
            $this->setErrores($erroresActuales);
            $esValido = false;
        } 
        // 2. Verificamos que cumpla con el Regex
        elseif (!preg_match($this->getRegexNombre(), $nombre)) {
            $erroresActuales = $this->getErrores();
            $erroresActuales[] = "El campo 'Nombre' solo permite letras y espacios.";
            $this->setErrores($erroresActuales);
            $esValido = false;
        }

        return $esValido;
    }

    /**
     * Módulo correspondiente a validar la categoría del personaje
     * @param string $categoria
     * @return bool
     */
    private function validarCategoria($categoria) {
        $esValido = true;

        // 1. Verificamos que no venga vacío
        if (empty(trim($categoria))) {
            $erroresActuales = $this->getErrores();
            $erroresActuales[] = "El campo 'Categoría' no puede estar vacío.";
            $this->setErrores($erroresActuales);
            $esValido = false;
        } 
        // 2. Verificamos que cumpla con el Regex
        elseif (!preg_match($this->getRegexCategoria(), $categoria)) {
            $erroresActuales = $this->getErrores();
            $erroresActuales[] = "El campo 'Categoría' solo permite letras y espacios.";
            $this->setErrores($erroresActuales);
            $esValido = false;
        }

        return $esValido;
    }

    /**
     * Módulo correspondiente a validar el arma del personaje
     * @param string $arma
     * @return bool
     */
    private function validarArma($arma) {
        $esValido = true;

        // 1. Verificamos que no venga vacío
        if (empty(trim($arma))) {
            $erroresActuales = $this->getErrores();
            $erroresActuales[] = "El campo 'Arma principal' no puede estar vacío.";
            $this->setErrores($erroresActuales);
            $esValido = false;
        } 
        // 2. Verificamos que cumpla con el Regex
        elseif (!preg_match($this->getRegexArma(), $arma)) {
            $erroresActuales = $this->getErrores();
            $erroresActuales[] = "El campo 'Arma principal' solo permite letras y espacios.";
            $this->setErrores($erroresActuales);
            $esValido = false;
        }

        return $esValido;
    }

    /**
     * Verifica si el tamaño es admitido (el tamaño maximo esta pre-definido en el atributo $maxSize)
     * @param array $file
     * @return bool
     */
    private function verificacionTamanio($file) {
        $verifTamanio = true;
        
        // === Validación de tamaño ===
        // $file['size'] trae el tamaño en bytes. Comparo contra el máximo permitido.
        if ($file['size'] > $this->getMaxSize()) {
            $erroresActuales = $this->getErrores();
            $erroresActuales[] = "El archivo excede el tamaño máximo permitido (2MB).";
            $this->setErrores($erroresActuales);
            
            $verifTamanio = false;
        }
        
        return $verifTamanio;
    }

    /**
     * Verifica si la extension es admitida (las extensiones admitidas estan en el atributo $allowedExtensions)
     * @param array $file
     * @return bool
     */
    private function verificacionExtension($file) {
        $verifExtension = true;
        
        // === Validación de extensión ===
        // pathinfo obtiene partes de la ruta/nombre. Con PATHINFO_EXTENSION pido solo la extensión.
        // strtolower pone la extensión en minúsculas para comparar sin problemas de mayúsculas.
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        // in_array verifica si $extension está dentro del arreglo de extensiones permitidas.
        if (!in_array($extension, $this->getAllowedExtensions())) {
            $erroresActuales = $this->getErrores();
            
            $erroresActuales[] = "Tipo de archivo no permitido";
            
            $this->setErrores($erroresActuales);
            $verifExtension = false;
        }
        
        return $verifExtension;
    }

    /**
     * Módulo correspondiente a guardar el archivo en el directorio destino
     * @param array $file
     * @return bool
     */
    private function guardarArchivo($file) {
        $guardado = false;
        
        // Definimos el directorio de destino.
        $dir = '../assets/files/';

        // Buena práctica: verificamos si la carpeta no existe, la creamos
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }

        // Armamos la ruta completa final
        $rutaDestino = $dir . $file['name'];

        // Intentamos copiar el archivo al servidor
        if (copy($file['tmp_name'], $rutaDestino)) {
            $guardado = true;
        } else {
            // Guardamos el error respetando el encapsulamiento
            $erroresActuales = $this->getErrores();
            $erroresActuales[] = "ERROR: no se pudo copiar el archivo al directorio final.";
            $this->setErrores($erroresActuales);
        }

        return $guardado;
    }
}