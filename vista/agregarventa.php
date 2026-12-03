<?php 
	//session_start();  
	function agregarCarrito(){
    $c = "<div class='d-flex justify-content-center align-items-start' style='min-height: 80vh; padding-top: 20px;'>";
    $c .= "  <div class='card card-gradient p-4' style='width: 90%; max-width: 1000px;'>";
    $c .= "    <h3 class='text-center mb-4'><i class='fas fa-shopping-cart me-2'></i> Nueva Venta</h3>";
    
    $c .= "    <div class='mb-4'>";
    $c .= "      <label for='txtbuscarproducto' class='form-label h5'><i class='fas fa-search me-2'></i> Buscar Producto:</label>";
    $c .= "      <input type='text' class='form-control' id='txtbuscarproducto' name='txtbuscarproducto' onkeyup=\"buscarProductoslike(this);\" placeholder='Escriba para buscar...'>";
    $c .= "    </div>";

    $c .= "    <div class='row'>";
    
    $c .= "      <div class='col-md-6 mb-3'>";
    $c .= "        <div class='card bg-white text-dark h-100'>";
    $c .= "          <div class='card-header fw-bold'>Resultados de Búsqueda</div>";
    $c .= "          <div class='card-body p-2' id='contenidoproductos' style='min-height: 200px; max-height: 400px; overflow-y: auto;'>";
    $c .= "             <p class='text-muted text-center'>Los productos aparecerán aquí.</p>";
    $c .= "          </div>";
    $c .= "        </div>";
    $c .= "      </div>";

    $c .= "      <div class='col-md-6 mb-3'>";
    $c .= "        <div class='card bg-white text-dark h-100'>";
    $c .= "          <div class='card-header fw-bold'>Carrito de Compras</div>";
    $c .= "          <div class='card-body p-2' id='carrito' style='min-height: 200px; max-height: 400px; overflow-y: auto;'>";
    $c .= "             <p class='text-muted text-center'>El carrito está vacío.</p>";
    $c .= "          </div>";
    $c .= "        </div>";
    $c .= "      </div>";
    
    $c .= "    </div>";

    $c .= "    <div class='text-center mt-4'>";
    $c .= "      <a href='javascript:realizarVenta()' class='btn btn-custom'><i class='fas fa-check-circle me-2'></i> Realizar Venta</a>";
    $c .= "    </div>";
    
    $c .= "  </div>";
    $c .= "</div>";
    return $c;
}
	echo agregarCarrito();	
?>