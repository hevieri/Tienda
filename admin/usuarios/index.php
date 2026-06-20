<?php
    require '../includes/config.php';
    require '../includes/funciones/autenticacion.php';
        autenticar();
        noAdmin();
    require '../includes/funciones/conexion.php';
    require '../includes/funciones/usuarios.php';
    $usuarios = listarUsuarios();
	include '../includes/layouts/header.php';
	include '../includes/layouts/nav.php';
?>

    <main class="container py-4">
        <h1>Panel de administración de usuarios</h1>

        <a href="../index.php" class="btn btn-outline-secondary my-2">
            Volver a dashboard
        </a>

        <table class="table table-borderless table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Email</th>
                    <th>
                        <a href="form-agregar.php" class="btn btn-outline-secondary">
                            Agregar
                        </a>
                    </th>
                </tr>
            </thead>
            <tbody>
<?php
        while( $usuario = mysqli_fetch_assoc( $usuarios ) ){
?>
                <tr>
                    <td><?= $usuario['idUsuario'] ?></td>
                    <td><?= $usuario['usuNombre'] ?></td>
                    <td><?= $usuario['usuApellido'] ?></td>
                    <td><?= $usuario['usuEmail'] ?></td>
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