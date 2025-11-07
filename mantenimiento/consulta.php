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
  <h1 class="text-center mantenimiento">Resultado de consulta de Productos</h1>
  <hr>
  <?php
	//víncular el archivo de conexión
	include("conexion.php");
	//devuelve el estado de conexión
	$cn=fnconexion();
	if($cn==true){
	   //obtiene el dato del formulario
	   $cod=$_POST["text1"];
	   $sql="select * from producto where marca='$cod'";
	   $rs=@mysql_query($sql,$cn);
	   $nf=@mysql_num_rows($rs);
	   //verificar la consulta y mostrar resultados
	   if($nf>0){
          echo "<p class='text-center mantenimiento'><b>Código:</b> ". @mysql_result($rs,0,"cod_pro") . "</p>";
		  echo "<br>"; 
		  echo "<p class='text-center mantenimiento'><b>Modelo:</b> ". @mysql_result($rs,0,"model_pro") . "</p>";
		  echo "<br>"; 
		  echo "<p class='text-center mantenimiento'><b>Categoría: </b> ". @mysql_result($rs,0,"cate_pro") . "</p>";
		  echo "<br>"; 
		  echo "<p class='text-center mantenimiento'><b>Marca:</b> ".@mysql_result($rs,0,"marca") . "</p>";
		  echo "<br>"; 	
		  echo "<p class='text-center mantenimiento'><b>Descripción:</b> ". @mysql_result($rs,0,"des_pro") . "</p>";
		  echo "<br>"; 	
		  echo "<p class='text-center mantenimiento'><b>Stock:</b> ". @mysql_result($rs,0,"stockact_pro") . "</p>";
		  echo "<br>";  	
		  echo "<p class='text-center mantenimiento'><b>Precio:</b> ". @mysql_result($rs,0,"precio_pro") . "</p>";
		  echo "<br>"; 
		  echo "<p class='text-center mantenimiento'><b>Año del producto:</b> ". @mysql_result($rs,0,"anio_pro") . "</p>";
		  echo "<br>"; 	
		  echo "<p class='text-center mantenimiento'><b>Fecha de subida:</b> ". @mysql_result($rs,0,"fecha_subida") . "</p>";
		  echo "<br>"; 	
		  echo "<p class='text-center mantenimiento'><b>Usuario:</b> ". @mysql_result($rs,0,"usuario") . "</p>";
		  echo "<br>"; 	
		  echo "<p class='text-center mantenimiento'><b>Foto:</b></p><img class='productocon img-responsive' src='" . @mysql_result($rs,0,"foto_pro1")."'>"  ;
		  echo "<br>"; 
		  echo "<p class='text-center mantenimiento'><a href='../login/gestion.php'>Regresar a gestión de productos</a></p>";
	   }else{
		  echo "<p class='text-center mantenimiento agrandarp'>La búsqueda no tuvo éxito.</p>";
		  echo "<p class='text-center mantenimiento agrandarp'><a href='../login/gestion.php'>Regresar a gestión de productos</a></p>";
	   }	
	}
	
  ?>
</body>
</html>