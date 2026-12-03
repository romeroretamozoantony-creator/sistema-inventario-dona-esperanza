<?php 
	include_once("conexion.php");

	class Almacen_model extends Conexion{
		private $param = array();
	    public function __construct(){
	    	parent::__construct();			
	    }	

	    public function gestionar($param){
	    	$this->param = $param;
	    	switch ($this->param['param_opcion'])
			{	
				case 'listaAlmacenes':
					echo $this->listaAlmacenes();
					break;
				case 'agregarAlmacen':
					echo $this->agregarAlmacen();
					break;
				case 'datosAlmacen':
					return $this->datosAlmacen();
					break;
				case 'listaAlmaceneslike':
					echo $this->listaAlmaceneslike();
					break;	
				case 'modificarAlmacen':
					echo $this->modificarAlmacen();
					break;	
				case 'eliminarAlmacen':
					echo $this->eliminarAlmacen();
					break;	
					
				
			}
	    }
		private function listaAlmacenes(){
			$c = "<div class='card list-card mb-4'>";
			$c .= "<div class='card-body p-4'>";
			
			// Search bar
			$c .= "<div class='mb-4'>";
			$c .= "<input type='text' class='form-control search-input' id='txtbuscaralmacen' name='txtbuscaralmacen' placeholder='Buscar Almacén' onkeyup=\"checkInput(this);\">";
			$c .= "</div>";

			$c .= "<div id='contenidolista' class='table-responsive rounded-3 shadow-sm bg-white'>";
			$c .= "<table class='table table-hover mb-0 align-middle w-100'>";
			$c .= "<thead class='table-header-purple'>";
			$c .= "<tr>";
			$c .= "<th class='py-3 px-4'><i class='fas fa-warehouse me-2'></i> Nombre</th>";
			$c .= "<th class='py-3'><i class='fas fa-map-marker-alt me-2'></i> Dirección</th>";
			$c .= "<th class='py-3'><i class='fas fa-ruler-combined me-2'></i> Área</th>";
			$c .= "<th class='py-3 text-center'>Acciones</th>";
			$c .= "</tr>";
			$c .= "</thead>";
			$c .= "<tbody>";
			
			$sql = "select idalmacen,nombre,direccion,area from almacen";
			$resultado=mysqli_query($this->conn,$sql);
			
			while($mostrar=mysqli_fetch_array($resultado)){
				$idalmacen = $mostrar['idalmacen'];
				$nombre = $mostrar['nombre'];
				$direccion = $mostrar['direccion'];
				$area = $mostrar['area'];
				
				$c .= "<tr>";
				$c .= "<td class='px-4 fw-bold'>$nombre</td>";
				$c .= "<td>$direccion</td>";
				$c .= "<td>$area</td>";
				$c .= "<td class='text-center'>";
				$c .= "<a href=\"javascript:datosAlmacen($idalmacen)\" class='action-btn btn-view' title='Ver'><i class='fas fa-eye'></i></a>";
				$c .= "<a href=\"javascript:vistamodificarAlmacen($idalmacen,'$nombre','$direccion','$area')\" class='action-btn btn-edit' title='Modificar'><i class='fas fa-edit'></i></a>";
				$c .= "<a href=\"javascript:eliminarAlmacen($idalmacen,'$nombre')\" class='action-btn btn-delete' title='Eliminar'><i class='fas fa-trash'></i></a>";
				$c .= "</td>";
				$c .= "</tr>";
			}
			$c .= "</tbody></table></div>";			
			$c .= "</div></div><div id='contenidoalmacen'></div>";			
		    return $c;
	    }
		private function agregarAlmacen(){
			$nombre = $this->param['nombre'];
			$direccion = $this->param['direccion'];
			$area = $this->param['area'];
			
			$sql = "insert into almacen(nombre,direccion,area) values('$nombre','$direccion','$area')";
			mysqli_query($this->conn,$sql);
			return $this->listaAlmacenes();
			
	    }
		private function listaAlmaceneslike(){
			$c = "<div class='card list-card mb-4'>";
			$c .= "<div class='card-body p-4'>";
			
			// Search bar
			$c .= "<div class='mb-4'>";
			$c .= "<input type='text' class='form-control search-input' id='txtbuscaralmacen' name='txtbuscaralmacen' placeholder='Buscar Almacén' onkeyup=\"checkInput(this);\">";
			$c .= "</div>";

			$c .= "<div id='contenidolista' class='table-responsive rounded-3 shadow-sm bg-white'>";
			$c .= "<table class='table table-hover mb-0 align-middle w-100'>";
			$c .= "<thead class='table-header-purple'>";
			$c .= "<tr>";
			$c .= "<th class='py-3 px-4'><i class='fas fa-warehouse me-2'></i> Nombre</th>";
			$c .= "<th class='py-3'><i class='fas fa-map-marker-alt me-2'></i> Dirección</th>";
			$c .= "<th class='py-3'><i class='fas fa-ruler-combined me-2'></i> Área</th>";
			$c .= "<th class='py-3 text-center'>Acciones</th>";
			$c .= "</tr>";
			$c .= "</thead>";
			$c .= "<tbody>";
			
			$sql = "select idalmacen,nombre,direccion,area from almacen where nombre like '%".$this->param['param_q']."%'";
		    $resultado=mysqli_query($this->conn,$sql);
			while($mostrar=mysqli_fetch_array($resultado)){
				$idalmacen = $mostrar['idalmacen'];
				$nombre = $mostrar['nombre'];
				$direccion = $mostrar['direccion'];
				$area = $mostrar['area'];
				
				$c .= "<tr>";
				$c .= "<td class='px-4 fw-bold'>$nombre</td>";
				$c .= "<td>$direccion</td>";
				$c .= "<td>$area</td>";
				$c .= "<td class='text-center'>";
				$c .= "<a href=\"javascript:datosAlmacen($idalmacen)\" class='action-btn btn-view' title='Ver'><i class='fas fa-eye'></i></a>";
				$c .= "<a href=\"javascript:vistamodificarAlmacen($idalmacen,'$nombre','$direccion','$area')\" class='action-btn btn-edit' title='Modificar'><i class='fas fa-edit'></i></a>";
				$c .= "<a href=\"javascript:eliminarAlmacen($idalmacen,'$nombre')\" class='action-btn btn-delete' title='Eliminar'><i class='fas fa-trash'></i></a>";
				$c .= "</td>";
				$c .= "</tr>";
			}
			$c .= "</tbody></table></div>";			
			$c .= "</div></div><div id='contenidoalmacen'></div>";
			return $c;
	    }
		
		private function datosAlmacen(){
			$idalmacen = $this->param['idalmacen'];
			$c = "<div class='card card-gradient p-4' style='max-width: 600px; margin: 0 auto;'>";
			$c .= "<h3 class='text-center mb-4'><i class='fas fa-warehouse me-2'></i> Datos del Almacén</h3>";
			$c .= "<div class='card-body bg-white rounded-3 p-3 text-dark'>";
			$c .= "<table class='table table-bordered align-middle'>";
			$sql = "select idalmacen,nombre,direccion,area from almacen where idalmacen=$idalmacen";
			$resultado=mysqli_query($this->conn,$sql);
			while($mostrar=mysqli_fetch_array($resultado)){
				$idalmacen = $mostrar['idalmacen'];
				$nombre = $mostrar['nombre'];
				$direccion = $mostrar['direccion'];
				$area = $mostrar['area'];
				$c .= "<tr><th class='bg-light' width='30%'>ID Almacén:</th><td>$idalmacen</td></tr>";			
				$c .= "<tr><th class='bg-light'>Nombre:</th><td>$nombre</td></tr>";
				$c .= "<tr><th class='bg-light'>Dirección:</th><td>$direccion</td></tr>";
				$c .= "<tr><th class='bg-light'>Área:</th><td>$area</td></tr>";				
			}			
			$c .= "</table>";
			$c .= "<div class='text-center mt-3'><button class='btn btn-secondary' onclick='listarAlmacenes()'><i class='fas fa-arrow-left me-2'></i> Volver</button></div>";
			$c .= "</div></div>";				
			return $c;
		}
		
		private function modificarAlmacen(){
			$idalmacen = $this->param['idalmacen'];
			$nombre = $this->param['nombre'];
			$direccion = $this->param['direccion'];
			$area = $this->param['area'];			
			$sql = "update almacen set nombre='$nombre',direccion='$direccion',area='$area' where idalmacen=$idalmacen";
			mysqli_query($this->conn,$sql);
	    	return $this->listaAlmacenes();			
	    }
		private function eliminarAlmacen(){
			$idalmacen = $this->param['idalmacen'];
			$sql = "delete from almacen where idalmacen=$idalmacen";
			mysqli_query($this->conn,$sql);
			return $this->listaAlmacenes();			
	    }			    
	}
 ?>