<?php

    session_start();

    $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
    define('BASE_URL', ($scriptDir !== '/' ? $scriptDir : '') . '/');

    const LOCALE = 'es';
    const TIMEZONE = 'America/Argentina/Buenos_Aires';
    date_default_timezone_set(TIMEZONE);
    /*
     * almacenaremos
     *      constantes
     *      funciones
     * y si trabajamos orientado objetos
     *      llamados a métodos que necesitemos
     *      en todo nuestro sistema
     * */