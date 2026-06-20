<?php
    require '../includes/config.php';
    require '../includes/funciones/autenticacion.php';
        autenticar();
    require '../includes/funciones/conexion.php';
    require '../includes/funciones/categorias.php';
    $check = modificarCategoria();
    include '../includes/layouts/header.php';
    include '../includes/layouts/nav.php';
?>

    <main class="container py-4">
        <h1>Modificación de una categoría</h1>

<?php
        $mensaje = 'No se pudo modificar la categoría';
        $css = 'danger';
        if( $check ) {
            $mensaje = 'Categoría modificada correctamente';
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
