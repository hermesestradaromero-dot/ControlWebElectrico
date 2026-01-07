<?php

require_once "basedata.php";
$_id = 0;
$out_pb1 = $_POST['control'];


//$semana = $_POST['varsemana'];
//$semanita = (json_encode($semana));              // Codifica la variable prosedente dde JavaScript en cadena string Json "---"
//$semanita2 = base64_encode(json_encode($semana)); //// Codifica la variable prosedente dde JavaScript en cadena string Json y loa vuelve a dodificar en string de caracteres eb base64 "---"


//date_default_timezone_set('America/Bogota');
//$horax = date('h:m:s');


$actualizar = "UPDATE sensor3 SET out_pb1 ='$out_pb1' WHERE id=$_id";

if (mysqli_query($dbconnect, $actualizar)) {
      echo "Datos actualizados correctamente";
} else {

      echo "Error: " . $actualizar . "<br>" . mysqli_error($dbconnect);
}

$dbconnect->close();
?>