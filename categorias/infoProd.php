<?php 
    session_start(); 
    error_reporting(E_PARSE);
    if(!isset($_SESSION['contador'])){
        $_SESSION['contador'] = 0;
    }
?>
<?php
include '../libreriaBD/configServer.php';
include '../libreriaBD/consultSQL.php';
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

  <?php include '../inc/nav2.php'; ?><br>

    <section id="infoproduct">
        <div class="container">
            <div class="row">
                <?php 
                    $CodigoProducto=$_GET['CodigoProd'];
                    $productoinfo=  ejecutarSQL::consultar("select * from producto where cod_pro='".$CodigoProducto."'");
                    while($fila=mysql_fetch_array($productoinfo)){
                        echo '
                            <div class="col-xs-12 col-sm-6">
                                <h3 class="text-center mantenimiento"><strong>Información de producto</strong></h3>
                                <br><br>
                                <h4 class="mantenimiento"><strong>Modelo: </strong>'.$fila['model_pro'].'</h4><br>
                                <h4 class="mantenimiento"><strong>Marca: </strong>'.$fila['marca'].'</h4><br>
                                <h4 class="mantenimiento"><strong>Descripción: </strong>'.$fila['des_pro'].'</h4><br>
                                <h4 class="mantenimiento"><strong>Stock: </strong>'.$fila['stockact_pro'].' und.</h4><br>
                                <h4 class="mantenimiento"><strong>Precio: </strong>$'.$fila['precio_pro'].'</h4><br>
                                <h4 class="mantenimiento"><strong>Fecha de subida: </strong>'.$fila['fecha_subida'].'</h4>

                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <br><br><br>
                                <img class="img-responsive" src="../fotos/'.$fila['foto_pro1'].'">
                            </div>
                            <br><br><br>
                            <div class="col-xs-12 text-center">
                                <a href="productos.php" class="btn btn-lg btn-primary mantenimiento"><i class="fa fa-mail-reply"></i>&nbsp;&nbsp;Regresar a productos</a> &nbsp;&nbsp;&nbsp; 
                                <a href="infoCompra.php?Usuario='.$fila['usuario'].'"><button value="'.$fila['cod_pro'].'" class="btn btn-lg btn-success mantenimiento"><i class="fa fa-shopping-cart"></i>&nbsp;&nbsp; Comprar</button></a>
                            </div>
                        ';
                    }
                ?>
            </div>
        </div>
    </section>

    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) --> 
<script src="../js/jquery-1.11.3.min.js"></script> 
<!-- Include all compiled plugins (below), or include individual files as needed --> 
<script src="../js/bootstrap.js"></script>../
</body>
</html>