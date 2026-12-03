<?php 
	//session_start();  
	$idcliente = $_POST['idcliente'];
	$nombre = $_POST['nombre'];
	$dni = $_POST['dni'];
	$telefono = $_POST['telefono'];
	$correo = $_POST['correo'];
	function modificarCliente($idcliente,$nombre,$dni,$telefono,$correo){
	    	$c = "<div class='d-flex justify-content-center align-items-start' style='min-height: 80vh; padding-top: 20px;'>";
            $c .= "  <div class='card card-gradient p-4' style='width: 100%; max-width: 500px;'>";
            $c .= "    <h3 class='text-center mb-4'><i class='fas fa-user-edit me-2'></i> Modificar Cliente</h3>";
            $c .= "    <input type='hidden' id='idcliente' name='idcliente' value='$idcliente'>";
            
            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtnombre' class='form-label'>Nombre</label>";
            $c .= "      <input type='text' class='form-control' id='txtnombre' name='txtnombre' value='$nombre' onkeypress=\"return lettersOnly(event)\" placeholder='Ingrese nombre'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtdni' class='form-label'>DNI</label>";
            $c .= "      <input type='text' class='form-control' id='txtdni' name='txtdni' value='$dni' onkeypress=\"return isNumber(event)\" maxlength=\"8\" placeholder='Ingrese DNI'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txttelefono' class='form-label'>Teléfono</label>";
            $c .= "      <input type='text' class='form-control' id='txttelefono' name='txttelefono' value='$telefono' onkeypress=\"return isNumber(event)\" placeholder='Ingrese teléfono'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-4'>";
            $c .= "      <label for='txtcorreo' class='form-label'>Correo</label>";
            $c .= "      <input type='email' class='form-control' id='txtcorreo' name='txtcorreo' value='$correo' placeholder='Ingrese correo'>";
            $c .= "    </div>";

            $c .= "    <div class='text-center'>";
            $c .= "      <a href=\"javascript:modificarCliente()\" class='btn btn-custom w-100'><i class='fas fa-save me-2'></i> Guardar Cambios</a>";
            $c .= "      <a href=\"javascript:listarClientes()\" class='btn btn-secondary w-100 mt-2'><i class='fas fa-times me-2'></i> Cancelar</a>";
            $c .= "    </div>";
            
            $c .= "  </div>";
            $c .= "</div>";				
		    return $c;
	    }
	echo modificarCliente($idcliente,$nombre,$dni,$telefono,$correo);	
?>