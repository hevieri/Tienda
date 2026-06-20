<?php
    require 'includes/config.php';
    require 'includes/funciones/autenticacion.php';
        logout();
    include 'includes/layouts/header.php';
    include 'includes/layouts/nav.php';
?>

    <main class="container py-4">
        <h1>Cerrar sesión</h1>

        <p>
            Gracias por su visita
        </p>
    </main>

<?php
    include 'includes/layouts/footer.php';
?>