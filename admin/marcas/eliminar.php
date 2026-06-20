<?php
    require '../includes/config.php';
    require '../includes/funciones/autenticacion.php';
        autenticar();
    require '../includes/funciones/conexion.php';
    require '../includes/funciones/marcas.php';
    $check = eliminarMarca();
    include '../includes/layouts/header.php';
    include '../includes/layouts/nav.php';
?>

    <main class="container py-4">
        <h1>Baja de una marca</h1>

<?php
        $mensaje = 'No se pudo eliminar la marca';
        $css = 'danger';
        if( $check ) {
            $mensaje = 'Marca eliminada correctamente';
            $css = 'success';
        }
?>        
        <div class="alert alert-<?= $css ?> p-4 col-8 mx-auto shadow">
            <?= $mensaje ?>
            <a href="index.php" class="btn btn-dark sep">
                volver al panel
            </a>
        </div>

    </main>

<?php  include '../includes/layouts/footer.php';  ?>