<?php

require_once "basedata.php";

$device_name    =   $_GET['Bomb1'];
$device_name    =   $_GET['Bomb2'];
$device_name    =   $_GET['Bomb3'];
$device_name    =   $_GET['Bomb4'];


$resultado99=mysqli_query($dbconnect, "SELECT * FROM sensor3 WHERE id=0");

while($device_name=mysqli_fetch_array($resultado99)){

echo $device_name['Bomb1'];
echo $device_name['Bomb2'];
echo $device_name['Bomb3'];
echo $device_name['Bomb4'];

}
$dbconnect ->close();

?>