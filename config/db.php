<?php 

    DEFINE('DBHOST', 'localhost');
    DEFINE('DBPORT', '3306');
    DEFINE('DBUSER', 'root');
    DEFINE('DBPASS', '');
    DEFINE('DBNAME', 'infogames');

    $dbc = null;

    function dbOpen(){
        try{
            $dbc = new pdo('mysql:host='.DBHOST.';port='.DBPORT.';dbname='.DBNAME,DBUSER,DBPASS,array(PDO::ATTR_PERSISTENT => true));
            echo "<script>console.log('conexión abierta');</script>";

            return $dbc;
        }
        catch(pdoException $e){
            echo "Ocurrió un error de conexión";
            echo "<script>console.log(\"".$e->getMessage() ."\");</script>";
            return null;
        }
    }

    function dbClose(){
        $dbc = null;
        echo "<script>console.log('conexión cerrada');</script>";
        return $dbc;
    }



?>