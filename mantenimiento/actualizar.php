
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
<meta charset="utf-8">
 <body> 

   <h1 class="text-center mantenimiento">Actualización de datos</h1> 
   <hr>
   <?php

			include '../libreriaBD/configServer.php';
			include '../libreriaBD/consultSQL.php';

			sleep(5);

			  $cod=$_POST["text1"];
	          $model=$_POST["text2"];
			  $cate=$_POST["text3"];
			  $marca=$_POST["text4"];
			  $desc=$_POST["text5"];
			  $stkact=$_POST["text6"];
			  $precior=$_POST["text7"];
			  $anio=$_POST["text8"];

			if(consultasSQL::UpdateSQL("producto", "model_pro='$model',cate_pro='$cate',marca='$marca',des_pro='$desc',stockact_pro='$stkact',precio_pro='$precior',anio_pro='$anio'", "cod_pro='$cod'")){
			    echo '
			    <br>
			    <p class="text-center mantenimiento agrandarp"><strong>Se actualizó el registro.</strong></p>';
			    echo '<p class="text-center mantenimiento agrandarp"><a href="../login/gestion.php">Regresar a gestión de productos</a></p>';
			}else{
			    echo '
			    <br>
			    <p class="text-center mantenimiento agrandarp"><strong>Error</strong></p>';
			    echo "<p class='text-center mantenimiento agrandarp'><a href='../login/gestion.php'>Regresar a gestión de productos</a></p>";
			}



   /*
      header('Content-Type:text/html;charset=utf-8');

	  include("conexion.php");
	  
	  $cn=fnconexion();
	  	  $cod=$_POST["text1"];
          $model=$_POST["text2"];
		  $cate=$_POST["text3"];
		  $marca=$_POST["text4"];
		  $desc=$_POST["text5"];
		  $stkact=$_POST["text6"];
		  $precior=$_POST["text7"];
		  $anio=$_POST["text8"];
	 
      $sqlinsert = "update producto set model_pro='$model',cate_pro=$cate,marca='$marca',des_pro='$desc',stockact_pro='$stkact',precio_pro='$precior',anio_pro='$anio' where cod_pro='$cod'";
      $rs=mysql_query($sqlinsert,$cn);

        echo "<br>" ;
		mysql_query("commit",$cn);
        echo "<p class='text-center mantenimiento agrandarp'>Se actualizó el registro.</p>";
        echo "<p class='text-center mantenimiento agrandarp'><a href='../login/gestion.php'>Regresar a gestión de productos</a></p>";*/
      
	 
?>
 
 </body>
</html>