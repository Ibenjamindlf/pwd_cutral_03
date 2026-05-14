<?php include_once '../layouts/header.php'; ?>

<?php
// Capturamos los datos que viajan por la URL (método GET)
$nombre = $_GET['nombre'];
$categoria = $_GET['categoria'];
$arma = $_GET['arma'];
$nombreImagen = $_GET['imagen']; 

// Armamos la ruta final hacia la carpeta donde se guardó la imagen
$rutaImagen = '../assets/files/' . $nombreImagen;
?>

<div class="row justify-content-center mt-4">
    <div class="col-md-6">
        <!-- Usamos el componente Card de Bootstrap para presentar los datos -->
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">¡Personaje Registrado!</h4>
            </div>
            
            <div class="card-body p-4 text-center">
                
                <!-- Clase img-fluid para que la imagen sea responsive y no se desborde, y rounded para bordes suaves -->
                <img src="<?php echo $rutaImagen; ?>" class="img-fluid rounded mb-4 shadow-sm" alt="Imagen de <?php echo $nombre; ?>">

                <!-- List group nativo de Bootstrap para mostrar la información ordenada -->
                <ul class="list-group list-group-flush text-start mb-4">
                    <li class="list-group-item">
                        <strong>Nombre:</strong> <?php echo $nombre; ?>
                    </li>
                    <li class="list-group-item text-capitalize">
                        <strong>Categoría:</strong> <?php echo $categoria; ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Arma Principal:</strong> <?php echo $arma; ?>
                    </li>
                </ul>

                <!-- Botón de bloque para volver atrás -->
                <div class="d-grid">
                    <a href="ejercicio3.php" class="btn btn-secondary">
                        Volver al Formulario
                    </a>
                </div>
                
            </div>
        </div>
    </div>
</div>

<?php include_once '../layouts/footer.php'; ?>