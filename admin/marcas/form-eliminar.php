<?php
    require '../includes/config.php';
    require '../includes/funciones/autenticacion.php';
        autenticar();
    require '../includes/funciones/conexion.php';
    require '../includes/funciones/marcas.php';
    $cantidad = verificraProductoPorMarca();
    include '../includes/layouts/header.php';
    include '../includes/layouts/nav.php';
?>

    <main class="container py-4">
        <h1>Baja de una marca</h1>

<?php
        if( $cantidad > 0 ){
?>
        <div class="alert alert-danger col-6 mx-auto">
            <i class="bi bi-exclamation-triangle fs-3 sep-r"></i>
            No se puede eliminar la marca ya que tiene productos relacionados
            <br>
            <a href="index.php" class="btn btn-outline-secondary mt-3">
                Volver a panel de marcas
            </a>
        </div>
<?php
        }else{
            $marca = verMarcaPorID();
?>
        <div class="alert alert-danger p-4 col-6 mx-auto shadow ">
            Se eliminará la marca: <span class="fs-4 sep"><?= $marca['mkNombre'] ?></span>
            <form action="eliminar.php" method="post">
                <input type="hidden" name="idMarca"
                       value="<?= $marca['idMarca'] ?>">
                <button class="btn btn-danger my-3 px-4">Confirmar baja</button>
                <a href="index.php" class="btn btn-outline-secondary sep">
                    Volver a panel de marcas
                </a>
            </form>
        </div>
<?php
        }
?>

    </main>

<?php  include '../includes/layouts/footer.php';  ?>