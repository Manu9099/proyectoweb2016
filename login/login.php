<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro</title>
  <link rel="stylesheet" href="../css/bootstrap.css">
  <link href="../css/style.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="../css/index.css">
  <link href="https://fonts.googleapis.com/css?family=Barrio|Gloria+Hallelujah|Quicksand" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Jura" rel="stylesheet">

</head>
<body>
<?php
      session_start();
?>

<?php
   
  $host_db = "localhost";
  $user_db = "root";
  $pass_db = "";
  $db_name = "bdregistro";
  $tbl_name = "bd_registro";
   
  $conexion = new mysqli($host_db, $user_db, $pass_db, $db_name);
   
  if ($conexion->connect_error) {
   die("La conexion falló: " . $conexion->connect_error);
  }
   
  $usuario = $_POST['usuario'];
  $contra = $_POST['contra'];
    
  $sql = "SELECT * FROM $tbl_name WHERE usuario = '$usuario'";
   
  $result = $conexion->query($sql);

      if($result->num_rows>0){
        $row = $result->fetch_array(MYSQLI_ASSOC);
        if(password_verify($contra,$row['clave'])){
            $_SESSION['loggedin'] = true;
            $_SESSION['usuario'] = $usuario;
            $_SESSION['start'] = time();
            $_SESSION['expire'] = $_SESSION['start'] + (5*60);

            echo "<br><br><h4 class='text-center titulophp'>¡Bienvenido(a)!  <strong>".$_SESSION['usuario']."</strong></h4>";
            echo "<br><br><h5 class='text-center enlacephp'><a href=gestion.php>Gestión de Productos</a></h5>";
        }else{
            echo "<h5 class='text-center titulophp'>Username o Password estan incorrectos.</h5>";
   
            echo "<br><h6 class='text-center enlacephp'><a href='../login.html'>Volver a Intentarlo</a></h6>";
        }
      } else { 


     echo "<h5 class='text-center titulophp'>Username o Password estan incorrectos.</h5>";
   
     echo "<br><h6 class='text-center enlacephp'><a href='../login.html'>Volver a Intentarlo</a></h6>";
   }
   mysqli_close($conexion);
   ?>

</body>
</html>