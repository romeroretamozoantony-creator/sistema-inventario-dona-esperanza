<?php 
	//session_start();  
	function agregarCliente(){
	    	$c = "<div class='d-flex justify-content-center align-items-center' style='min-height: 60vh;'>";
            $c .= "  <div class='card card-gradient p-4' style='width: 400px;'>";
            $c .= "    <h3 class='text-center mb-4'><i class='fas fa-user-plus me-2'></i> Agregar Cliente</h3>";
            
            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtnombre' class='form-label'>Nombre:</label>";
            $c .= "      <input type='text' class='form-control' id='txtnombre' name='txtnombre' onkeypress='return lettersOnly(event)'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtdni' class='form-label'>DNI:</label>";
            $c .= "      <input type='text' class='form-control' id='txtdni' name='txtdni' onkeypress='return isNumber(event)' maxlength='8'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txttelefono' class='form-label'>Teléfono:</label>";
            $c .= "      <input type='text' class='form-control' id='txttelefono' name='txttelefono' onkeypress='return isNumber(event)'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtcorreo' class='form-label'>Correo:</label>";
            $c .= "      <input type='text' class='form-control' id='txtcorreo' name='txtcorreo'>";
            $c .= "    </div>";

            $c .= "    <div class='text-center mt-4'>";
            $c .= "      <a href='javascript:agregarCliente()' class='btn btn-custom'><i class='fas fa-plus me-2'></i> Agregar</a>";
            $c .= "    </div>";

            $c .= "  </div>";
            $c .= "</div>";
		    return $c;
	    }
	echo agregarCliente();	
?>