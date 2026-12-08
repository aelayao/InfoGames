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
    <link rel="stylesheet" href="../include/materialize/css/materialize.css">
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body class="blue darken-2">
    <div class="margen">
        <div class="grey darken-4">
            <div class="row  left-align grey lighten-5" id="corazao">
                <section class=" col l11 offset-l1 m10 offset-m2 s9 offset-s3 ">
                    <img src="../imgs/corazao.png" alt="corazones pixel" width="50" class="responsive-img">
                    <img src="../imgs/corazao.png" alt="corazones pixel" width="50" class="responsive-img">
                    <img src="../imgs/corazao_vacio.png" alt="corazones pixel" width="50" class="responsive-img">
                </section>
            </div>

            <header>
                <nav class="row yellow darken-1 right-align g-5">
                    <section class="container col s12 m12 l12">
                        <a href="home.php" class="right"><img src="../imgs/logo.png" alt="info games logo"
                                class="responsive-img s1 l3 m2 hide-on-med-and-down" width="300"></a>
                        <ul class="right s12 l12 m12">
                            <li><a href="home.php" class="grey-text text-darken-4 show-on-medium-and-down hide-on-med-and-up navi nav3">InfoGames</a></li>
                        </ul>
                    </section>
                </nav>
            </header>
        </div>


        <div class="row margen">
            <aside class="col l3 left hide-on-med-and-down">
                <img src="../imgs/graphic3.png" alt="Consolas de mano" class="responsive-img" width="480">
            </aside>

            <main class="col s12 m12 l9 grey lighten-5 right" id="cont_lateral">
                <section class="row">
                    <section class="col s12 m8 l8">
                        <h1 id="sustitulob" >Perfil</h1>
                        <form action="actualizando.php">
                            <label for="correo" class="lbl">Correo electronico:</label><br>
                            <input type="text" name="correo" id="correo"class="inpt browser-default">
                            <br><br>
                            <label for="nom" class="lbl">Nombre de usuario:</label><br>
                            <input type="text" name="nom" id="nom" class="inpt browser-default">
                            <br><br>
                            <label for="img_p" class="lbl">Foto de perfil:</label><br>
                            <input type="file" id="img_p" class="browser-default">
                            <br><br>
                            <button type="submit" class="boton teal accent-3 row">ACTUALIZAR</button><br>
                        </form>
                    </section>
                    <section class="col s12 m4 l4">
                        <div class="center-align cont_img_sh">
                            <img src="../imgs/imagen_plhdr.png" alt="imagen artículo" class="responsive-img" width="180">
                        </div>
                    </section>
                    
                </section>
                
            </main>
        </div>

    </div><br><br>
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