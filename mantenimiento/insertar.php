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
</head>
 <body> 
   <h1 class="text-center mantenimiento">Inserción de datos</h1> 
   <hr>
   
   <?php


   /*
     header('Content-Type:text/html;charset=utf-8');
	  include("conexion.php");
	  $cn=fnconexion();

          $cod=$_POST["text1"];
          $model=$_POST["text2"];
		  $tipo=$_POST["text3"];
		  $desc=$_POST["text4"];
		  $stkact=$_POST["text5"];
		  $precior=$_POST["text6"];
		  $anio=$_POST["text7"];
		  $foto1=$_FILES["img1"]["name"];
		  $ruta1=$_FILES["img1"]["tmp_name"];
		  $destino1="../fotos/".$foto1;
	 	  move_uploaded_file($ruta1,$destino1);
	 
      $sqlinsert = "insert into producto(cod_pro,model_pro,tipo_pro,des_pro,stockact_pro,precio_pro,anio_pro,foto_pro1) 
      								values('$cod','$model','$tipo','$desc','$stkact,'$precior','$anio','$destino1')";

      $rs=mysql_query($sqlinsert,$cn);

        echo "<br>" ;
		mysql_query("commit",$cn);
        echo "Se agrego un nuevo registro";*/





       
        session_start();
        include '../libreriaBD/configServer.php';
        include '../libreriaBD/consultSQL.php';
        

          $cod=$_POST["text1"];
          $model=$_POST["text2"];
		  $cate=$_POST["text3"];
		  $marca=$_POST["text4"];
		  $desc=$_POST["text5"];
		  $stkact=$_POST["text6"];
		  $precior=$_POST["text7"];
		  $anio=$_POST["text8"];
		  $usuario=$_POST["text9"];

        if(!$cod=="" && !$model=="" && !$cate=="" && !$desc=="" && !$stkact=="" && !$precior=="" && !$anio=="" && !$_FILES['img1']['name']=="" && !$usuario==""){
            $verificar=  ejecutarSQL::consultar("select * from producto where cod_pro='".$cod."'");
            $verificaltotal = mysql_num_rows($verificar);
            if($verificaltotal<=0){
                if(move_uploaded_file($_FILES['img1']['tmp_name'],"../fotos/".$_FILES['img1']['name'])){
                    if(consultasSQL::InsertSQL("producto", "cod_pro, model_pro, cate_pro,marca, des_pro, stockact_pro, precio_pro, anio_pro,foto_pro1,usuario", 
                    	"'$cod','$model','$cate','$marca','$desc' ,'$stkact','$precior','$anio','../fotos/	".$_FILES['img1']['name']."','$usuario'")){
                       echo '
                            
                            <h3 class="mantenimiento text-center">El producto se añadió con éxito</h3><br>
                            <p class="lead text-cente mantenimiento text-center">
                               
                                <a href="../login/gestion.php" class="btn btn-primary btn-lg">Volver a administración</a>
                            </p>';
                   }else{
                      echo '
                            
                            <br>
                            <h3 class="mantenimiento text-center">Ha ocurrido un error. Por favor intente nuevamente</h3><br>
                            <p class="lead text-cente mantenimiento text-center">
                                
                                <a href="../login/gestion.php" class="btn btn-primary btn-lg">Volver a administración</a>
                            </p>';
                   }   
                }
                else{
                    echo ' 
                        
                         <br>
                         <h3 class="mantenimiento text-center">Ha ocurrido un error al cargar la imagen</h3><br>
                         <p class="lead text-cente mantenimiento text-center">
                             
                             <a href="../login/gestion.php" class="btn btn-primary btn-lg">Volver a administración</a>
                         </p>';
                }
            }else{
                echo '
                    
                    <br>
                    <h3 class="mantenimiento text-center">El Código de producto ya esta registrado.<br>Por favor ingrese otro código de producto</h3><br>
                    <p class="lead text-cente mantenimiento text-center">
                        
                        <a href="../login/gestion.php" class="btn btn-primary btn-lg">Volver a administración</a>
                    </p>';
            }
        }else {
            echo '
                
                <br>
                <h3 class="mantenimiento text-center">Error los campos no deben de estar vacíos</h3><br>
                <p class="lead text-cente mantenimiento text-center">
                    
                    <a href="../login/gestion.php" class="btn btn-primary btn-lg">Volver a administración</a>
                </p>';
        }
        
      
	 
?>
 </form>
 </body>
</html>