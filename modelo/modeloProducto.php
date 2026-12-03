<?php 
	include_once("conexion.php");

	class Producto_model extends Conexion{
		private $param = array();
	    public function __construct(){
	    	parent::__construct();			
	    }	

	    public function gestionar($param){
	    	$this->param = $param;
	    	switch ($this->param['param_opcion'])
			{	
				case 'listaProductos':
					echo $this->listaProductos();
					break;
				case 'agregarProducto':
					echo $this->agregarProducto();
					break;
				case 'datosProducto':
					return $this->datosProducto();
					break;
				case 'listaProductoslike':
					echo $this->listaProductoslike();
					break;	
				case 'buscarProductoslike':
					echo $this->buscarProductoslike();
					break;	
				case 'agregarcarrito':
					echo $this->agregarcarrito();
					break;	
				case 'realizarVenta':
					echo $this->realizarVenta();
					break;	
				case 'listarVentas':
					echo $this->listarVentas();
					break;	
				case 'datosVenta':
					echo $this->datosVenta($this->param['idventa']);
					break;	
				case 'modificarProducto':
					echo $this->modificarProducto();
					break;	
				case 'eliminarProducto':
					echo $this->eliminarProducto();
					break;	
				case 'combo_almacen':
					return $this->combo_almacen();
					break;
			}
	    }
		private function listarVentas(){
			$idvendedor = $this->param['idvendedor'];
			$sql = "select venta.idventa,cliente.nombre as cliente,vendedor.nombre as vendedor,venta.fechahora,venta.tipopago,(select sum(dv.cantidad*p.precio) from detalle_venta dv,producto p where dv.idproducto=p.idproducto and dv.idventa=venta.idventa) as total from venta,cliente,vendedor where venta.idcliente=cliente.idcliente and venta.idvendedor=vendedor.idvendedor and venta.idvendedor=$idvendedor";
			$resultado=mysqli_query($this->conn,$sql);
			
			// Start Card
			$c = "<div class='card list-card mb-4'>";
			$c .= "<div class='card-body p-4'>";
			
			// Vendedor Info Header (Placeholder, populated later)
			$vendedor = "";
			
			// Table Container
			$c .= "<div class='table-responsive rounded-3 shadow-sm bg-white'>";
			$c .= "<table class='table table-hover mb-0 align-middle w-100'>";
			$c .= "<thead class='table-header-purple'>";
			$c .= "<tr>";
			$c .= "<th class='py-3 px-4'><i class='fas fa-user me-2'></i> Cliente</th>";
			$c .= "<th class='py-3'><i class='fas fa-calendar-alt me-2'></i> Fecha/Hora";
			$c .= "<th class='py-3'><i class='fas fa-money-bill-wave me-2'></i> Tipo Pago";
			$c .= "<th class='py-3'><i class='fas fa-dollar-sign me-2'></i> Total";
			$c .= "<th class='py-3 text-center'>Acciones";
			$c .= "</tr>";
			$c .= "</thead>";
			$c .= "<tbody>";
			
			while($mostrar=mysqli_fetch_array($resultado)){
				$idventa = $mostrar['idventa'];
				$cliente = $mostrar['cliente'];
				$vendedor = $mostrar['vendedor'];
				$fechahora = $mostrar['fechahora'];
				$tipopago = $mostrar['tipopago'];
				$total = $mostrar['total'];				
				
				$c .= "<tr>";
				$c .= "<td class='px-4 fw-bold'>$cliente</td>";				
				$c .= "<td>$fechahora</td>";
				$c .= "<td>$tipopago</td>";
				$c .= "<td>$total</td>";
				$c .= "<td class='text-center'>
				
				<a href=\"javascript:detalleVenta($idventa)\" class='action-btn btn-view' title='Ver Detalle'><i class='fas fa-eye'></i></a>
				</td>";
				$c .= "</tr>";
			}
			$c .= "</tbody></table></div>";
			$c .= "</div></div>"; // Close card body and card
			
			$c1 = "<div class='alert alert-info mb-4 shadow-sm'><i class='fas fa-user-tie me-2'></i> Vendedor: <strong>".$vendedor."</strong></div>";
			
		    return $c1.$c;
	    }
		private function datosVenta($idventa){
			// Consulta principal
			$sql = "SELECT v.idventa, v.fechahora, c.nombre AS cliente, ve.nombre AS vendedor
					FROM venta v
					JOIN cliente c ON v.idcliente = c.idcliente
					JOIN vendedor ve ON v.idvendedor = ve.idvendedor
					WHERE v.idventa = $idventa";
			$resultado = mysqli_query($this->conn, $sql);
			$venta = mysqli_fetch_array($resultado);
		
			// Detalle de productos vendidos
			$sql_detalle = "SELECT p.nombre, p.precio, dv.cantidad, (dv.cantidad * p.precio) AS subtotal
						FROM detalle_venta dv
						JOIN producto p ON dv.idproducto = p.idproducto
						WHERE dv.idventa = $idventa";
			$resultado_detalle = mysqli_query($this->conn, $sql_detalle);
		
			// Calcular el total sumando los subtotales
			$total = 0;
			$productos = [];
			while($prod = mysqli_fetch_array($resultado_detalle)){
				$productos[] = $prod;
				$total += $prod['subtotal'];
			}
		
			$c = "<div class='card card-gradient mx-auto mt-4' style='max-width:700px; box-shadow: 0 4px 16px rgba(0,0,0,0.12); border-radius:18px;'>";
			$c .= "<div class='card-header d-flex align-items-center justify-content-between' style='background: linear-gradient(90deg, #7b2ff2, #f357a8); color: #fff; border-radius:18px 18px 0 0;'>";
			$c .= "<h4 class='mb-0'><i class='fas fa-shopping-cart me-2'></i> Detalle de la Venta #{$venta['idventa']}</h4>";
			$c .= "<button class='btn btn-light btn-sm' onclick='listarVentas()'><i class='fas fa-arrow-left'></i> Volver</button>";
			$c .= "</div>";
			$c .= "<div class='card-body' style='background: #fff; border-radius:0 0 18px 18px;'>";
			$c .= "<table class='table mb-3' style='width:100%;'>";
			$c .= "<tr><th style='color:#7b2ff2;'>Fecha:</th><td>{$venta['fechahora']}</td></tr>";
			$c .= "<tr><th style='color:#7b2ff2;'>Cliente:</th><td>{$venta['cliente']}</td></tr>";
			$c .= "<tr><th style='color:#7b2ff2;'>Vendedor:</th><td>{$venta['vendedor']}</td></tr>";
			$c .= "</table>";
		
			$c .= "<h5 class='mt-3 mb-2' style='color:#f357a8;'><i class='fas fa-list me-2'></i> Productos vendidos</h5>";
			$c .= "<table class='table table-bordered table-striped' style='background:#faf7ff;'>";
			$c .= "<thead style='background:#7b2ff2; color:#fff;'><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr></thead><tbody>";
			foreach($productos as $prod){
				$c .= "<tr>";
				$c .= "<td>{$prod['nombre']}</td>";
				$c .= "<td>S/ {$prod['precio']}</td>";
				$c .= "<td>{$prod['cantidad']}</td>";
				$c .= "<td>S/ {$prod['subtotal']}</td>";
				$c .= "</tr>";
			}
			$c .= "</tbody></table>";
			$c .= "<div class='text-end fw-bold' style='font-size:1.2em; color:#7b2ff2;'>Total: S/ ".number_format($total,2)."</div>";

    // Botón para descargar el reporte PDF de la venta (igual que en producto)
    $c .= "<div class='mt-3 text-end'>";
    $c .= "<a href='javascript:reporteventa({$venta['idventa']})' class='btn btn-warning' style='background: linear-gradient(90deg, #ffe259 0%, #7b2ff2 100%); color:#fff; border:none;'><i class='fas fa-file-pdf'></i> Generar reporte de venta</a>";
    $c .= "</div>";

    $c .= "</div></div>";
			return $c;
		}
		private function listaProductos(){
			$c = "<div class='card list-card mb-4'>";
			$c .= "<div class='card-body p-4'>";
			
			// Search bar
			$c .= "<div class='mb-4'>";
			$c .= "<input type='text' class='form-control search-input' id='txtbuscarproducto' name='txtbuscarproducto' placeholder='Buscar Producto' onkeyup=\"checkInput(this);\">";
			$c .= "</div>";

			$c .= "<div id='contenidolista' class='table-responsive rounded-3 shadow-sm bg-white'>";
			$c .= "<table class='table table-hover mb-0 align-middle w-100'>";
			$c .= "<thead class='table-header-purple'>";
			$c .= "<tr>";
			$c .= "<th class='py-3 px-4'><i class='fas fa-box me-2'></i> Nombre</th>";
			$c .= "<th class='py-3'><i class='fas fa-tag me-2'></i> Precio</th>";
			$c .= "<th class='py-3'><i class='fas fa-cubes me-2'></i> Stock</th>";
			$c .= "<th class='py-3'><i class='fas fa-layer-group me-2'></i> Tipo</th>";
			$c .= "<th class='py-3 text-center'>Acciones</th>";
			$c .= "</tr>";
			$c .= "</thead>";
			$c .= "<tbody>";
			
			$sql = "select idproducto,nombre,precio,stock,tipo from producto";
			$resultado=mysqli_query($this->conn,$sql);
			
			while($mostrar=mysqli_fetch_array($resultado)){
				$idproducto = $mostrar['idproducto'];
				$nombre = $mostrar['nombre'];
				$precio = $mostrar['precio'];
				$stock = $mostrar['stock'];
				$tipo = $mostrar['tipo'];
				
				$c .= "<tr>";
				$c .= "<td class='px-4 fw-bold'>$nombre</td>";
				$c .= "<td>$precio</td>";
				$c .= "<td>$stock</td>";
				$c .= "<td>$tipo</td>";
				$c .= "<td class='text-center'>";
				$c .= "<a href=\"javascript:datosProducto($idproducto)\" class='action-btn btn-view' title='Ver'><i class='fas fa-eye'></i></a>";
				$c .= "<a href=\"javascript:vistamodificarProducto($idproducto,'$nombre','$precio','$stock','$tipo')\" class='action-btn btn-edit' title='Modificar'><i class='fas fa-edit'></i></a>";
				$c .= "<a href=\"javascript:eliminarProducto($idproducto,'$nombre')\" class='action-btn btn-delete' title='Eliminar'><i class='fas fa-trash'></i></a>";
				$c .= "</td>";
				$c .= "</tr>";
			}
			$c .= "</tbody></table></div>";			
			$c .= "</div></div><div id='contenidoproducto'></div>";			
		    return $c;
	    }
		private function agregarProducto(){
			$nombre = $this->param['nombre'];
			$precio = $this->param['precio'];
			$stock = $this->param['stock'];
			$tipo = $this->param['tipo'];			
			$idalmacen = $this->param['idalmacen'];			
			
			// insertar en la tabla producto
			$sql = "insert into producto(nombre,precio,stock,tipo) values('$nombre','$precio','$stock','$tipo')";
			mysqli_query($this->conn,$sql);
			
			// obtener el id del producto insertado
			$sql = "select max(idproducto) as idproducto from producto";			
			$resultado=mysqli_query($this->conn,$sql);
			$idproducto = 0;
			while($mostrar=mysqli_fetch_array($resultado)){ 
				$idproducto = $mostrar['idproducto'];
			}
			// insertar en la tabla producto_almacen
			$sql = "insert into producto_almacen(idproducto,idalmacen,fechahora,idempresa) values('$idproducto','$idalmacen',(select now()),0)";
			mysqli_query($this->conn,$sql);
			
			return $this->listaProductos();
			
	    }
		private function listaProductoslike(){
			$c = "<div class='card list-card mb-4'>";
			$c .= "<div class='card-body p-4'>";
			
			// Search bar
			$c .= "<div class='mb-4'>";
			$c .= "<input type='text' class='form-control search-input' id='txtbuscarproducto' name='txtbuscarproducto' placeholder='Buscar Producto' onkeyup=\"checkInput(this);\">";
			$c .= "</div>";

			$c .= "<div id='contenidolista' class='table-responsive rounded-3 shadow-sm bg-white'>";
			$c .= "<table class='table table-hover mb-0 align-middle w-100'>";
			$c .= "<thead class='table-header-purple'>";
			$c .= "<tr>";
			$c .= "<th class='py-3 px-4'><i class='fas fa-box me-2'></i> Nombre</th>";
			$c .= "<th class='py-3'><i class='fas fa-tag me-2'></i> Precio</th>";
			$c .= "<th class='py-3'><i class='fas fa-cubes me-2'></i> Stock</th>";
			$c .= "<th class='py-3'><i class='fas fa-layer-group me-2'></i> Tipo</th>";
			$c .= "<th class='py-3 text-center'>Acciones</th>";
			$c .= "</tr>";
			$c .= "</thead>";
			$c .= "<tbody>";
			
			$sql = "select idproducto,nombre,precio,stock,tipo from producto where nombre like '%".$this->param['param_q']."%'";
		    $resultado=mysqli_query($this->conn,$sql);
			while($mostrar=mysqli_fetch_array($resultado)){
				$idproducto = $mostrar['idproducto'];
				$nombre = $mostrar['nombre'];
				$precio = $mostrar['precio'];
				$stock = $mostrar['stock'];
				$tipo = $mostrar['tipo'];
				
				$c .= "<tr>";
				$c .= "<td class='px-4 fw-bold'>$nombre</td>";
				$c .= "<td>$precio</td>";
				$c .= "<td>$stock</td>";
				$c .= "<td>$tipo</td>";
				$c .= "<td class='text-center'>";
				$c .= "<a href=\"javascript:datosProducto($idproducto)\" class='action-btn btn-view' title='Ver'><i class='fas fa-eye'></i></a>";
				$c .= "<a href=\"javascript:vistamodificarProducto($idproducto,'$nombre','$precio','$stock','$tipo')\" class='action-btn btn-edit' title='Modificar'><i class='fas fa-edit'></i></a>";
				$c .= "<a href=\"javascript:eliminarProducto($idproducto,'$nombre')\" class='action-btn btn-delete' title='Eliminar'><i class='fas fa-trash'></i></a>";
				$c .= "</td>";
				$c .= "</tr>";
			}
			$c .= "</tbody></table></div>";			
			$c .= "</div></div><div id='contenidoproducto'></div>";
			return $c;
	    }
		private function agregarcarrito(){
			$idvendedor = $this->param['idvendedor'];
			$idproducto = $this->param['idproducto'];
			$cantidad = $this->param['cantidad'];
			$sql = "insert into temp_venta(idvendedor,idproducto,cantidad) values($idvendedor,$idproducto,$cantidad)";
			mysqli_query($this->conn,$sql);
			return $this->listaTempVenta();			
	    }
		private function realizarVenta(){
			$idvendedor = $this->param['idvendedor'];
			$sql = "call realizar_venta(1,$idvendedor,'contado');";
			mysqli_query($this->conn,$sql);
			return "Venta Realizada";	
	    }
		private function listaTempVenta(){
			$idvendedor = $this->param['idvendedor'];
			
			$c = "<div class='card list-card mb-4'>";
			$c .= "<div class='card-header table-header-purple text-white'><h5 class='mb-0'><i class='fas fa-shopping-cart me-2'></i> Carrito de Venta</h5></div>";
			$c .= "<div class='card-body p-4'>";
			
			$c .= "<div class='table-responsive rounded-3 shadow-sm bg-white'>";
			$c .= "<table class='table table-hover mb-0 align-middle w-100'>";
			$c .= "<thead class='bg-light'>";
			$c .= "<tr>";
			$c .= "<th class='py-3 px-4'><i class='fas fa-box me-2'></i> Producto</th>";
			$c .= "<th class='py-3'><i class='fas fa-tag me-2'></i> Precio</th>";
			$c .= "<th class='py-3'><i class='fas fa-sort-numeric-up me-2'></i> Cantidad</th>";
			$c .= "<th class='py-3'><i class='fas fa-dollar-sign me-2'></i> Total</th>";
			$c .= "</tr>";
			$c .= "</thead>";
			$c .= "<tbody>";
			
			$sql = "select producto.nombre,producto.precio,temp_venta.cantidad from producto,temp_venta where temp_venta.idproducto=producto.idproducto and temp_venta.idvendedor=".$idvendedor.";";
			$resultado=mysqli_query($this->conn,$sql);
			$total = 0;
			while($mostrar=mysqli_fetch_array($resultado)){
				$nombre = $mostrar['nombre'];
				$precio = $mostrar['precio'];
				$cantidad = $mostrar['cantidad'];
				
				$c .= "<tr>";
				$c .= "<td class='px-4 fw-bold'>$nombre</td>";
				$c .= "<td>$precio</td>";
				$c .= "<td>$cantidad</td>";	
				$c .= "<td>".$cantidad*$precio."</td>";
				$c .= "</tr>";
				$total = $total + $cantidad*$precio;
			}
			$c .= "</tbody></table></div>";
			
			$c .= "<div class='mt-4 text-end'>";
			$c .= "<h4 class='fw-bold text-primary'>Total Venta: S/. ".number_format($total, 2)."</h4>";
			$c .= "</div>";
			
			$c .= "</div></div>";			
		    return $c;
	    }
		private function buscarProductoslike(){
			$c = "<div class='table-responsive rounded-3 shadow-sm bg-white mt-3'>";
			$c .= "<table class='table table-hover mb-0 align-middle w-100'>";
			$c .= "<thead class='table-header-purple'>";
			$c .= "<tr>";
			$c .= "<th class='py-3 px-4'><i class='fas fa-box me-2'></i> Nombre</th>";
			$c .= "<th class='py-3'><i class='fas fa-tag me-2'></i> Precio</th>";
			$c .= "<th class='py-3'><i class='fas fa-cubes me-2'></i> Stock</th>";
			$c .= "<th class='py-3'><i class='fas fa-layer-group me-2'></i> Tipo</th>";
			$c .= "<th class='py-3 text-center'>Acción</th>";
			$c .= "</tr>";
			$c .= "</thead>";
			$c .= "<tbody>";
			
			$sql = "select idproducto,nombre,precio,stock,tipo from producto where nombre like '%".$this->param['param_q']."%'";
		    $resultado=mysqli_query($this->conn,$sql);
			while($mostrar=mysqli_fetch_array($resultado)){
				$idproducto = $mostrar['idproducto'];
				$nombre = $mostrar['nombre'];
				$precio = $mostrar['precio'];
				$stock = $mostrar['stock'];
				$tipo = $mostrar['tipo'];
				
				$c .= "<tr>";
				$c .= "<td class='px-4 fw-bold'>$nombre</td>";
				$c .= "<td>$precio</td>";
				$c .= "<td>$stock</td>";
				$c .= "<td>$tipo</td>";
				$c .= "<td class='text-center'><a href=\"javascript:agregarcarrito($idproducto)\" class='btn btn-sm btn-custom text-white'><i class='fas fa-cart-plus me-1'></i> Agregar</a></td>";
				$c .= "</tr>";
			}
			$c .= "</tbody></table></div>";			
			return $c;
	    }
		private function datosProducto(){
			$idproducto = $this->param['idproducto'];	    	
		    $sql = "select idproducto,nombre,precio,stock,tipo from producto where idproducto=$idproducto";
		    $resultado=mysqli_query($this->conn,$sql);
			$c = "<div class='card card-gradient p-4' style='max-width: 600px; margin: 0 auto;'>";
            $c .= "<h3 class='text-center mb-4'><i class='fas fa-box me-2'></i> Datos del Producto</h3>";
            $c .= "<div class='card-body bg-white rounded-3 p-3 text-dark'>";
            $c .= "<table class='table table-bordered align-middle'>";
			while($mostrar=mysqli_fetch_array($resultado)){
				$idproducto = $mostrar['idproducto'];
				$nombre = $mostrar['nombre'];
				$precio = $mostrar['precio'];
				$stock = $mostrar['stock'];
				$tipo = $mostrar['tipo'];
				$c .= "<tr><th class='bg-light' width='30%'>ID Producto:</th><td>$idproducto</td></tr>";			
				$c .= "<tr><th class='bg-light'>Nombre:</th><td>$nombre</td></tr>";
				$c .= "<tr><th class='bg-light'>Precio:</th><td>$precio</td></tr>";
				$c .= "<tr><th class='bg-light'>Stock:</th><td>$stock</td></tr>";
				$c .= "<tr><th class='bg-light'>Tipo:</th><td>$tipo</td></tr>";
				$c .= "<tr><th class='bg-light'>Reporte:</th><td><a href=\"javascript:reporteproducto('$nombre','$precio','$stock','$tipo')\" class='btn btn-sm btn-info text-white'><i class='fas fa-file-pdf me-2'></i> Generar</a></td></tr>";				
			}			
			$c .= "</table>";
            $c .= "<div class='text-center mt-3'><button class='btn btn-secondary' onclick='listarProductos()'><i class='fas fa-arrow-left me-2'></i> Volver</button></div>";
            $c .= "</div></div>";				
		    return $c;
	    }
		private function combo_almacen(){
			$c = "<select name='idalmacen' id='idalmacen'>";
			$sql = "select idalmacen,nombre from almacen order by idalmacen";
			$resultado=mysqli_query($this->conn,$sql);
			while($mostrar=mysqli_fetch_array($resultado)){
				$idalmacen = $mostrar['idalmacen'];
				$nombre = $mostrar['nombre'];				
				$c .= "<option value='$idalmacen'>$nombre</option>";				
			}
			$c .= "</select>";
			return $c;
		}	
		
		private function modificarProducto(){
			$idproducto = $this->param['idproducto'];
			$nombre = $this->param['nombre'];
			$precio = $this->param['precio'];
			$stock = $this->param['stock'];
			$tipo = $this->param['tipo'];			
			$sql = "update producto set nombre='$nombre',precio='$precio',stock='$stock',tipo='$tipo' where idproducto=$idproducto";
			mysqli_query($this->conn,$sql);
	    	return $this->listaProductos();			
	    }
		private function eliminarProducto(){
			$idproducto = $this->param['idproducto'];
			$sql = "delete from producto where idproducto=$idproducto";
			mysqli_query($this->conn,$sql);
			return $this->listaProductos();			
	    }
			
	}
 ?>