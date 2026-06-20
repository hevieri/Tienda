<header class="p-4 bg-dark-subtle text-white">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">

            <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                <li><a href="<?= BASE_URL ?>index.php" class="nav-link px-3">
                        <img src="<?= BASE_URL ?>imagenes/m-iso.jpg" id="m-logo" alt="logo">
                    </a>
                </li>
                <li><a href="<?= BASE_URL ?>admin/marcas/index.php" class="nav-link px-3 text-white a-menu">Marcas</a></li>
                <li><a href="<?= BASE_URL ?>admin/categorias/index.php" class="nav-link px-3 text-white a-menu">Categorías</a></li>
                <li><a href="<?= BASE_URL ?>admin/productos/index.php" class="nav-link px-3 text-white a-menu">Productos</a></li>
                <li><a href="<?= BASE_URL ?>admin/usuarios/index.php" class="nav-link px-3 text-white a-menu">Usuarios</a></li>
            </ul>

            <div class="text-end">
<?php
        if ( !isset($_SESSION['login']) ){
?>
                <a href="<?= BASE_URL ?>formLogin.php" class="btn btn-outline-light me-2">Login</a>
                <a href="<?= BASE_URL ?>admin/usuarios/form-agregar.php" class="btn btn-warning">Registro</a>
<?php
        }else{
?>
                <div class="dropdown">
                    <button class="btn btn-dark dropdown-toggle" type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= $_SESSION['usuNombre']; ?>
                        <?= $_SESSION['usuApellido']; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dropdownMenuButton2">
                        <li>
                            <a class="dropdown-item" href="<?= BASE_URL ?>logout.php">
                                <i class="bi bi-box-arrow-right"></i>
                                Salir de admin
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-file-person"></i>
                                Modificar perfil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?= BASE_URL ?>admin/clave/form-modificar.php">
                                <i class="bi bi-key"></i>
                                Modificar contraseña
                            </a>
                        </li>
                    </ul>
                </div>
<?php
        }
?>

            </div>
        </div>
    </div>
</header>