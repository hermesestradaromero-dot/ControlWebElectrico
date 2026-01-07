<?php

require_once "basedata.php";
$_id = 0;
$on_pb3 = $_POST['on_b1'];
$off_pb3 = $_POST['off_b1'];
$on2_pb3 = $_POST['on2_b1'];
$off2_pb3 = $_POST['off2_b1'];



//$semana = $_POST['varsemana'];
//$semanita = (json_encode($semana));              // Codifica la variable prosedente dde JavaScript en cadena string Json "---"
//$semanita2 = base64_encode(json_encode($semana)); //// Codifica la variable prosedente dde JavaScript en cadena string Json y loa vuelve a dodificar en string de caracteres eb base64 "---"


//date_default_timezone_set('America/Bogota');
//$horax = date('h:m:s');


$actualizar = "UPDATE sensor3 SET on_pb3 ='$on_pb3', off_pb3 ='$off_pb3', on2_pb3 ='$on2_pb3', off2_pb3 ='$off2_pb3' WHERE id=$_id";

if (mysqli_query($dbconnect, $actualizar)) {
      echo "Datos actualizados correctamente";
} else {

      echo "Error: " . $actualizar . "<br>" . mysqli_error($dbconnect);
}

$dbconnect->close();
?>