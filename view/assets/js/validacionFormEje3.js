document.addEventListener("DOMContentLoaded", function() {
    // Capturamos el formulario
    const form = document.getElementById('formSubida');

    form.addEventListener('submit', function(evento) {
        // Bandera principal: asumimos que todo está bien hasta que se demuestre lo contrario
        let formularioValido = true;

        // Expresión regular: solo letras y espacios (coincide con validador de PHP)
        const regexLetras = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;

        // Referencias a los inputs
        const inputNombre = document.getElementById('nombre');
        const inputCategoria = document.getElementById('categoria');
        const inputArma = document.getElementById('arma');
        const inputArchivo = document.getElementById('archivo');

        // ==========================================
        // Función auxiliar para pintar los inputs
        // ==========================================
        function validarCampo(input, esValido, mensajeError = '') {
            // Buscamos si ya existe el div para mostrar el error dentro del div padre
            let feedback = input.parentElement.querySelector('.invalid-feedback');
            
            // Si no existe, lo creamos dinámicamente
            if (!feedback) {
                feedback = document.createElement('div');
                feedback.classList.add('invalid-feedback');
                // Lo insertamos justo debajo del input
                input.insertAdjacentElement('afterend', feedback);
            }

            if (esValido) {
                // Si es válido, pintamos de verde agregando 'is-valid' y sacando 'is-invalid'
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            } else {
                // Si es inválido, pintamos de rojo, mostramos el texto y cambiamos la bandera
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
                feedback.textContent = mensajeError;
                formularioValido = false;
            }
        }

        // ==========================================
        // 1. Validar Nombre
        // ==========================================
        if (inputNombre.value.trim() === '') {
            validarCampo(inputNombre, false, 'El nombre no puede estar vacío.');
        } else if (!regexLetras.test(inputNombre.value.trim())) {
            validarCampo(inputNombre, false, 'El nombre solo permite letras y espacios.');
        } else {
            validarCampo(inputNombre, true);
        }

        // ==========================================
        // 2. Validar Categoría
        // ==========================================
        if (inputCategoria.value.trim() === '') {
            validarCampo(inputCategoria, false, 'Debes seleccionar una categoría.');
        } else if (!regexLetras.test(inputCategoria.value.trim())) {
            validarCampo(inputCategoria, false, 'Categoría inválida.');
        } else {
            validarCampo(inputCategoria, true);
        }

        // ==========================================
        // 3. Validar Arma
        // ==========================================
        if (inputArma.value.trim() === '') {
            validarCampo(inputArma, false, 'El arma no puede estar vacía.');
        } else if (!regexLetras.test(inputArma.value.trim())) {
            validarCampo(inputArma, false, 'El arma solo permite letras y espacios.');
        } else {
            validarCampo(inputArma, true);
        }

        // ==========================================
        // 4. Validar Archivo (Imagen)
        // ==========================================
        if (inputArchivo.files.length === 0) {
            validarCampo(inputArchivo, false, 'Debes seleccionar una imagen.');
        } else {
            const archivo = inputArchivo.files;
            const extension = archivo.name.split('.').pop().toLowerCase();
            const extensionesPermitidas = ['png', 'jpg', 'jpeg'];
            const tamanioMaximo = 2097152; // 2MB

            if (!extensionesPermitidas.includes(extension)) {
                validarCampo(inputArchivo, false, 'Solo se permiten imágenes en formato PNG, JPG o JPEG.');
            } else if (archivo.size > tamanioMaximo) {
                validarCampo(inputArchivo, false, 'El archivo excede el tamaño máximo de 2MB.');
            } else {
                validarCampo(inputArchivo, true);
            }
        }

        // ==========================================
        // Envío Final
        // ==========================================
        // Si encontramos algún error, frenamos el envío del formulario hacia PHP
        if (!formularioValido) {
            evento.preventDefault();
        }
    });
});