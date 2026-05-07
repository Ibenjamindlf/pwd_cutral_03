// Esperamos a que todo el HTML esté cargado antes de ejecutar nada
document.addEventListener("DOMContentLoaded", function () {
    
    // Capturamos los elementos del DOM
    const form = document.getElementById("formSubida");
    const inputFile = document.getElementById("archivo");

    form.addEventListener("submit", function (evento) {
        // 1. Limpiamos cualquier error previo (sacamos el borde rojo)
        inputFile.classList.remove("is-invalid");

        // 2. Verificamos si la persona seleccionó un archivo
        if (inputFile.files.length === 0) {
            mostrarError("Por favor, seleccioná un archivo antes de enviar.");
            evento.preventDefault(); // Detenemos el envío al Action
            return;
        }

        const archivo = inputFile.files[0];
        const maxMB = 2;
        const maxSize = maxMB * 1024 * 1024; // Convertimos 2MB a bytes
        
        // 3. Validamos la extensión del archivo
        const nombreArchivo = archivo.name.toLowerCase();
        const esValido = nombreArchivo.endsWith(".pdf") || nombreArchivo.endsWith(".doc");

        if (!esValido) {
            mostrarError("Formato incorrecto. Solo se permiten archivos .doc o .pdf.");
            evento.preventDefault();
            return;
        }

        // 4. Validamos el tamaño del archivo
        if (archivo.size > maxSize) {
            mostrarError("El archivo es demasiado pesado. El límite máximo es de 2MB.");
            evento.preventDefault();
            return;
        }

        // 5. Si llega a este punto, todo está perfecto.
        // No hacemos evento.preventDefault(), por lo que el formulario 
        // viajará normalmente hacia accion/ejercicio1.php
    });

    /**
     * Función de apoyo para mostrar el mensaje de error y pintar el input de rojo.
     * Utiliza las clases nativas de Bootstrap 5.
     */
    function mostrarError(mensaje) {
        // Le agregamos la clase de Bootstrap que pone el borde rojo y el ícono de alerta
        inputFile.classList.add("is-invalid"); 
        
        // Buscamos si ya existe el mensajito de error abajo del input
        let divError = document.getElementById("error-archivo");
        
        // Si no existe, lo creamos dinámicamente
        if (!divError) {
            divError = document.createElement("div");
            divError.id = "error-archivo";
            divError.classList.add("invalid-feedback"); // Clase de Bootstrap para el texto rojo
            
            // Lo insertamos en el HTML justo después del input
            inputFile.parentNode.insertBefore(divError, inputFile.nextSibling);
        }
        
        // Le asignamos el texto del error que pasamos por parámetro
        divError.textContent = mensaje;
    }
});