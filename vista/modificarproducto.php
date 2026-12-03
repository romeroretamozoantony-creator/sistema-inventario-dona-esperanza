<?php 
	//session_start();  
	$idproducto = $_POST['idproducto'];
	$nombre = $_POST['nombre'];
	$precio = $_POST['precio'];
	$stock = $_POST['stock'];
	$tipo = $_POST['tipo'];
	function modificarProducto($idproducto,$nombre,$precio,$stock,$tipo){
	    	$c = "<div class='d-flex justify-content-center align-items-start' style='min-height: 80vh; padding-top: 20px;'>";
            $c .= "  <div class='card card-gradient p-4' style='width: 100%; max-width: 500px;'>";
            $c .= "    <h3 class='text-center mb-4'><i class='fas fa-edit me-2'></i> Modificar Producto</h3>";
            $c .= "    <input type='hidden' id='idproducto' name='idproducto' value='$idproducto'>";
            
            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtnombre' class='form-label'>Nombre</label>";
            $c .= "      <input type='text' class='form-control' id='txtnombre' name='txtnombre' value='$nombre' onkeypress=\"return lettersOnly(event)\" placeholder='Ingrese nombre'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtprecio' class='form-label'>Precio</label>";
            $c .= "      <input type='text' class='form-control' id='txtprecio' name='txtprecio' value='$precio' onkeypress=\"return isNumber(event)\" maxlength=\"8\" placeholder='Ingrese precio'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-3'>";
            $c .= "      <label for='txtstock' class='form-label'>Stock</label>";
            $c .= "      <input type='text' class='form-control' id='txtstock' name='txtstock' value='$stock' onkeypress=\"return isNumber(event)\" placeholder='Ingrese stock'>";
            $c .= "    </div>";

            $c .= "    <div class='mb-4'>";
            $c .= "      <label for='txttipo' class='form-label'>Tipo</label>";
            $c .= "      <input type='text' class='form-control' id='txttipo' name='txttipo' value='$tipo' onkeypress=\"return lettersOnly(event)\" placeholder='Ingrese tipo'>";
            $c .= "    </div>";

            $c .= "    <div class='text-center'>";
            $c .= "      <a href=\"javascript:modificarProducto()\" class='btn btn-custom w-100'><i class='fas fa-save me-2'></i> Guardar Cambios</a>";
            $c .= "      <a href=\"javascript:listarProductos()\" class='btn btn-secondary w-100 mt-2'><i class='fas fa-times me-2'></i> Cancelar</a>";
            $c .= "    </div>";
            
            $c .= "  </div>";
            $c .= "</div>";					
		    return $c;
	    }
	echo modificarProducto($idproducto,$nombre,$precio,$stock,$tipo);	
?>