<?php include_once '../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0">Subir Personaje de Star Wars</h4>
            </div>
            <div class="card-body p-4">
                <form action="../action/ejercicio3.php" method="POST" enctype="multipart/form-data" id="formSubida">
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-bold">Nombre del Personaje</label>
                        <input type="text" class="form-control" id="nombre" name="nombre">
                    </div>

                    <div class="mb-3">
                        <label for="categoria" class="form-label fw-bold">Categoría</label>
                        <select class="form-select" id="categoria" name="categoria">
                            <option value="">Seleccionar categoría...</option>
                            <option value="jedi">Jedi</option>
                            <option value="sith">Sith</option>
                            <option value="clone">Clone</option>
                            <option value="droide">Droide</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="arma" class="form-label fw-bold">Arma principal</label>
                        <input type="text" class="form-control" id="arma" name="arma">
                    </div>

                    <div class="mb-4">
                        <label for="imagen" class="form-label fw-bold">Imagen del Personaje</label>
                        <input class="form-control" type="file" id="archivo" name="archivo">
                        <div class="form-text">
                            Tamaño máximo permitido: 2MB. Formatos de imagen sugeridos.
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            Cargar Personaje
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/validacionFormEje3.js"></script>

<?php include_once '../layouts/footer.php'; ?>