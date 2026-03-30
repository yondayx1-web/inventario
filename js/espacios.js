$(document).ready(function(){
load(1);
});

function load(page){
var q= $("#q").val();
$("#loader").fadeIn('slow');
$.ajax({
url:'./ajax/buscar_espacios.php?action=ajax&page='+page+'&q='+q,
 beforeSend: function(objeto){
 $('#loader').html('<img src="./img/ajax-loader.gif"> Cargando...');
  },
success:function(data){
$(".outer_div").html(data).fadeIn('slow');
$('#loader').html('');
}
})
}

function eliminar (id)
{
var q= $("#q").val();
if (confirm("Realmente deseas eliminar el espacio destino")){
$.ajax({
        type: "GET",
        url: "./ajax/buscar_espacios.php",
        data: "id="+id,"q":q,
 beforeSend: function(objeto){
$("#resultados").html("Mensaje: Cargando...");
  },
        success: function(datos){
$("#resultados").html(datos);
load(1);
}
});
}
}

$( "#guardar_espacio" ).submit(function( event ) {
  $('#guardar_datos_espacio').attr("disabled", true);
  
 var parametros = $(this).serialize();
 $.ajax({
type: "POST",
url: "ajax/nuevo_espacio.php",
data: parametros,
 beforeSend: function(objeto){
$("#resultados_ajax_espacio").html("Mensaje: Cargando...");
  },
success: function(datos){
$("#resultados_ajax_espacio").html(datos);
$('#guardar_datos_espacio').attr("disabled", false);
load(1);
  }
});
  event.preventDefault();
})

$( "#editar_espacio" ).submit(function( event ) {
  $('#actualizar_datos_espacio').attr("disabled", true);
  
 var parametros = $(this).serialize();
 $.ajax({
type: "POST",
url: "ajax/editar_espacio.php",
data: parametros,
 beforeSend: function(objeto){
$("#resultados_ajax_espacio2").html("Mensaje: Cargando...");
  },
success: function(datos){
$("#resultados_ajax_espacio2").html(datos);
$('#actualizar_datos_espacio').attr("disabled", false);
load(1);
  }
});
  event.preventDefault();
})

$('#modalEditarEspacio').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget)
  var nombre = button.data('nombre') 
  var descripcion = button.data('descripcion') 
  var id = button.data('id') 
  var modal = $(this)
  modal.find('.modal-body #mod_nombre').val(nombre)
  modal.find('.modal-body #mod_descripcion').val(descripcion) 
  modal.find('.modal-body #mod_id').val(id)
})
