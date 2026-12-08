<?php

    session_start();
    if(!isset($_SESSION["usuario"])){
        header("refresh:0; url=../../index.php");
        die();
    }
    if(empty($_SESSION["admin"])){
        header("refresh:0; url=../../pags_usr/home.php");
        die();
    }
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InfoGames</title>
    <link rel="icon" href="../../imgs/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="../../include/materialize/css/materialize.css">
    <link rel="stylesheet" href="../../css/estilo.css">
</head>

<body class="blue darken-2">
    <div class="margen">

        <div class="grey darken-4">
            <div class="row  right-align grey lighten-5" id="corazao">
                <section class=" col l11 offset-l1 m10 offset-m2 s9 offset-s3 ">
                    <img src="../../imgs/corazao.png" alt="corazones pixel" width="50" class="responsive-img">
                    <img src="../../imgs/corazao.png" alt="corazones pixel" width="50" class="responsive-img">
                    <img src="../../imgs/corazao_vacio.png" alt="corazones pixel" width="50" class="responsive-img">
                </section>
            </div>

            <header>
                <nav class="row yellow darken-1 right-align g-5">
                    <section class="container col s12 m12 l12">
                        <a href="../home_adm.php" class="left"><img src="../../imgs/logo.png" alt="info games logo"
                                class="responsive-img s1 l3 m2 hide-on-med-and-down" width="300"></a>
                        <ul class="right s10 l12 m12">
                            <li><a href="../home_adm.php" class="grey-text text-darken-4 show-on-medium-and-down hide-on-med-and-up navi nav3">InfoGames</a></li>
                            <li><a href="../todos_adm.php" class="grey-text text-darken-4 navi hide-on-small-only" id="nav1">todos los artículos</a>
                            </li>
                            <li><a href="../perfil_adm.php" class="grey-text text-darken-4 navi" id="nav2">perfil</a></li>
                            <li>
                                <form action="../../services/usuario.php" class="browser-default">
                                    <a href="" class="grey-text text-darken-4 navi nav3"><input type="submit" id="logout" value="cerrar sesion" name="request"></a>
                                </form>
                                
                            </li>
                        </ul>
                    </section>
                </nav>
            </header>
        </div>
        <div class="row margen">
            <aside class="col s12 m3 l2 blue-grey darken-2 grey-text text-lighten-5">
                <h3 id="sustitulo">Indice</h3>
                <p><b>Mario Kart World</b></p>
                <ul class="browser-default">
                    <li><a href="#ttl" class="grey-text text-lighten-5">Contenido</a></li>
                    <li><a href="#hist" class="grey-text text-lighten-5">Jugabilidad</a>
                        <ul class="browser-default">
                            
                            <li><a href="#gal" class="grey-text text-lighten-5">Galeria</a></li>
                            <li><a href="#com" class="grey-text text-lighten-5">Comentarios</a></li>
                        </ul>
                    </li>
                </ul>
            </aside>

            <main class="col s12 m9 l10 grey lighten-5" id="cont_lateral">
                <section>
                    <h2 id="ttl" class="indigo lighten-4">Mario Kart World</h2>
                    <p>
                        Mario Kart World es la decimosexta entrega de la serie Mario Kart,
                        lanzada como título de lanzamiento para Nintendo Switch 2 el 5 de junio de 2025. 
                        Es el primer juego nuevo de la franquicia desde Mario Kart Live: Home Circuit (2020) y 
                        fue presentado oficialmente en el Nintendo Direct del 2 de abril de 2025, tras un breve adelanto en enero del mismo año.
                    </p>
                    <div class="center-align cont_img">
                        <img src="../../imgs/bannerMK.png" alt="imagen" class="responsive-img">
                    </div>

                </section>
                <section>
                    <h4 id="hist" class="indigo lighten-4 subt">Jugabilidad</h4>
                    <p>
                        Carreras de 24 jugadores: Duplica la plantilla de entregas recientes (12 corredores) y 
                        recupera un sistema de puntuación donde distintas posiciones pueden empatar en puntos, 
                        algo que no ocurría desde Mario Kart: Super Circuit.
                        <br><br>
                        Transformación de vehículos: Se eliminan la conducción submarina y la antigravedad. 
                        En su lugar, regresa el planeo mediante alas retráctiles y se añade la navegación sobre la 
                        superficie del agua transformando las ruedas en esquís acuáticos (similar a Diddy Kong Racing).
                        <br><br>
                        Mundo abierto y rutas: Todos los circuitos están conectados mediante rutas largas sin bucles y llenas de obstáculos que enlazan una pista con otra en tiempo real.
                        <br><br>
                        Vehículos especiales: Por el mapa hay vehículos gigantes marcados con bloques de interrogación (camiones, barcos, helicópteros y OVNIs) que los jugadores pueden abordar y controlar temporalmente.
                        <br><br>
                        Nuevas maniobras:
                        Salto de Carga: Mantener el botón de salto sin girar carga chispas (azules, amarillas y arcoíris) que otorgan un impulso de velocidad al aterrizar.
                        Parkour en pista: Capacidad de conducir por paredes (mediante impulsos de salto) y deslizarse sobre raíles o plataformas delgadas para cargar Mini-Turbos rápidamente.
                        Rebobinado: Permite retroceder la posición propia sin afectar a los rivales (disponible únicamente en Free Roam, carreras individuales y contrarreloj).
                    </p>
                </section>
                <section>
                    <h2 id="gal" class="indigo lighten-4">Galeria</h2>
                    <div class="center-align">
                        <img src="../../imgs/imagen1MK.png" alt="imagen" class="center-align cont_img responsive-img">
                        <img src="../../imgs/imagen2MK.png" alt="imagen" class="center-align cont_img responsive-img">
                        <img src="../../imgs/imagen3MK.png" alt="imagen" class="center-align cont_img responsive-img">
                    </div>
                </section>
                <section>
                    <h2 id="com" class="indigo lighten-4">Comentarios</h2>
                    <section>
                        <div class="row valign-wrapper">
                            <div class="col s1 m1 l1">
                                <img src="../../imgs/imagen_plhdr.png" alt="foto perfil" class="circle pink responsive-img" width="50">
                                
                            </div>
                            <div class="col s11 m11 l11">
                                <p><b>Comentarista</b></p>
                                <p>Comentario comentador.</p>
                            </div>

                        </div>

                        <div class="row valign-wrapper">
                            <div class="col s1 m1 l1">
                                <img src="../../imgs/imagen_plhdr.png" alt="foto perfil" class="circle yellow darken-1 responsive-img" width="50">
                                
                            </div>
                            <div class="col s11 m11 l11">
                                <p><b>Comentarista</b></p>
                                <p>Comentario comentador.</p>
                            </div>

                        </div>
                    </section>
                    <h4>Agregar comentario:</h4>
                    <form action="">
                        <textarea name="" id="" class=" inpt_med" placeholder="Escribe un comentario..." rows="10" cols="50"></textarea><br><br>
                        <button type="submit" class="boton light-green accent-4">GUARDAR</button> <a href="../crear.php"class="boton_link pink">EDITAR</a>
                    </form>
                </section>
            </main>
        </div>

    </div><br>
    <footer class="right-align grey-text text-lighten-5 grey darken-4 row">
        <section class="col s1 offset-s6 l2 offset-l8 m1 offset-m8">
            <div class="blue-grey darken-2">
                <a href="https://instagram.com"><img src="../../imgs/inst.png" alt="red social" class="sns right"></a>
                <a href="https://facebook.com"><img src="../../imgs/fb.png" alt="red social" class=" sns right"></a>
                <a href="https://x.com/?lang=es"><img src="../../imgs/twt.png" alt="red social" class=" sns right"></a>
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