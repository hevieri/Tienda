<?php

    function login()
    {
        $usuEmail = $_POST['usuEmail'];
        $usuClave = $_POST['usuClave'];
        $link = conectar();
        $sql = "SELECT idUsuario, usuNombre, usuApellido,
                       usuClave, idRol
                   FROM usuarios
                   WHERE usuEmail = '".$usuEmail."'
                     AND usuActivo = 1";
        $resultado = mysqli_query( $link, $sql );
        $cantidad = mysqli_num_rows($resultado);
        /*## si $cantidad == 0  -> se logueó MAL
         *## si $cantidad == 1  -> se logueó BIEN
         * */
        if( $cantidad == 0 ){
            header('location: ' . BASE_URL . 'formLogin.php?error=1');
            return;
        }
        $arrayUsuario = mysqli_fetch_assoc($resultado);
        if( !password_verify( $usuClave, $arrayUsuario['usuClave'] ) ){
            header('location: ' . BASE_URL . 'formLogin.php?error=1');
            return;
        }
        $_SESSION['login'] = 1;

        $_SESSION['usuEmail'] = $usuEmail;
        $_SESSION['idUsuario'] = $arrayUsuario['idUsuario'];
        $_SESSION['usuNombre'] = $arrayUsuario['usuNombre'];
        $_SESSION['usuApellido'] = $arrayUsuario['usuApellido'];
        $_SESSION['idRol'] = $arrayUsuario['idRol'];

        header('location: ' . BASE_URL . 'admin/index.php');
    }

    function logout() : void
    {
        //Eliminamos todas las variables de sesión
        session_unset();
        //Eliminamos la sesión
        session_destroy();
    }

    function autenticar() : void
    {
        if( !isset( $_SESSION['login'] ) ){
            header('location: ' . BASE_URL . 'formLogin.php?error=2');
        }
    }

    function noAdmin() : void
    {
        if( $_SESSION['idRol'] != 1 ){
            header('location: ' . BASE_URL . 'admin/sin-acceso.php');
        }
    }