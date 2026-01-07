<?php

require_once "basedata.php";
$_id = 0;

$query = $dbconnect->query("SELECT*FROM sensor3 WHERE id=$_id");
    
    if($query->num_rows > 0){
        $userData = $query->fetch_assoc();
        $respvar=json_encode($userData);  
   }
     echo $respvar;
     $dbconnect ->close();
     
?>