<?php 
function get_row($table,$row, $id, $equal){
	global $con;
	$query=mysqli_query($con,"select $row from $table where $id='$equal'");
	$rw=mysqli_fetch_array($query);
	$value=$rw[$row];
	return $value;
}
function guardar_historial($id_producto,$user_id,$fecha,$nota,$reference,$quantity){
	global $con;
	$sql="INSERT INTO historial (id_historial, id_producto, user_id, fecha, nota, referencia, cantidad)
	VALUES (NULL, '$id_producto', '$user_id', '$fecha', '$nota', '$reference', '$quantity');";
	$query=mysqli_query($con,$sql);
	
	
}
function agregar_stock($id_producto,$quantity){
	global $con;
	$update=mysqli_query($con,"update products set stock=stock+'$quantity' where id_producto='$id_producto'");
	if ($update){
			return 1;
	} else {
		return 0;
	}	
		
}
function eliminar_stock($id_producto,$quantity){
	global $con;
	$update=mysqli_query($con,"update products set stock=stock-'$quantity' where id_producto='$id_producto'");
	if ($update){
			return 1;
	} else {
		return 0;
	}	
		
}

function obtener_ruta_imagen_producto($id_producto){
	$base_dir=dirname(__FILE__)."/img/productos/";
	$base_url="img/productos/";
	$base_name="producto_".intval($id_producto);
	$extensiones=array("jpg","jpeg","png","gif","webp");
	foreach ($extensiones as $extension){
		$ruta_absoluta=$base_dir.$base_name.".".$extension;
		if (file_exists($ruta_absoluta)){
			return $base_url.$base_name.".".$extension;
		}
	}
	return "img/stock.png";
}

function subir_imagen_producto($file,$id_producto,&$error=null){
	$error="";

	if (!isset($file['error']) || $file['error']===UPLOAD_ERR_NO_FILE){
		return true;
	}

	if ($file['error']!==UPLOAD_ERR_OK){
		$error="Error al subir la imagen.";
		return false;
	}

	$extension=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
	$extensiones_permitidas=array("jpg","jpeg","png","gif","webp");
	if (!in_array($extension,$extensiones_permitidas)){
		$error="Formato de imagen no permitido. Usa JPG, PNG, GIF o WEBP.";
		return false;
	}

	if (!isset($file['size']) || $file['size']>3145728){
		$error="La imagen no debe superar los 3MB.";
		return false;
	}

	$carpeta=__DIR__."/img/productos/";
	if (!is_dir($carpeta) && !mkdir($carpeta,0755,true)){
		$error="No se pudo crear la carpeta de imágenes.";
		return false;
	}

	$base_name="producto_".intval($id_producto);
	$extensiones_permitidas=array("jpg","jpeg","png","gif","webp");
	foreach ($extensiones_permitidas as $ext){
		$archivo_existente=$carpeta.$base_name.".".$ext;
		if (file_exists($archivo_existente)){
			@unlink($archivo_existente);
		}
	}

	$destino=$carpeta.$base_name.".".$extension;
	if (!move_uploaded_file($file['tmp_name'],$destino)){
		$error="No fue posible guardar la imagen en el servidor.";
		return false;
	}

	return true;
}
?>