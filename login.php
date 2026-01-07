<?php
include_once 'database.php';

session_start();

if (isset($_SESSION['rol'])) {
  
  switch ($_SESSION['rol']) {

    case 0:
      header('location:homeuser.w-d_vsjhl_00/index.php');
      break;

    case 1:
      header('location:homeuser.w-d_vsjhl_01/index.php');
      break;

    case 2:
      header('location:homeuser.w-d_vsjhl_02/index.php');
      break;

    case 3:
      header('location:homeuser.w-d_vsjhl_03/index.php');
      break;

    default:
  }
}


if (isset($_POST['username']) && isset($_POST['password']) && isset($_POST['cedula'])) {
  $cedula = $_POST['cedula'];
  $username = $_POST['username'];
  $password = $_POST['password'];


  $db = new Database();
  $query = $db->connect()->prepare('SELECT *FROM usuarios WHERE cedula = :cedula AND username = :username AND password = :password');
  $query->execute(['cedula' => $cedula,  'username' => $username, 'password' => $password]);

  $row = $query->fetch(PDO::FETCH_NUM);

  $_SESSION['roles'] = $row;
  if ($row == true) {
    $rol = $row[0];
    $_SESSION['rol'] = $rol;
    switch ($rol) {

      case 0:
        header('location: homeuser.w-d_vsjhl_00/index.php');
        break;

      case 1:
        header('location: homeuser.w-d_vsjhl_01/index.php');
        break;

      case 2:
        header('location: homeuser.w-d_vsjhl_02/index.php');
        break;

      case 3:
        header('location: homeuser.w-d_vsjhl_03/index.php');
        break;

      default:
    }
  } else {
    // no existe el usuario
    echo "Nombre de usuario o contraseña incorrecto";
  }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Ofrecemos Servicios de Diseño - implementación de tecnologías para la visualización y control de variables de estado, orientadas a la seguridad y confort de los hogares (Casas) y organizaciones, control de actuadores manuales y automáticos, enfocadas en la domótica web IoT (Internet de las Cosas) y sistemas embebidos, con app móviles o computadores" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <title>HomeSecurity.com | Control Domotico WEB</title>
  <link rel="stylesheet" href="style.css" />
  <script src="https://kit.fontawesome.com/7e5b2d153f.js" crossorigin="anonymous"></script>
  <script defer src="inx.js"></script>
  <script type="text/javascript" src="principal.js"></script>
</head>

<body>
  <header class="header">
    <nav class="nav">
      <a href="#" class="logo nav-link">JHL</a>
      <button class="nav-toggle" aria-label="Abrir menú">
        <i class="fas fa-bars"></i>
      </button>
      <ul class="nav-menu">
        <li class="nav-menu-item">
          <a href="index.php" class="nav-menu-link nav-link">Inicio</a>
        </li>
        <li class="nav-menu-item">
          <a href="nosotros.php" class="nav-menu-link nav-link">Nosotros</a>
        </li>
        <li class="nav-menu-item">
          <a href="contacto.php" class="nav-menu-link nav-link">Contacto</a>
        </li>
        <li class="nav-menu-item">
          <a href="login.php" class="nav-menu-link nav-link nav-menu-link_active">Login</a>
        </li>
      </ul>
    </nav>
  </header>

  <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh">
    <form class="border shadow p-3 rounded" action="#" method="post" style="width: 450px;" id="formLogin" autocomplete="off">
      <h1 class="text-center p-3">CONTROL JHL</h1>

    

      <div class="mb-3">
        <label for="username" class="form-label">User/Usuario</label>
        <input type="text" class="form-control" name="username" id="">
      </div>

      <div class="mb-3">
        <label for="number" class="form-label">Documento CC/CE</label>
        <input type="number" class="form-control" name="cedula" placeholder="#" id="">
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Pass/Clave</label>
        <input type="password" name="password" class="form-control" id="password">
      </div>

      <button type="submit" class="btn btn-primary">ENTRAR</button>
    </form>
  </div>
</body>

</html>