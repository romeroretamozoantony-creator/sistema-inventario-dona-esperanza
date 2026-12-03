<?php 
	//session_start();
	include_once '../modelo/modeloProducto.php';
	
	function comboalmacen(){
		$Producto = new Producto_model();
		$param['param_opcion'] = 'combo_almacen';
		return $Producto->gestionar($param);
	}
	function agregarProducto(){
	    	$c = "<div class='d-flex justify-content-center align-items-center' style='min-height: 60vh;'>";
            $c .= "  <div class='card card-gradient p-4' style='width: 400px;'>";
            $c .= "    <h3 class='text-center mb-4'><i class='fas fa-box-open me-2'></i> Agregar Producto</h3>";
            
            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtnombre' class='form-label'>Nombre:</label>";
            $c .= "      <input type='text' class='form-control' id='txtnombre' name='txtnombre' onkeypress='return lettersOnly(event)'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtprecio' class='form-label'>Precio:</label>";
            $c .= "      <input type='text' class='form-control' id='txtprecio' name='txtprecio' onkeypress='return isNumber(event)' maxlength='8'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtstock' class='form-label'>Stock:</label>";
            $c .= "      <input type='text' class='form-control' id='txtstock' name='txtstock' onkeypress='return isNumber(event)'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txttipo' class='form-label'>Tipo:</label>";
            $c .= "      <input type='text' class='form-control' id='txttipo' name='txttipo' onkeypress='return lettersOnly(event)'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label class='form-label'>Almacen:</label>";
            $c .= "      <div class='bg-white rounded-3 p-1 text-dark'>"; // Wrapper to style the select if it's plain
            $c .=           comboalmacen();
            $c .= "      </div>";
            $c .= "    </div>";

            $c .= "    <div class='text-center mt-4'>";
            $c .= "      <a href='javascript:agregarProducto()' class='btn btn-custom'><i class='fas fa-plus me-2'></i> Agregar</a>";
            $c .= "    </div>";

            $c .= "  </div>";
            $c .= "</div>";
		    return $c;
	    }
	echo agregarProducto();
?>