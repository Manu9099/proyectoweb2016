<?php 
    session_start(); 
    error_reporting(E_PARSE);
    if(!isset($_SESSION['contador'])){
        $_SESSION['contador'] = 0;
    }
?>
<!DOCTYPE html>
<html lang="en">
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

<hr>
<h2 class="text-center" style="font-family: 'Jura', sans-serif;font-weight: bold;">LISTA DE PRODUCTOS</h2>
<hr>
  <?php
    include '../libreriaBD/configServer.php';
    include '../libreriaBD/consultSQL.php';
      
       $consulta=  ejecutarSQL::consultar("select * from producto where stockact_pro > 0");
        $totalproductos = mysql_num_rows($consulta);
        $i=1;
        if($totalproductos>0){
            while($fila=mysql_fetch_array($consulta)){
              
               echo '
              <div class="col-xs-12 col-sm-6 col-md-4 flex">
                   <div class="thumbnail">
                     <img class="img-responsive" src="../fotos/'.$fila['foto_pro1'].'">
                     <div class="caption">
                       <h3 class="text-center mantenimiento">'.$fila['marca'].'</h3>
                       <p class="text-center mantenimiento">'.$fila['model_pro'].'</p>
                       <p class="text-center mantenimiento">Stock: '.$fila['stockact_pro'].'</p>
                       <p class="text-center mantenimiento">Precio: $'.$fila['precio_pro'].'</p>
                       <p class="text-center">
                           <a href="infoProd.php?CodigoProd='.$fila['cod_pro'].'" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i>&nbsp; Detalles</a>&nbsp;&nbsp;
                           <a href="infoCompra.php?Usuario='.$fila['usuario'].'">
                              <button class="btn btn-success btn-sm"><i class="fa fa-shopping-cart"></i>&nbsp; Comprar</button>
                           </a>
                       </p>

                     </div>
                   </div>
               </div>     
               ';
               
           }   
        }else{
            echo '<h2>No hay productos en esta categoria</h2>';
        }  
  ?>



<footer class="text-center">
  <div class="container">
    <div class="row">
      <div class="col-xs-12">
        <p>Copyright MasNaiqui © 2017. All rights reserved.</p>
      </div>
    </div>
  </div>
</footer>
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) --> 
<script src="../js/jquery-1.11.3.min.js"></script> 
<!-- Include all compiled plugins (below), or include individual files as needed --> 
<script src="../js/bootstrap.js"></script>
</body>
</html>