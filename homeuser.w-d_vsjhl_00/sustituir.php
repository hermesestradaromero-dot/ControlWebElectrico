<?php 

require_once "basedata.php";

$_id =0;

if (!empty($_POST['cambvar'])){
    $camp_uNo=$_POST['cambvar'];
    $sql = "UPDATE cambio_variable SET variable = '$camp_uNo' WHERE id = $_id";
}

if (!empty($_POST['cambvar2'])){
    $campo_dOs=$_POST['cambvar2'];
    $sql = "UPDATE cambio_variable SET variable_2 = '$campo_dOs' WHERE id = $_id";
}

if (!empty($_POST['cambvar3'])){
    $camp_tRe=$_POST['cambvar3'];
    $sql = "UPDATE cambio_variable SET variable_3 = '$camp_tRe' WHERE id = $_id";
}

if (!empty($_POST['cambvar4'])){
    $camp_cUa=$_POST['cambvar4'];
    $sql = "UPDATE cambio_variable SET variable_4 = '$camp_cUa' WHERE id = $_id";
}

if (!empty($_POST['cambvar5'])){
    $camp_cNc=$_POST['cambvar5'];
    $sql = "UPDATE cambio_variable SET variable_5 = '$camp_cNc' WHERE id = $_id";
}

if (!empty($_POST['cambvar6'])){
    $camp_sIx=$_POST['cambvar6'];
    $sql = "UPDATE cambio_variable SET variable_6 = '$camp_sIx' WHERE id = $_id";
}

if (!empty($_POST['cambvar7'])){
    $camp_sIe=$_POST['cambvar7'];
    $sql = "UPDATE cambio_variable SET variable_7 = '$camp_sIe' WHERE id = $_id";
}

if (!empty($_POST['cambvar8'])){
    $camp_oCh=$_POST['cambvar8'];
    $sql = "UPDATE cambio_variable SET variable_8 = '$camp_oCh' WHERE id = $_id";
}


 if ($dbconnect->query($sql) === TRUE) {
  echo "OK";      
 }else {
  echo "ERROR";
 }
 mysqli_close($dbconnect);
?>
