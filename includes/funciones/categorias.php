<?php

function listarCategorias() : mysqli_result
{
    $link = conectar();
    $sql = "SELECT * FROM categorias";
    $resultado = mysqli_query( $link, $sql );
    return $resultado;
}

function verCategoriaPorID() : array
{
    $idCategoria = $_GET['idCategoria'];
    $link = conectar();
    $sql = "SELECT *
              FROM categorias
              WHERE idCategoria = ".$idCategoria;
    $resultado = mysqli_query( $link, $sql );
    $categoria = mysqli_fetch_assoc( $resultado );
    return $categoria;
}

function agregarCategoria() : bool
{
    $catNombre = $_POST['catNombre'];
    $link = conectar();
    $sql = "INSERT INTO categorias
                VALUE
                    (
                        DEFAULT,
                        '".$catNombre."'
                     )";
    try {
        $resultado = mysqli_query($link, $sql);
        return  $resultado;
    }
    catch ( Exception $e ){
        echo $e->getMessage();
        return  false;
    }
}

function modificarCategoria() : bool
{
    $catNombre = $_POST['catNombre'];
    $idCategoria = $_POST['idCategoria'];
    $link = conectar();
    $sql = "UPDATE categorias
              SET catNombre = '".$catNombre."'
              WHERE idCategoria = ".$idCategoria;
    try {
        $resultado = mysqli_query($link, $sql);
        return  $resultado;
    }
    catch ( Exception $e ){
        echo $e->getMessage();
        return  false;
    }
}

function verificarProductoPorCategoria() : int
{
    $idCategoria = $_GET['idCategoria'];
    $link = conectar();
    $sql = "SELECT 1 FROM productos
                WHERE idCategoria = ".$idCategoria;
    $resultado = mysqli_query( $link, $sql );
    $cantidad = mysqli_num_rows($resultado);
    return $cantidad;
}

function eliminarCategoria() : bool
{
    $idCategoria = $_POST['idCategoria'];
    $link = conectar();
    $sql = "DELETE FROM categorias
                WHERE idCategoria = ".$idCategoria;
    try {
        $resultado = mysqli_query($link, $sql);
        return  $resultado;
    }
    catch ( Exception $e ){
        echo $e->getMessage();
        return  false;
    }
}