<?php

    if(!isset($_REQUEST["request"])){
        http_response_code(401);
        header("refresh:0; url=../index.php");
        die();
    }

    require_once("../classes/Usr.class.php");

    switch($_REQUEST["request"]){
        case "INICIAR SESION":
            $usr = new Usuario($_REQUEST["usuario"],$_REQUEST["contr"]);

            $usr->login();
        break;

        case "cerrar sesion":
            $usrLogout = new Usuario();
            $usrLogout->logout();
        break;
    }


?>