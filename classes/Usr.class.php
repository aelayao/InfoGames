<?php

    require_once("../config/db.php");

    class Usuario{
        private $usuario;
        private $contr;
        private $correo;

        function __construct($usr="", $psw="", $mail=""){
            $this->usuario = $usr;
            $this->contr = $psw;
            $this->correo = $mail;
        }

        function login (){
            $dbc = dbOpen();

            //combrobar si es cuenta de admin
            $logQuerry = 'select usu from usuarios where id_usu = 5;';
            $query1 = $dbc->prepare($logQuerry);
            //$query1->execute();

            $logQuerry2 = 'select pass from usuarios where id_usu = 5;';
            $query2 = $dbc->prepare($logQuerry2);
            //$dbc = dbClose();?????

            $logQuerryUsr = 'select usu, pass from usuarios where usu ="'.$this->usuario.'" and pass ="'.$this->contr.';"';
            $queryUsr = $dbc->prepare($logQuerryUsr);

            /*if($this->usuario == $query1->execute()){
                if($this->contr == $query2->execute()){
                    echo("ehehehe");
                    http_response_code(201);
                    session_start();
                    $_SESSION["usuario"] = $this->usuario;

                    header("refresh:0; url=../pags_adm/home_adm.php");
                    die();
                }
            }
            else{
                
                http_response_code(401);
                header("refresh:0; url=../index.php");
            }*/
            
            if($queryUsr->execute()){
                http_response_code(201);
                    session_start();
                    $_SESSION["usuario"] = $this->usuario;

                    header("refresh:0; url=../pags_usr/home.php");
                    die();
            }
            http_response_code(401);
            header("refresh:0; url=../index.php");
            die();

            /*$adm = "admin";
            $pswAdm = "12345";

            $norm = "aaaaa";
            $pswNorm = "54321";

            if($this->usuario == $adm){
                if($this->contr == $pswAdm){
                    http_response_code(201);
                    session_start();

                    $admi = True;

                    $_SESSION["usuario"] = $this->usuario;
                    header("refresh:0; url=../pags_adm/home_adm.php");
                    die();
                }
            }
            else{
                if($this->usuario == $norm){
                    if($this->contr == $pswNorm){
                        http_response_code(201);
                        session_start();

                        $admi = False;

                        $_SESSION["usuario"] = $this->usuario;
                        header("refresh:0; url=../pags_usr/home.php");
                        die();
                    }

                }
                
            }
            http_response_code(401);
            header("refresh:0; url=../index.php");*/
            
        }

        function logout(){
            session_start();
            session_destroy();
            header("refresh:0; url=../index.php");
            die();
        }

        function registro(){
            $dbc = dbOpen();

            $regQuerry = 'insert into usuarios (usu, pass, correo) values ("'.$this->usuario.'","'.$this->contr.'","'.$this->correo.'");';
            $query = $dbc->prepare($regQuerry);

            if($query->execute()){
                $dbc = dbClose();
                return true;
            }
            else{
                echo "aaaa locura";
                return false;
            }
        }
    }

?>