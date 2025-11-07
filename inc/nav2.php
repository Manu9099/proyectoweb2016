	<nav>
  <div class="container"> 
    
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false"> <span class="sr-only">Toggle navigation</span> <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span> </button>
      <a class="navbar-brand" href="../index.php" style="font-family: 'Barrio', cursive;">MasNaqui</a> </div>
    
    <!-- Collect the nav links, forms, and other content for toggling -->
    <div class="collapse navbar-collapse">
      <ul class="nav navbar-nav">
        <li class="active"><a href="../index.php">Inicio <span class="sr-only">(current)</span></a> </li>
        <li class="dropdown"><a href="../categorias/productos.php" class="dropdown-toggle"  aria-expanded="false" aria-haspopup="true">Productos </a>
          <!--<ul class="dropdown-menu">
                  <li><a href="#">Laptops</a> </li>
            <li><a href="#">Smartphones</a> </li>
            <li><a href="#">Tablets</a> </li>
          </ul>-->
         </li>


        <?php
              if(!$_SESSION['usuario']==""){
                  echo ' 
                      <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false" aria-haspopup="true">Mantenimiento <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                                <li><a href="../mantenimiento/formulario2.php">Ingresar Producto</a> </li>
                          <li><a href="../mantenimiento/formulario3.php">Actulizar Producto</a> </li>
                          <li><a href="../mantenimiento/formulario4.php">Eliminar Prodcuto</a> </li>
                          <li role="separator" class="divider"></li>
                          <li><a href="../mantenimiento/formulario1.php">Consultar Producto</a> </li>
                        </ul>
                      </li>
                     </ul>
                     <form class="navbar-form navbar-right" action="../mantenimiento/consulta.php" role="search" method="post">
                      <div class="form-group">
                        <input type="text" name="text1" class="form-control" placeholder="Buscar">
                      </div>
                      <button type="submit" class="btn btn-default">Buscar</button>
                    </form>
                    <ul class="nav navbar-nav navbar-right ">
                      <li>
                          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false" aria-haspopup="true">
                              <i class="fa fa-user"></i>&nbsp;&nbsp;'.$_SESSION['usuario'].'
                          </a>
                          <ul class="dropdown-menu">
                                <li><a href="../login/gestion.php">Administrar producto</a> </li>
								<li><a href="../pedido.php">Pedido</a> </li>
                                <li><a href="../login/logout.php">Cerrar Sesión</a> </li>
                          </ul>
                      </li>
                      
                    </ul>
                   ';
              }else{
                  echo '
                    </ul>
                    <form class="navbar-form navbar-right" action="../mantenimiento/consulta.php" role="search" method="post">
                      <div class="form-group">
                        <input type="text" name="text1" class="form-control" placeholder="Buscar">
                      </div>
                      <button type="submit" class="btn btn-default">Buscar</button>
                    </form>
                     <ul class="nav navbar-nav navbar-right ">
                      <li><a href="../login.html">Login</a> </li>
                      <li> <a href="../registrarse.html" >Registrarse </a>
                      </li>
                    </ul>
                  ';
              }
          ?>

        <!--
        <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false" aria-haspopup="true">Mantenimiento <span class="caret"></span></a>
          <ul class="dropdown-menu">
                  <li><a href="mantenimiento/formulario2.html">Ingresar Producto</a> </li>
            <li><a href="mantenimiento/formulario3.html">Actulizar Producto</a> </li>
            <li><a href="mantenimiento/formulario4.html">Eliminar Prodcuto</a> </li>
            <li role="separator" class="divider"></li>
            <li><a href="mantenimiento/formulario4.html">Consultar Producto</a> </li>
          </ul>
        </li>
      <form class="navbar-form navbar-right" action="mantenimiento/consulta.php" role="search" method="post">
        <div class="form-group">
          <input type="text" name="text1" class="form-control" placeholder="Buscar">
        </div>
        <button type="submit" class="btn btn-default">Buscar</button>
      </form>
      <ul class="nav navbar-nav navbar-right ">
        <li><a href="login.html">Login</a> </li>
        <li> <a href="registrarse.html" >Registrarse </a>
        </li>
      </ul>-->
    </div>
    <!-- /.navbar-collapse --> 
  </div>
  <!-- /.container-fluid --> 
</nav>

