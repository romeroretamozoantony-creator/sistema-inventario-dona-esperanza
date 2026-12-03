<?php 
	//session_start();  
	function agregarVendedor(){
    $c = "<div class='d-flex justify-content-center align-items-center' style='min-height: 60vh;'>";
    $c .= "  <div class='card card-gradient p-4' style='width: 400px;'>";
    $c .= "    <h3 class='text-center mb-4'><i class='fas fa-user-tie me-2'></i> Agregar Vendedor</h3>";
    $c .= "    <div class='mb-3'>";
    $c .= "      <label for='txtnombre' class='form-label'>Nombre:</label>";
    $c .= "      <input type='text' class='form-control' id='txtnombre' name='txtnombre' onkeypress='return lettersOnly(event)'>";
    $c .= "    </div>";
    $c .= "    <div class='mb-3'>";
    $c .= "      <label for='txtusuario' class='form-label'>Usuario:</label>";
    $c .= "      <input type='text' class='form-control' id='txtusuario' name='txtusuario' maxlength='8'>";
    $c .= "    </div>";
    $c .= "    <div class='mb-3'>";
    $c .= "      <label for='txtclave' class='form-label'>Clave:</label>";
    $c .= "      <input type='password' class='form-control' id='txtclave' name='txtclave' placeholder='Ingrese su clave'>";
    $c .= "    </div>";
    $c .= "    <div class='mb-3'>";
    $c .= "      <label for='cbogenero' class='form-label'>Genero:</label>";
    $c .= "      <select class='form-control' id='cbogenero' name='cbogenero'>";
    $c .= "        <option value='Hombre'>Hombre</option>";
    $c .= "        <option value='Mujer'>Mujer</option>";
    $c .= "      </select>";
    $c .= "    </div>";
    $c .= "    <div class='text-center mt-4'>";
    $c .= "      <a href='javascript:agregarVendedor()' class='btn btn-custom'><i class='fas fa-plus me-2'></i> Agregar</a>";
    $c .= "    </div>";
    $c .= "  </div>";
    $c .= "</div>";
    return $c;
}
	echo agregarVendedor();	
?>