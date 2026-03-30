<?php
session_start();
if (!isset($_SESSION['user_login_status']) AND $_SESSION['user_login_status'] != 1) {
        header("location: login.php");
exit;
        }

/* Connect To Database*/
require_once ("config/db.php");
require_once ("config/conexion.php");

$active_espacio="active";
$title="Espacios Destino | Simple Stock";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <?php include("head.php");?>
  </head>
  <body>
<?php
include("navbar.php");
?>

    <div class="container">
<div class="panel panel-success">
<div class="panel-heading">
    <div class="btn-group pull-right">
<button type='button' class="btn btn-success" data-toggle="modal" data-target="#nuevoEspacio"><span class="glyphicon glyphicon-plus" ></span> Nuevo Espacio</button>
</div>
<h4><i class='glyphicon glyphicon-search'></i> Buscar Espacios Destino</h4>
</div>
<div class="panel-body">

<?php
include("modal/registro_espacios.php");
include("modal/editar_espacios.php");
?>
<form class="form-horizontal" role="form" id="datos_cotizacion">

<div class="form-group row">
<label for="q" class="col-md-2 control-label">Nombre</label>
<div class="col-md-5">
<input type="text" class="form-control" id="q" placeholder="Nombre del espacio" onkeyup='load(1);'>
</div>
<div class="col-md-3">
<button type="button" class="btn btn-default" onclick='load(1);'>
<span class="glyphicon glyphicon-search" ></span> Buscar</button>
<span id="loader"></span>
</div>

</div>

</form>
<div id="resultados"></div>
<div class='outer_div'></div>

  </div>
</div>
 
</div>
<hr>
<?php
include("footer.php");
?>
<script type="text/javascript" src="js/espacios.js"></script>
  </body>
</html>
