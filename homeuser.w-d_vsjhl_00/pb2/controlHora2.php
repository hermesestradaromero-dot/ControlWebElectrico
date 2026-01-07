<?php

require_once "basedata.php";
$_id = 0;
$h2pb2 = $_POST['hora2'];
$min2pb2 = $_POST['minuto2'];


//$semana = $_POST['varsemana'];
//$semanita = (json_encode($semana));              // Codifica la variable prosedente dde JavaScript en cadena string Json "---"
//$semanita2 = base64_encode(json_encode($semana)); //// Codifica la variable prosedente dde JavaScript en cadena string Json y loa vuelve a dodificar en string de caracteres eb base64 "---"


//date_default_timezone_set('America/Bogota');
//$horax = date('h:m:s');


$actualizar = "UPDATE sensor3 SET h2pb2 = '$h2pb2', min2pb2 = '$min2pb2' WHERE id=$_id";

if ($dbconnect->query($actualizar) === TRUE) {
  echo "OK";      
 }else {
  echo "ERROR";
 }
 mysqli_close($dbconnect);

?>