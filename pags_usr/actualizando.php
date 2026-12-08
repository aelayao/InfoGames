<?php

    session_start();
    //validación si no tiene sesión
    if(!isset($_SESSION["usuario"])){
        header("refresh:0; url=../index.php");
        die();
    }
    if(!empty($_SESSION["admin"])){
        header("refresh:0; url=../pags_adm/home_adm.php");
        die();
    }
?>
<!DOCTYPE html>
<html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>InfoGames</title>
        <link rel="icon" href="../imgs/favicon.ico" type="image/x-icon">
        <link rel="stylesheet" href="../css/estilo.css">
    </head>

    <body id="act_bg">
        <span id="actualizando"></span>
    </body>

    <script>
        window.setTimeout(function(){
            window.location.href = "perfil.php";
        }, 2400);
    </script>
</html>