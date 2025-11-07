<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MasNaqui tu compras seguras</title>

<!-- Bootstrap -->
<link rel="stylesheet" href="../css/bootstrap.css">
<link rel="stylesheet" href="../css/index.css">
<link href="../css/style.css" rel="stylesheet" type="text/css" />
<link href="https://fonts.googleapis.com/css?family=Barrio|Gloria+Hallelujah|Quicksand" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Jura" rel="stylesheet">
</head>
 <body> 
   <h1 class="text-center mantenimiento">Eliminar de datos</h1> 
   <hr>
   <?php
      header('Content-Type:text/html;charset=utf-8');
	  include("conexion.php");
	  $cn=fnconexion();
	  $cod=$_POST["text1"];
	  
      $sqleliminar = "delete from producto where cod_pro='$cod'";
      $rs=mysql_query($sqleliminar,$cn);

        echo "<br>" ;
		mysql_query("commit",$cn);
        echo "<p class='text-center mantenimiento agrandarp'>Se eliminó el registro.</p>";
        echo "<p class='text-center mantenimiento agrandarp'><a href='../login/gestion.php'>Regresar a Gestión</a></p>";
      
	 
?>
 </form>
 </body>
</html>