<?php

    session_start();
    //validación si no tiene sesión
    if(!isset($_SESSION["usuario"])){
        header("refresh:0; url=../index.php");
        die();
    }
    /*if($_SESSION["admin"] == true){
        header("refresh:0; url=pags_adm/home_adm.php");
        die();
    }*/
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
    <link rel="stylesheet" href="../include/materialize/css/materialize.css">
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body class="blue darken-2">
    <div class="margen">

        <div class="grey darken-4">
            <div class="row  right-align grey lighten-5" id="corazao">
                <section class=" col l11 offset-l1 m10 offset-m2 s9 offset-s3 ">
                    <img src="../imgs/corazao.png" alt="corazones pixel" width="50" class="responsive-img">
                    <img src="../imgs/corazao.png" alt="corazones pixel" width="50" class="responsive-img">
                    <img src="../imgs/corazao_vacio.png" alt="corazones pixel" width="50" class="responsive-img">
                </section>
            </div>

            <header>
                <nav class="row yellow darken-1 right-align g-5">
                    <section class="container col s12 m12 l12">
                        <a href="#" class="left"><img src="../imgs/logo.png" alt="info games logo"
                                class="responsive-img s1 l3 m2 hide-on-med-and-down" width="300"></a>
                        <ul class="right s10 l12 m12">
                            <li><a href="#" class="grey-text text-darken-4  hide-on-small-only hide-on-large-only show-on-medium navi nav3">InfoGames</a></li>
                            <li><a href="todos_usr.php" class="grey-text text-darken-4 navi" id="nav1">todos los artículos</a>
                            </li>
                            <li><a href="perfil.php" class="grey-text text-darken-4 navi" id="nav2">perfil</a></li>
                            <li>
                                <form action="../services/usuario.php" class="browser-default">
                                    <a href="" class="grey-text text-darken-4 navi nav3"><input type="submit" id="logout" value="cerrar sesion" name="request"></a>
                                </form>
                                
                            </li>
                            
                        </ul>
                    </section>
                </nav>
            </header>
        </div>
        <section class="center">
            <img class="responsive-img" src="../imgs/banner.png" alt="banner">
        </section>
        <section class="row container" id="graphic">
            <div class="col s6 m7 l12">
                <h1 id="sub_articulos" class="text-light-green text-accent-4 left s2 l7 m4 flow-text">Artículos</h1>
                <img src="../imgs/graphic1.png" alt="graphic 1" class="responsive-img right s1 l3 m2 show-on-large hide-on-med-and-down">
            </div>
            
        </section>
        <main class="container grey lighten-5" id="principal">

            <section class="row center valign-wrapper">
                <div class=" indigo lighten-4 tarjetas col s12 m5 l3">
                    <div class="center-align cont_img">
                        <img src="../imgs/Vampire_Savior1.jpg" alt="imagen artículo" class="responsive-img tods_img" width="180">
                    </div>
                    <p class="left-align truncate"><b>Vampire Savior: The Lord of Vampire</b></p>
                    <a href="pags_art/art1_usr.php" class="text-light-blue text-darken-4 right-align link">Más información</a>
                </div>

                <div class=" indigo lighten-4 tarjetas col s12 m5 l3 hide-on-small-only">
                    <div class="center-align cont_img">
                        <img src="../imgs/cytus_logo.png" alt="imagen artículo" class="responsive-img tods_img" width="180">
                    </div>
                    <p class="left-align truncate"><b>Cytus</b></p>
                    <a href="pags_art/art2_usr.php" class="text-light-blue text-darken-4 right-align link">Más información</a>
                </div>

                <div class=" indigo lighten-4 tarjetas col s12 m5 l3 hide-on-med-and-down">
                    <div class="center-align cont_img">
                        <img src="../imgs/imagen2MK.png" alt="imagen artículo" class="responsive-img tods_img" width="180">
                    </div>
                    <p class="left-align truncate"><b>Mario Kart World</b></p>
                    <a href="pags_art/art3_usr.php" class="text-light-blue text-darken-4 right-align link">Más información</a>
                </div>
            </section>
            <div id="linea_verde" class="center-align mt-6"></div>
            <section class="row">
                <span class="col s12 m12 l12">
                    <h2 class="flow-text" id="sustitulo">Información sobre tus videojuegos favoritos aqui!</h2>
                    <p class="flow-text" id="text_desc">Inicia sesión para poder comentar.</p>
                </span>
                
            </section>

        </main>
        <br>
        
    </div>
    <footer class="right-align grey-text text-lighten-5 grey darken-4 row">
        <section class="col s1 offset-s6 l2 offset-l8 m1 offset-m8">
            <div class="blue-grey darken-2">
                <a href="https://instagram.com"><img src="../imgs/inst.png" alt="red social" class="sns right"></a>
                <a href="https://facebook.com"><img src="../imgs/fb.png" alt="red social" class=" sns right"></a>
                <a href="https://x.com/?lang=es"><img src="../imgs/twt.png" alt="red social" class=" sns right"></a>
            </div>
        </section>
        <section class="col right-align s5 l2 m3 grey-text text-lighten-5">
            <h4>InfoGames</h4>
            <p>Wiki de videojuegos</p>
            <p>TID 4°A</p>
            <p>Derechos Reservados&copy;</p>
        </section>
    </footer>

</body>

</html>