<?php

    class Usuario{
        private $usuario;
        private $contr;

        function __construct($usr="", $psw=""){
            $this->usuario = $usr;
            $this->contr = $psw;
        }

        function login (){
            $adm = "admin";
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
            header("refresh:0; url=../index.php");
            
        }

        function logout(){
            session_start();
            session_destroy();
            header("refresh:0; url=../index.php");
            die();
        }
    }

?>