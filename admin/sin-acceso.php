<?php
    require '../includes/config.php';
    require '../includes/funciones/autenticacion.php';
        autenticar();
    include '../includes/layouts/header.php';
    include '../includes/layouts/nav.php';
?>

    <main class="container py-4">
        <h1>¡Advertencia!</h1>

        <p class="alert alert-warning shadow col-8 mx-auto ">
            Debe ser administrador para realizar esta tarea.
        </p>

    </main>

<?php
    include '../includes/layouts/footer.php';
?>