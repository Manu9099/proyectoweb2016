<?php
session_start(); 

include '../libreriaBD/configServer.php';
include '../libreriaBD/consulSQL.php';
$num=$_POST['clien-number'];
if($num=='notlog'){
   $nameClien=$_POST['clien-name'];
   $passClien=  md5($_POST['clien-pass']); 
}
if($num=='log'){
   $nameClien=$_POST['clien-name'];
   $passClien=$_POST['clien-pass']; 
}
sleep(3);

$verdata=  ejecutarSQL::consultar("select * from bd_registro where clave='".$passClien."' and nombres='".$nameClien."'");
$num=  mysql_num_rows($verdata);
if($num>0){
  if($_SESSION['sumaTotal']>0){


  $data= mysql_fetch_array($verdata);
  $nitC=$data['num_tarjeta'];
  $StatusV="Pendiente";
  
  /*Insertando datos en tabla venta*/
  consultasSQL::InsertSQL("venta", "fecha, num_tarjeta, descuento, totalpagar, estado", "'".date('d-m-Y')."','".$nitC."','0','".$_SESSION['sumaTotal']."','".$StatusV."'");
  
  /*recuperando el número del pedido actual*/
  $verId=ejecutarSQL::consultar("select * from venta where num_tarjeta='$nitC' order by num_ped desc limit 1");
  while($fila=mysql_fetch_array($verId)){
     $Numpedido=$fila['num_ped'];
  }
  
  /*Insertando datos en detalle de la venta*/
  for($i = 0;$i< $_SESSION['contador'];$i++){
      consultasSQL::InsertSQL("detalle", "num_ped, cod_pod, cant_prod", "'$Numpedido', '".$_SESSION['producto'][$i]."', '1'");

      /*Restando un stock a cada producto seleccionado en el carrito*/
    $prodStock=ejecutarSQL::consultar("select * from producto where cod_pro='".$_SESSION['producto'][$i]."'");
    while($fila = mysql_fetch_array($prodStock)) {
        $existencias = $fila['stock'];
        consultasSQL::UpdateSQL("producto", "stock=('$existencias'-1)", "cod_pro='".$_SESSION['producto'][$i]."'");
    }
  }
    
    /*Vaciando el carrito*/
    unset($_SESSION['producto']);
    unset($_SESSION['contador']);
    
    echo '<img src="assets/img/ok.png" class="center-all-contens"><br>El pedido se ha realizado con éxito';
  }else{
    echo '<img src="assets/img/error.png" class="center-all-contens"><br>No has seleccionado ningún producto, revisa el carrito de compras';
  }

}else{
    echo '<img src="assets/img/error.png" class="center-all-contens"><br>El nombre o contraseña invalidos';
}
 