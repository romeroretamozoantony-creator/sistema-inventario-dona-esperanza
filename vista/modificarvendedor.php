<?php 
	//session_start();  
	$idvendedor = $_POST['idvendedor'];
	$nombre = $_POST['nombre'];
	$usuario = $_POST['usuario'];
	$clave = $_POST['clave'];
	$genero = $_POST['genero'];
	function modificarVendedor($idvendedor,$nombre,$usuario,$clave,$genero){
	    	$c = "<div class='d-flex justify-content-center align-items-start' style='min-height: 80vh; padding-top: 20px;'>";
            $c .= "  <div class='card card-gradient p-4' style='width: 100%; max-width: 500px;'>";
            $c .= "    <h3 class='text-center mb-4'><i class='fas fa-user-edit me-2'></i> Modificar Vendedor</h3>";
            $c .= "    <input type='hidden' id='idvendedor' name='idvendedor' value='$idvendedor'>";
            
            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtnombre' class='form-label'>Nombre</label>";
            $c .= "      <input type='text' class='form-control' id='txtnombre' name='txtnombre' value='$nombre' onkeypress=\"return lettersOnly(event)\" placeholder='Ingrese nombre'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtusuario' class='form-label'>Usuario</label>";
            $c .= "      <input type='text' class='form-control' id='txtusuario' name='txtusuario' value='$usuario' maxlength=\"8\" placeholder='Ingrese usuario'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtclave' class='form-label'>Clave</label>";
            $c .= "      <input type='password' class='form-control' id='txtclave' name='txtclave' value='$clave' placeholder='Ingrese clave' required>";
            $c .= "    </div>";

            $c .= "    <div class='mb-4'>";
            $c .= "      <label for='cbogenero' class='form-label'>Género</label>";
            $c .= "      <select class='form-select' id='cbogenero' name='cbogenero'>";
			if($genero=="H"){
				$c .= "<option value=\"H\" selected>Hombre</option>";
				$c .= "<option value=\"M\">Mujer</option>";				
			}
			else{
				$c .= "<option value=\"H\">Hombre</option>";
				$c .= "<option value=\"M\" selected>Mujer</option>";			
			}
			$c .= "	</select>";			
            $c .= "    </div>";

            $c .= "    <div class='text-center'>";
            $c .= "      <a href=\"javascript:modificarVendedor()\" class='btn btn-custom w-100'><i class='fas fa-save me-2'></i> Guardar Cambios</a>";
            $c .= "      <a href=\"javascript:listarVendedores()\" class='btn btn-secondary w-100 mt-2'><i class='fas fa-times me-2'></i> Cancelar</a>";
            $c .= "    </div>";
            
            $c .= "  </div>";
            $c .= "</div>";					
		    return $c;
	    }
	echo modificarVendedor($idvendedor,$nombre,$usuario,$clave,$genero);	
?>