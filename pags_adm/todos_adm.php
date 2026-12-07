<?php

    session_start();
    //validación si no tiene sesión
    if(!isset($_SESSION["usuario"])){
        header("refresh:0; url=../login.php");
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
                            <li><a href="" class="grey-text text-darken-4 navi nav3">cerrar sesión</a>
                            </li>
                        </ul>
                    </section>
                </nav>
            </header>
        </div>

        <h1 id="sub_articulos" class="text-light-green text-accent-4 right s2 l7 m4 flow-text">Todos los Artículos</h1>
            <div class="row margen">
                <main class="col s12 m12 l12 grey lighten-5" id="cont_gen">
                    <section class="row center valign-wrapper">
                        <div class="tarjetas_tods col s12 m4 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/imagen_plhdr.png" alt="imagen artículo" class="responsive-img" width="180">
                            </div>
                            <p class="left-align truncate lbl"><b>Artículo</b></p>
                            <p class="left-align">descripción chica muy descriptiva o algo no sé, texto texto texto</p>
                            <a href="" class="elim left">Eliminar</a>
                            <a href="art_admin.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m4 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/imagen_plhdr.png" alt="imagen artículo" class="responsive-img" width="180">
                            </div>
                            <p class="left-align truncate lbl"><b>Artículo</b></p>
                            <p class="left-align">descripción chica muy descriptiva o algo no sé, texto texto texto</p>
                            <a href="" class="elim left">Eliminar</a>
                            <a href="art_admin.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m4 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/imagen_plhdr.png" alt="imagen artículo" class="responsive-img" width="180">
                            </div>
                            <p class="left-align truncate lbl"><b>Artículo</b></p>
                            <p class="left-align">descripción chica muy descriptiva o algo no sé, texto texto texto</p>
                            <a href="" class="elim left">Eliminar</a>
                            <a href="art_admin.php" class="link_reg right-align">Ver más...</a>
                        </div>

                    </section>

                    <section class="row center valign-wrapper">
                        <div class="tarjetas_tods col s12 m4 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/imagen_plhdr.png" alt="imagen artículo" class="responsive-img" width="180">
                            </div>
                            <p class="left-align truncate lbl"><b>Artículo</b></p>
                            <p class="left-align">descripción chica muy descriptiva o algo no sé, texto texto texto</p>
                            <a href="" class="elim left">Eliminar</a>
                            <a href="art_admin.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m4 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/imagen_plhdr.png" alt="imagen artículo" class="responsive-img" width="180">
                            </div>
                            <p class="left-align truncate lbl"><b>Artículo</b></p>
                            <p class="left-align">descripción chica muy descriptiva o algo no sé, texto texto texto</p>
                            <a href="" class="elim left">Eliminar</a>
                            <a href="art_admin.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m4 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/imagen_plhdr.png" alt="imagen artículo" class="responsive-img" width="180">
                            </div>
                            <p class="left-align truncate lbl"><b>Artículo</b></p>
                            <p class="left-align">descripción chica muy descriptiva o algo no sé, texto texto texto</p>
                            <a href="" class="elim left">Eliminar</a>
                            <a href="art_admin.php" class="link_reg right-align">Ver más...</a>
                        </div>

                    </section>

                    <section class="row center valign-wrapper">
                        <div class="tarjetas_tods col s12 m4 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/imagen_plhdr.png" alt="imagen artículo" class="responsive-img" width="180">
                            </div>
                            <p class="left-align truncate lbl"><b>Artículo</b></p>
                            <p class="left-align">descripción chica muy descriptiva o algo no sé, texto texto texto</p>
                            <a href="" class="elim left">Eliminar</a>
                            <a href="art_admin.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m4 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/imagen_plhdr.png" alt="imagen artículo" class="responsive-img" width="180">
                            </div>
                            <p class="left-align truncate lbl"><b>Artículo</b></p>
                            <p class="left-align">descripción chica muy descriptiva o algo no sé, texto texto texto</p>
                            <a href="" class="elim left">Eliminar</a>
                            <a href="art_admin.php" class="link_reg right-align">Ver más...</a>
                        </div>

                        <div class="tarjetas_tods col s12 m4 l4">
                            <div class="center-align cont_img_sh">
                                <img src="../imgs/imagen_plhdr.png" alt="imagen artículo" class="responsive-img" width="180">
                            </div>
                            <p class="left-align truncate lbl"><b>Artículo</b></p>
                            <p class="left-align">descripción chica muy descriptiva o algo no sé, texto texto texto</p>
                            <a href="" class="elim left">Eliminar</a>
                            <a href="art_admin.php" class="link_reg right-align">Ver más...</a>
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