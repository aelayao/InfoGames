<?php

    session_start();
    if(!isset($_SESSION["usuario"])){
        header("refresh:0; url=../index.php");
        die();
    }
    if(empty($_SESSION["admin"])){
        header("refresh:0; url=../pags_usr/home.php");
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
                        <a href="home_adm.php" class="left"><img src="../imgs/logo.png" alt="info games logo"
                                class="responsive-img s1 l3 m2 hide-on-med-and-down" width="300"></a>
                        <ul class="right s10 l12 m12">
                            <li><a href="home_adm.php" class="grey-text text-darken-4 show-on-medium-and-down hide-on-med-and-up navi nav3">InfoGames</a></li>
                            <li><a href="todos_adm.php" class="grey-text text-darken-4 navi hide-on-small-only" id="nav1">todos los artículos</a>
                            </li>
                            <li><a href="perfil_adm.php" class="grey-text text-darken-4 navi" id="nav2">perfil</a></li>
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

        <h1 id="sub_articulos" class="text-light-green text-accent-4 right s2 l7 m4 flow-text">Todos los Artículos</h1>
            <div class="row margen">
                <main class="col s12 m12 l12 grey lighten-5" id="cont_gen">
                    <section class="row right-align">
                        <div class="tarjetas_tods col s12 m6 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/terraria.jpg" alt="imagen artículo" class="tods_img">
                            </div>
                            <p class="left-align truncate lbl"><b>Terraria</b></p>
                            <p class="left-align">Terraria es un videojuego sandbox 2D de acción, exploración, construcción y combate contra jefes.</p>
                            <a href="" class="elim left center-align">Eliminar</a>
                            <a href="pags_art/art4_adm.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m6 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/cytus_logo.png" alt="imagen artículo" class="tods_img">
                            </div>
                            <p class="left-align truncate lbl"><b>Cytus</b></p>
                            <p class="left-align">Cytus es un juego musical de ritmo con línea de escaneo y música electrónica.</p>
                            <a href="" class="elim left center-align">Eliminar</a>
                            <a href="pags_art/art2_adm.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m6 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/imagen2MK.png" alt="imagen artículo" class="tods_img">
                            </div>
                            <p class="left-align truncate lbl"><b>Mario Kart World</b></p>
                            <p class="left-align">Mario Kart World es la decimosexta entrega de la serie Mario Kart.</p>
                            <a href="" class="elim left center-align">Eliminar</a>
                            <a href="pags_art/art3_adm.php" class="link_reg right-align">Ver más...</a>
                        </div>

                    
                        <div class="tarjetas_tods col s12 m6 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/Vampire_Savior1.jpg" alt="imagen artículo" class="tods_img">
                            </div>
                            <p class="left-align truncate lbl"><b>Vampire Savior: The Lord of Vampire</b></p>
                            <p class="left-align">Vampire Savior es la tercera entrega de la serie Darkstalkers.</p>
                            <a href="" class="elim left center-align">Eliminar</a>
                            <a href="pags_art/art1_adm.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m6 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/logo5.png" alt="imagen artículo" class="tods_img">
                            </div>
                            <p class="left-align truncate lbl"><b>Stardew Valley</b></p>
                            <p class="left-align">Stardew Valley es un juego de simulación de granjas y rol.</p>
                            <a href="" class="elim left center-align">Eliminar</a>
                            <a href="pags_art/art5_adm.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m6 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/logo6.png" alt="imagen artículo" class="tods_img">
                            </div>
                            <p class="left-align truncate lbl"><b> Skullgirls</b></p>
                            <p class="left-align">RPG de peleas 2D lleno de personajes para coleccionar, mejorar y personalizar mientras buscas a la misteriosa SKULLGIRL.</p>
                            <a href="" class="elim left center-align">Eliminar</a>
                            <a href="pags_art/art6_adm.php" class="link_reg right-align">Ver más...</a>
                        </div>

                    
                        <div class="tarjetas_tods col s12 m6 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/logo7.png" alt="imagen artículo" class="tods_img">
                            </div>
                            <p class="left-align truncate lbl"><b>Hollow Knight: Silksong</b></p>
                            <p class="left-align">Una épica aventura de acción a través de un vasto reino en ruinas de insectos y héroes.</p>
                            <a href="" class="elim left center-align">Eliminar</a>
                            <a href="pags_art/art7_adm.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m6 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/logo8.png" alt="imagen artículo" class="tods_img">
                            </div>
                            <p class="left-align truncate lbl"><b>Omori</b></p>
                            <p class="left-align">OMORI es un juego de RPG de terror psicológico surrealista de la serie Maker desarrollado por OMOCAT.</p>
                            <a href="" class="elim left center-align">Eliminar</a>
                            <a href="pags_art/art8_adm.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m6 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/imagen3_FNAF.png" alt="imagen artículo" class="tods_img">
                            </div>
                            <p class="left-align truncate lbl"><b>Five Nights at Freddy's</b></p>
                            <p class="left-align">Five Nights At Freddy's es un vídeojuego de horror indie.</p>
                            <a href="" class="elim left center-align">Eliminar</a>
                            <a href="pags_art/art9_adm.php" class="link_reg right-align">Ver más...</a>
                        </div>

                    </section>

                </main>
            </div><br><br>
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