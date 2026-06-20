<?php
    require '../includes/config.php';
    require '../includes/funciones/autenticacion.php';
        autenticar();
    include '../includes/layouts/header.php';
    include '../includes/layouts/nav.php';
?>

    <main class="container py-4">
        <h1>Dashboard</h1>

        <div class="list-group">
            <a href="marcas/index.php" class="list-group-item list-group-item-action">
                Panel de administración de marcas.
            </a>
            <a href="categorias/index.php" class="list-group-item list-group-item-action">
                Panel de administración de categorías.
            </a>
            <a href="productos/index.php" class="list-group-item list-group-item-action">
                Panel de administración de productos.
            </a>
            <a href="usuarios/index.php" class="list-group-item list-group-item-action">
                Panel de administración de usuarios.
            </a>
        </div>

    </main>

<?php  include '../includes/layouts/footer.php';  ?>