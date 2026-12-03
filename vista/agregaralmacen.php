<?php 
	//session_start();  
	function agregarAlmacen(){
    $c = "<div class='d-flex justify-content-center align-items-center' style='min-height: 60vh;'>";
    $c .= "  <div class='card card-gradient p-4' style='width: 400px;'>";
    $c .= "    <h3 class='text-center mb-4'><i class='fas fa-warehouse me-2'></i> Agregar Almacen</h3>";
    $c .= "    <div class='mb-3'>";
    $c .= "      <label for='txtnombre' class='form-label'>Nombre:</label>";
    $c .= "      <input type='text' class='form-control' id='txtnombre' name='txtnombre'>";
    $c .= "    </div>";
    $c .= "    <div class='mb-3'>";
    $c .= "      <label for='txtdireccion' class='form-label'>Direccion:</label>";
    $c .= "      <input type='text' class='form-control' id='txtdireccion' name='txtdireccion'>";
    $c .= "    </div>";
    $c .= "    <div class='mb-3'>";
    $c .= "      <label for='txtarea' class='form-label'>Area:</label>";
    $c .= "      <input type='text' class='form-control' id='txtarea' name='txtarea' onkeypress='return isNumber(event)'>";
    $c .= "    </div>";
    $c .= "    <div class='text-center mt-4'>";
    $c .= "      <a href='javascript:agregarAlmacen()' class='btn btn-custom'><i class='fas fa-plus me-2'></i> Agregar</a>";
    $c .= "    </div>";
    $c .= "  </div>";
    $c .= "</div>";
    return $c;
}
	echo agregarAlmacen();	
?>