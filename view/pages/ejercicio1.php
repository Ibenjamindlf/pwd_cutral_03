<?php include_once '../layouts/header.php'; ?>

<?php 
if (isset($_GET['Message'])): 
    $esExito = $_GET['Message'] == "1";
    
    $claseAlert = $esExito ? 'alert-success' : 'alert-danger';
    $titulo = $esExito ? '¡Excelente!' : 'Hubo un problema';
    $texto = $esExito ? 'El archivo se procesó correctamente.' : 'No se pudo subir el archivo. Verificá el formato y tamaño.';
?>

    <div class="row justify-content-center mb-4">
        <div class="col-md-6">
            <div class="alert <?php echo $claseAlert; ?> alert-dismissible fade show shadow-sm" role="alert">
                <strong><?php echo $titulo; ?></strong> <?php echo $texto; ?>
                
                <?php 
                // LÓGICA DE PRESENTACIÓN: Solo mostramos el enlace si fue un éxito y nos pasaron el nombre
                if ($esExito && isset($_GET['archivo'])): 
                    // htmlspecialchars evita vulnerabilidades XSS si el nombre del archivo fuera malicioso
                    $nombreLimpio = htmlspecialchars($_GET['archivo']);
                    $rutaArchivo = "../assets/files/" . $nombreLimpio;
                ?>
                    <hr> <a href="<?php echo $rutaArchivo; ?>" target="_blank" class="alert-link">
                        📄 Ver archivo subido (<?php echo $nombreLimpio; ?>)
                    </a>
                <?php endif; ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0">Ejercicio 1: Subir Archivo</h4>
            </div>
            <div class="card-body p-4">
                <form action="../action/ejercicio1.php" method="POST" enctype="multipart/form-data" id="formSubida">
                    
                    <input type="hidden" name="MAX_FILE_SIZE" value="2097152">

                    <div class="mb-4">
                        <label for="archivo" class="form-label fw-bold">Seleccione un documento (.doc o .pdf)</label>
                        <input class="form-control" type="file" id="archivo" name="archivo">
                        <div class="form-text">
                            Tamaño máximo permitido: 2MB. Solo formatos .doc y .pdf
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            Enviar Archivo
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/validacionFormEje1.js"></script>

<?php include_once '../layouts/footer.php'; ?>
