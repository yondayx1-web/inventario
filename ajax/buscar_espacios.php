<?php
include('is_logged.php');
require_once ("../config/db.php");
require_once ("../config/conexion.php");

$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
if (isset($_GET['id'])){
$id_espacio=intval($_GET['id']);
$query=mysqli_query($con, "select * from products where id_espacio='".$id_espacio."'");
$count=mysqli_num_rows($query);
if ($count==0){
if ($delete1=mysqli_query($con,"DELETE FROM espacios WHERE id_espacio='".$id_espacio."'")){
?>
<div class="alert alert-success alert-dismissible" role="alert">
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <strong>Aviso!</strong> Datos eliminados exitosamente.
</div>
<?php 
}else {
?>
<div class="alert alert-danger alert-dismissible" role="alert">
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <strong>Error!</strong> Lo siento algo ha salido mal intenta nuevamente.
</div>
<?php
}
} else {
?>
<div class="alert alert-danger alert-dismissible" role="alert">
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <strong>Error!</strong> No se pudo eliminar este espacio. Existen productos vinculados a este espacio destino. 
</div>
<?php
}
}
if($action == 'ajax'){
         $q = mysqli_real_escape_string($con,(strip_tags($_REQUEST['q'], ENT_QUOTES)));
 $aColumns = array('nombre_espacio');
 $sTable = "espacios";
 $sWhere = "";
if ( $_GET['q'] != "" )
{
$sWhere = "WHERE (";
for ( $i=0 ; $i<count($aColumns) ; $i++ )
{
$sWhere .= $aColumns[$i]." LIKE '%".$q."%' OR ";
}
$sWhere = substr_replace( $sWhere, "", -3 );
$sWhere .= ')';
}
$sWhere.=" order by nombre_espacio";
include 'pagination.php';
$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
$per_page = 10;
$adjacents  = 4;
$offset = ($page - 1) * $per_page;
$count_query   = mysqli_query($con, "SELECT count(*) AS numrows FROM $sTable  $sWhere");
$row= mysqli_fetch_array($count_query);
$numrows = $row['numrows'];
$total_pages = ceil($numrows/$per_page);
$reload = './espacios.php';
$sql="SELECT * FROM  $sTable $sWhere LIMIT $offset,$per_page";
$query = mysqli_query($con, $sql);
if ($numrows>0){
?>
<div class="table-responsive">
  <table class="table">
<tr  class="success">
<th>Nombre</th>
<th>Descripción</th>
<th>Agregado</th>
<th class='text-right'>Acciones</th>
</tr>
<?php
while ($row=mysqli_fetch_array($query)){
$id_espacio=$row['id_espacio'];
$nombre_espacio=$row['nombre_espacio'];
$descripcion_espacio=$row['descripcion_espacio'];
$date_added= date('d/m/Y', strtotime($row['date_added']));
?>
<tr>
<td><?php echo $nombre_espacio; ?></td>
<td><?php echo $descripcion_espacio; ?></td>
<td><?php echo $date_added;?></td>
<td class='text-right'>
<a href="#" class='btn btn-default' title='Editar espacio' data-nombre='<?php echo $nombre_espacio;?>' data-descripcion='<?php echo $descripcion_espacio?>' data-id='<?php echo $id_espacio;?>' data-toggle="modal" data-target="#modalEditarEspacio"><i class="glyphicon glyphicon-edit"></i></a> 
<a href="#" class='btn btn-default' title='Borrar espacio' onclick="eliminar('<?php echo $id_espacio; ?>')"><i class="glyphicon glyphicon-trash"></i> </a>
</td>
</tr>
<?php
}
?>
<tr>
<td colspan=4><span class="pull-right">
<?php
 echo paginate($reload, $page, $total_pages, $adjacents);
?></span></td>
</tr>
  </table>
</div>
<?php
}
}
?>
