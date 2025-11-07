<?php 
    session_start(); 
    error_reporting(E_PARSE);
    if(!isset($_SESSION['contador'])){
        $_SESSION['contador'] = 0;
    }
?>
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
<?php include '../inc/nav2.php'; ?><br><br>

	<?php
	session_start();
	 
	if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
	 
	} else {
	   echo "<h4 class='text-center titulophp'>Esta pagina es solo para usuarios registrados.</h4><br>";
	   echo "<br><h5 class='text-center enlacephp'><a href='../login.html'>Login</a></h5>";
	 echo "<br><h5 class='text-center enlacephp'><a href='../pedido.php'>Pedido</a></h5>";
	   echo "<br><h5 class='text-center enlacephp'><a href='../registrarse.html'>Registrarme</a></h5>";
	 
	exit;
	}
	 
	$now = time();
	 
	if($now > $_SESSION['expire']) {
	session_destroy();
	 
	echo "<h4 class='text-center enlacephp'>Su sesion a expirado.
	<a href='../login.html'>Necesita Hacer Login nuevamente.</a></h4>";
	exit;
	}
	?>
	<h1 class="text-center titulophp"><strong>GESTIÓN DE PRODUCTOS</strong></h1> <br>
	<p class="text-center titulophp">Desde aquí puedes subir,editar y/o eliminar los productos a vender</p>

	<br><br>
	 
	<ul class="text-center titulophp">
	  <li><a href="../mantenimiento/formulario1.php">Consultar</a></li>
	  <li><a href="../mantenimiento/formulario2.php">Insertar</a></li>
	  <li><a href="../mantenimiento/formulario3.php">Actualizar</a></li>
	  <li><a href="../mantenimiento/formulario4.php">Eliminar</a></li>
	</ul>
	 
	<br><br>
	<h6 class="text-center titulophp"><a href=logout.php>Cerrar Sesion X </a></h6>


	 <!-- jQuery (necessary for Bootstrap's JavaScript plugins) --> 
<script src="../js/jquery-1.11.3.min.js"></script> 
<!-- Include all compiled plugins (below), or include individual files as needed --> 
<script src="../js/bootstrap.js"></script>../
</body>
</html>