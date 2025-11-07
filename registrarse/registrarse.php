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
  //Definiendo variables de conexiòn
  $host_db = "localhost";
  $user_db = "root";
  $pass_db = "";
  $db_name = "bdregistro";
  $tbl_name = "bd_registro";
  
  //Definiedo y recibiendo contraseña 
  $form_pass = $_POST['contra'];
    //encriptando contraseña
     $hash = password_hash($form_pass, PASSWORD_BCRYPT); 
  
  //Estableciendo conexiòn con la BD 
  $conexion = new mysqli($host_db, $user_db, $pass_db, $db_name);
   
    if ($conexion->connect_error) {
          die("La conexion falló: " . $conexion->connect_error);
  }
   
   //Definiendo consulta de usuario en una variable
   $buscarUsuario = "SELECT * FROM $tbl_name
   WHERE usuario = '$_POST[usuario]' ";
   
   //Ejecutando la consulta
   $result = $conexion->query($buscarUsuario);
   
   //Pidiendo la cantidad de 
   $count = mysqli_num_rows($result);
   
   //Condiciòn
   if ($count == 1) {
       echo "<br>". '<h5 class="text-center titulophp">El Nombre de Usuario ya a sido tomado. </h5>' . "<br>";
       
       echo '<h6 class="text-center enlacephp"><a href="../registrarse.html">Por favor escoga otro Nombre</a></h6>';
   }
   else{
   
       $query = "INSERT INTO bd_registro (usuario,clave,apellidos,nombres,cel,email)
                 VALUES ('$_POST[usuario]','$hash','$_POST[apes]','$_POST[nombres]','$_POST[cel]','$_POST[email]')";
     
     //conexiòn->query(consulta)
   if ($conexion->query($query) === TRUE) {
    
       echo "<br />" . "<h2 class='text-center titulophp'>" . "¡Usuario Creado Exitosamente!" . "</h2><br>";
       echo "<h4 class='text-center titulophp '><strong>" . "Bienvenido(a): " . $_POST['usuario'] . "</strong></h4><br>" . "\n\n";
       echo "<h5 class='text-center enlacephp'>" . "Hacer Login: " . "<a href='../login.html'>Login</a>" . "</h5>"; 
   }
   
       else {
       echo "<h6 class='text-center titulophp'>Error al crear el usuario." . $query . "<br>" . $conexion->error."</h6>"; 
      }  
   }
   mysqli_close($conexion);
  ?>
  
</body>
</html>