<?php

require_once "basedata.php";
$_id=0;
$out_b1 = $_POST['var1'];
$out_b2 = $_POST['var2'];
$out_b3 = $_POST['var3'];
$out_pb1 = $_POST['var4'];
$out_pb2 = $_POST['var5'];
$out_pb3 = $_POST['var6'];


//$semana = $_POST['varsemana'];
//$semanita = (json_encode($semana));              // Codifica la variable prosedente dde JavaScript en cadena string Json "---"
//$semanita2 = base64_encode(json_encode($semana)); //// Codifica la variable prosedente dde JavaScript en cadena string Json y loa vuelve a dodificar en string de caracteres eb base64 "---"


//date_default_timezone_set('America/Bogota');
//$horax = date('h:m:s');


$actualizar = "UPDATE sensor3 SET out_b1='$out_b1', out_b2='$out_b2', out_b3='$out_b3', out_pb1='$out_pb1', out_pb2='$out_pb2', out_pb3='$out_pb3' WHERE id=$_id";

if (mysqli_query($dbconnect, $actualizar)) {
      echo "Datos actualizados correctamente";
} else {

      echo "Error: " . $actualizar . "<br>" . mysqli_error($dbconnect);
}

$dbconnect->close();
