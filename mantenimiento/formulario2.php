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
<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body>
<?php include '../inc/nav2.php'; ?>






  <div class="container mantenimiento">
     <h1 class="text-center"><strong>Insertar Producto</strong></h1><br>
   <form name="form1" action="insertar.php"  method="POST" enctype="multipart/form-data">
       <p>Código: </p>
       <input class="form-control" type="text" name="text1">
       <br>
       <p>Modelo: </p>
       <input class="form-control" type="text" name="text2">
       <br>
       <p>Categoría: </p>
      <select class="select" name="text3">
          <option value="Laptop">Laptop</option>
          <option value="Auricular">Auricular</option>
          <option value="Altavoz">Altavoz</option>
          <option value="Smartphone">Smartphone</option>
          <option value="Teclado">Teclado</option>
          <option value="Mouse">Mouse</option>
          <option value="Otros">Otros</option>
      </select>
       <br>
       <p>Marca: </p>
       <input class="form-control" type="text" name="text4">
       <br>
        <p>Descripción: </p>
       <input class="form-control" type="text" name="text5">
       <br>
        <p>Stock Actual: </p>
       <input class="form-control" type="text" name="text6">
       <br>
        <p>Precio: </p>
       <input class="form-control" type="text" name="text7">
       <br>
        <p>Año de fabricación: </p>
       <input class="form-control" type="text" name="text8">
       <br>
       <p>Adjuntar fotos: </p>
       <input class="btn-adjuntar" type="file" name="img1">
       <br>
       <p>Usuario: </p>
       <input class="form-control" type="text" name="text9">
       <br>
       <br><br>
       <input class="button" type="submit" value="Enviar">
   </form>
  </div>



<br>
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) --> 
<script src="../js/jquery-1.11.3.min.js"></script> 
<!-- Include all compiled plugins (below), or include individual files as needed --> 
<script src="../js/bootstrap.js"></script>
</body>
</html>










