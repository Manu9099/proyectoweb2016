<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Conexión</title>
</head>
<body>
  <?php 
  function fnconexion(){
	//conexión con el servidor
	$cn=@mysql_connect('localhost','root','');
	//conexión con la base de datos
	$bd=@mysql_select_db('bdregistro',$cn);
	
	if($cn==true){
		//echo "Conexión Satisfactoria";
	}else{
        echo("Conexión Incorrecta" . @mysql_error());
		 @mysql_close($cn);
	}
	  return $cn;
   }

  ?>
</body>
</html>