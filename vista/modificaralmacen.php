<?php 
	//session_start();  
	$idalmacen = $_POST['idalmacen'];
	$nombre = $_POST['nombre'];
	$direccion = $_POST['direccion'];
	$area = $_POST['area'];
	function modificarAlmacen($idalmacen,$nombre,$direccion,$area){
		$c = "<div class='d-flex justify-content-center align-items-start' style='min-height: 80vh; padding-top: 20px;'>";
		$c .= "  <div class='card card-gradient p-4' style='width: 100%; max-width: 500px;'>";
		$c .= "    <h3 class='text-center mb-4'><i class='fas fa-warehouse me-2'></i> Modificar Almacén</h3>";
		$c .= "    <input type='hidden' id='idalmacen' name='idalmacen' value='$idalmacen'>";
		
		$c .= "    <div class='mb-3'>";
		$c .= "      <label for='txtnombre' class='form-label'>Nombre</label>";
		$c .= "      <input type='text' class='form-control' id='txtnombre' name='txtnombre' value='$nombre' placeholder='Ingrese nombre'>";
		$c .= "    </div>";

		$c .= "    <div class='mb-3'>";
		$c .= "      <label for='txtdireccion' class='form-label'>Dirección</label>";
		$c .= "      <input type='text' class='form-control' id='txtdireccion' name='txtdireccion' value='$direccion' onkeypress=\"return isNumber(event)\" maxlength=\"8\" placeholder='Ingrese dirección'>";
		$c .= "    </div>";

		$c .= "    <div class='mb-4'>";
		$c .= "      <label for='txtarea' class='form-label'>Área</label>";
		$c .= "      <input type='text' class='form-control' id='txtarea' name='txtarea' value='$area' onkeypress=\"return isNumber(event)\" placeholder='Ingrese área'>";
		$c .= "    </div>";

		$c .= "    <div class='text-center'>";
		$c .= "      <a href=\"javascript:modificarAlmacen()\" class='btn btn-custom w-100'><i class='fas fa-save me-2'></i> Guardar Cambios</a>";
		$c .= "      <a href=\"javascript:listarAlmacenes()\" class='btn btn-secondary w-100 mt-2'><i class='fas fa-times me-2'></i> Cancelar</a>";
		$c .= "    </div>";
		$c .= "  </div>";
		$c .= "</div>";					
		return $c;
	}
	echo modificarAlmacen($idalmacen,$nombre,$direccion,$area);	
?>