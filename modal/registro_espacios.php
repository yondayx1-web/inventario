<?php
if (isset($con))
{
?>
<!-- Modal -->
<div class="modal fade" id="nuevoEspacio" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
<div class="modal-content">
  <div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h4 class="modal-title" id="myModalLabel"><i class='glyphicon glyphicon-edit'></i> Agregar nuevo espacio destino</h4>
  </div>
  <div class="modal-body">
<form class="form-horizontal" method="post" id="guardar_espacio" name="guardar_espacio">
<div id="resultados_ajax_espacio"></div>
  <div class="form-group">
<label for="nombre" class="col-sm-3 control-label">Nombre</label>
<div class="col-sm-8">
  <input type="text" class="form-control" id="nombre" name="nombre" required>
</div>
  </div>
  <div class="form-group">
<label for="descripcion" class="col-sm-3 control-label">Descripción</label>
<div class="col-sm-8">
<textarea class="form-control" id="descripcion" name="descripcion" maxlength="255"></textarea>
</div>
  </div>
  </div>
  <div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
<button type="submit" class="btn btn-primary" id="guardar_datos_espacio">Guardar datos</button>
  </div>
  </form>
</div>
  </div>
</div>
<?php
}
?>
