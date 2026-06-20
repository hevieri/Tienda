<?php
    require 'includes/config.php';
    require 'includes/funciones/conexion.php';
    require 'includes/funciones/usuarios.php';
    $check = registrarUsuario();
    include 'includes/layouts/header.php';
    include 'includes/layouts/nav.php';
?>

    <main class="container py-4">
        <h1>Registro de un usuario</h1>

<?php
        $mensaje = 'No se pudo registrar el usuario';
        $css = 'danger';
        if( $check ) {
            $mensaje = 'Usuario registrado correctamente';
            $css = 'success';
        }
?>        
        <div class="alert alert-<?= $css ?> p-4 col-8 mx-auto shadow">
            <?= $mensaje ?>
            <a href="admin/usuarios/index.php" class="btn btn-dark sep">
                volver al panel
            </a>
        </div>

    </main>

<?php  include 'includes/layouts/footer.php';  ?>