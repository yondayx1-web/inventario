<?php
include('is_logged.php');//Archivo verifica que el usario que intenta acceder a la URL esta logueado
		
	/*Inicia validacion del lado del servidor*/
	if (empty($_POST['codigo'])) {
           $errors[] = "Código vacío";
        } else if (empty($_POST['nombre'])){
			$errors[] = "Nombre del producto vacío";
		} else if ($_POST['categoria']==""){
			$errors[] = "Selecciona la categoría del producto";
		} else if (
			!empty($_POST['codigo']) &&
			!empty($_POST['nombre']) &&
			$_POST['categoria']!=""
		){
		/* Connect To Database*/
		require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
		require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos
		include("../funciones.php");
		// escaping, additionally removing everything that could be (html/javascript-) code
		$codigo=mysqli_real_escape_string($con,(strip_tags($_POST["codigo"],ENT_QUOTES)));
		$nombre=mysqli_real_escape_string($con,(strip_tags($_POST["nombre"],ENT_QUOTES)));
		$stock=0;
		$id_categoria=intval($_POST['categoria']);
		$id_espacio=intval($_POST['espacio']);
		$precio_venta=0;
		$date_added=date("Y-m-d H:i:s");
		
		$sql="INSERT INTO products (codigo_producto, nombre_producto, date_added, precio_producto, stock, id_categoria, id_espacio) VALUES ('$codigo','$nombre','$date_added','$precio_venta', '$stock','$id_categoria','$id_espacio')";
		$query_new_insert = mysqli_query($con,$sql);
			if ($query_new_insert){
				$upload_error="";
				$messages[] = "Producto ha sido ingresado satisfactoriamente.";
				$id_producto=mysqli_insert_id($con);

				if (!empty($_FILES['imagen']['name']) && !subir_imagen_producto($_FILES['imagen'],$id_producto,$upload_error)){
					$messages[] = "Producto creado, pero no se pudo subir la imagen: ".$upload_error;
				}
				
			} else{
				$errors []= "Lo siento algo ha salido mal intenta nuevamente.".mysqli_error($con);
			}
		} else {
			$errors []= "Error desconocido.";
		}
		
		if (isset($errors)){
			
			?>
			<div class="alert alert-danger" role="alert">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
					<strong>Error!</strong> 
					<?php
						foreach ($errors as $error) {
								echo $error;
							}
						?>
			</div>
			<?php
			}
			if (isset($messages)){
				
				?>
				<div class="alert alert-success" role="alert">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						<strong>¡Bien hecho!</strong>
						<?php
							foreach ($messages as $message) {
									echo $message;
								}
							?>
				</div>
				<?php
			}

?>