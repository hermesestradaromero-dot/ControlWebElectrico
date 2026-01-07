<?php
$server="localhost";
$user="root";
$pass="";
$db="usuariosbd";


$dbconnect=mysqli_connect($server, $user, $pass, $db);
mysqli_select_db($dbconnect,$db);

if ($dbconnect ->connect_error) {
die("Connection failed: " .$dbconnect ->connect_error);
}

?>
