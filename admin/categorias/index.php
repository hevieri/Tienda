<?php
    require '../includes/config.php';
    require '../includes/funciones/autenticacion.php';
        autenticar();
    require '../includes/funciones/conexion.php';
    require '../includes/funciones/categorias.php';
    $categorias = listarCategorias();
	include '../includes/layouts/header.php';
	include '../includes/layouts/nav.php';
?>

    <main class="container py-4">
        <h1>Panel de administración de categorías</h1>

        <a href="../index.php" class="btn btn-outline-secondary my-2">
            Volver a dashboard
        </a>

        <table class="table table-borderless table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Categoría</th>
                    <th colspan="2">
                        <a href="form-agregar.php" class="btn btn-outline-secondary">
                            Agregar
                        </a>
                    </th>
                </tr>
            </thead>
            <tbody>
<?php
            while ( $categoria = mysqli_fetch_assoc( $categorias ) ){
?>  
                <tr>
                    <td><?= $categoria['idCategoria'] ?></td>
                    <td><?= $categoria['catNombre'] ?></td>
                    <td>
                        <a href="form-modificar.php?idCategoria=<?= $categoria['idCategoria'] ?>" class="btn btn-outline-secondary">
                            Modificar
                        </a>
                    </td>
                    <td>
                        <a href="form-eliminar.php?idCategoria=<?= $categoria['idCategoria'] ?>" class="btn btn-outline-secondary">
                            Eliminar
                        </a>
                    </td>
                </tr>
<?php
            }
?>
            </tbody>
        </table>

        <a href="../index.php" class="btn btn-outline-secondary my-2">
            Volver a dashboard
        </a>

    </main>

<?php  include '../includes/layouts/footer.php';  ?>
