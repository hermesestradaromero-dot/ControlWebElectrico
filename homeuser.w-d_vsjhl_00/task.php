<?php

require_once "basedata.php";
$id=0;

date_default_timezone_set('America/Bogota');
$ahora = getdate();
$hphp = $ahora["hours"];
$minphp =  $ahora["minutes"];
$ndiaphp = $ahora["wday"];



$selec = $dbconnect->query("SELECT*FROM sensor3 WHERE id=$id");
$row = $selec->fetch_array(MYSQLI_BOTH);
$hb1 = $row["hb1"]; 
$minb1 = $row["minb1"];
$onb1 = $row["on_b1"];
$timeb1 = $row["time_b1"];
$timeb1A = [$timeb1[0], $timeb1[2], $timeb1[4], $timeb1[6], $timeb1[8], $timeb1[10], $timeb1[12]];
$timeb1B =$timeb1A[$ndiaphp];
echo $timeb1 . "<br>";
print_r($timeb1A);
echo $timeb1B . "<br>";
echo $ndiaphp;

if($onb1==1 && $hphp == $hb1 && $minphp == $minb1) {
    
    $outb1=1;


    $actualizar = "UPDATE sensor3 SET out_b1='$outb1' WHERE id=$id";

    if (mysqli_query($dbconnect, $actualizar)) {
          echo "Datos actualizados correctamente" . "<br>";
    } else {
    
          echo "Error: " . $actualizar . "<br>" . mysqli_error($dbconnect);
    }

   
   
}

$dbconnect ->close();

?>