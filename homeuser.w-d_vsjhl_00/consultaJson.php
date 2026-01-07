<?php

require_once "basedata.php";
$_id=0;

$selec = $dbconnect->query("SELECT*FROM cambio_variable WHERE id=$_id");
    
    if($selec->num_rows > 0){
        $varData = $selec->fetch_assoc();
        $varResp=json_encode($varData);  
   }
     echo $varResp;

     $dbconnect ->close();

?>