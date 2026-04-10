<?php
 
$dbname = 'restaurante' ;    
$host = 'localhost' ;    
$dbuser =  'root';    
$dbpass = '';    
 
try{
    $db = new PDO("mysql:dbname=" .$dbname.";host=".$host.";port=3307", $dbuser, $dbpass);
} catch(PDOException $e){
    echo "Erro na Conexão" . $e->getMessage();
    exit();
}
 
 
define('BASE URL', 'http://localhost/restaurante/')
 
?>