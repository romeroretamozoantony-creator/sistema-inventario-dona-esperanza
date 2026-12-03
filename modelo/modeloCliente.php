<?php 
	include_once("conexion.php");

	class Cliente_model extends Conexion{
		private $param = array();
	    public function __construct(){
	    	parent::__construct();			
	    }	

	    public function gestionar($param){
	    	$this->param = $param;
	    	switch ($this->param['param_opcion'])
			{	
				case 'listaClientes':
					echo $this->listaClientes();
					break;
				case 'agregarCliente':
					echo $this->agregarCliente();
					break;
				case 'datosCliente':
					return $this->datosCliente();
					break;
				case 'listaClienteslike':
					echo $this->listaClienteslike();
					break;	
				case 'modificarCliente':
					echo $this->modificarCliente();
					break;	
				case 'eliminarCliente':
					echo $this->eliminarCliente();
					break;	
				
			}
	    }
		private function listaClientes(){
			
			$c = "<div class='card list-card mb-4'>";
			$c .= "<div class='card-body p-4'>";
			
			// Search bar
			$c .= "<div class='mb-4'>";
			$c .= "<input type='text' class='form-control search-input' id='txtbuscarcliente' name='txtbuscarcliente' placeholder='Buscar Cliente' onkeyup=\"checkInput(this);\">";
			$c .= "</div>";

	    	$c .= "<div id='contenidolista' class='table-responsive rounded-3 shadow-sm bg-white'>";
			$c .= "<table class='table table-hover mb-0 align-middle w-100'>";
			$c .= "<thead class='table-header-purple'>";
			$c .= "<tr>";
			$c .= "<th class='py-3 px-4'><i class='fas fa-user me-2'></i> Nombre</th>";
			$c .= "<th class='py-3'><i class='fas fa-id-card me-2'></i> DNI</th>";
			$c .= "<th class='py-3'><i class='fas fa-phone me-2'></i> Teléfono</th>";
			$c .= "<th class='py-3'><i class='fas fa-envelope me-2'></i> Correo</th>";
			$c .= "<th class='py-3'><i class='fas fa-check-circle me-2'></i> Estado</th>";
			$c .= "<th class='py-3 text-center'>Acciones</th>";
			$c .= "</tr>";
			$c .= "</thead>";
			$c .= "<tbody>";
			
			$sql = "select idcliente,nombre,dni,telefono,correo,estado from cliente where estado='A'";
			$resultado=mysqli_query($this->conn,$sql);
			
			while($mostrar=mysqli_fetch_array($resultado)){
				$idcliente = $mostrar['idcliente'];
				$nombre = $mostrar['nombre'];
				$dni = $mostrar['dni'];
				$telefono = $mostrar['telefono'];
				$correo = $mostrar['correo'];
				$estado = $mostrar['estado'];
				
				$estadoBadge = ($estado == 'A') 
					? "<span class='badge status-badge status-active'>Activo</span>" 
					: "<span class='badge status-badge status-inactive'>Inactivo</span>";

				$c .= "<tr>";
				$c .= "<td class='px-4 fw-bold'>$nombre</td>";
				$c .= "<td>$dni</td>";
				$c .= "<td>$telefono</td>";
				$c .= "<td>$correo</td>";
				$c .= "<td>$estadoBadge</td>";
				$c .= "<td class='text-center'>";
				$c .= "<a href=\"javascript:datosCliente($idcliente)\" class='action-btn btn-view' title='Ver'><i class='fas fa-eye'></i></a>";
				$c .= "<a href=\"javascript:vistamodificarCliente($idcliente,'$nombre','$dni','$telefono','$correo')\" class='action-btn btn-edit' title='Modificar'><i class='fas fa-edit'></i></a>";
				$c .= "<a href=\"javascript:eliminarCliente($idcliente,'$nombre')\" class='action-btn btn-delete' title='Eliminar'><i class='fas fa-trash'></i></a>";
				$c .= "</td>";
				$c .= "</tr>";
			}
			$c .= "</tbody></table></div>";			
			$c .= "</div></div><div id='contenidocliente'></div>";			
		    return $c;
	    }
		private function agregarCliente(){
			$nombre = $this->param['nombre'];
			$dni = $this->param['dni'];
			$telefono = $this->param['telefono'];
			$correo = $this->param['correo'];
			$estado = 'A';
			
			$sql = "insert into cliente(nombre,dni,telefono,correo,estado) values('$nombre','$dni','$telefono','$correo','$estado')";
			mysqli_query($this->conn,$sql);
			return $this->listaClientes();
			
	    }
		private function listaClienteslike(){
			$c = "<div class='card list-card mb-4'>";
			$c .= "<div class='card-body p-4'>";
			
			// Search bar
			$c .= "<div class='mb-4'>";
			$c .= "<input type='text' class='form-control search-input' id='txtbuscarcliente' name='txtbuscarcliente' placeholder='Buscar Cliente' onkeyup=\"checkInput(this);\">";
			$c .= "</div>";

			$c .= "<div id='contenidolista' class='table-responsive rounded-3 shadow-sm bg-white'>";
			$c .= "<table class='table table-hover mb-0 align-middle w-100'>";
			$c .= "<thead class='table-header-purple'>";
			$c .= "<tr>";
			$c .= "<th class='py-3 px-4'><i class='fas fa-user me-2'></i> Nombre</th>";
			$c .= "<th class='py-3'><i class='fas fa-id-card me-2'></i> DNI</th>";
			$c .= "<th class='py-3'><i class='fas fa-phone me-2'></i> Teléfono</th>";
			$c .= "<th class='py-3'><i class='fas fa-envelope me-2'></i> Correo</th>";
			$c .= "<th class='py-3'><i class='fas fa-check-circle me-2'></i> Estado</th>";
			$c .= "<th class='py-3 text-center'>Acciones</th>";
			$c .= "</tr>";
			$c .= "</thead>";
			$c .= "<tbody>";
			
			$sql = "select idcliente,nombre,dni,telefono,correo,estado from cliente where estado='A' and nombre like '%".$this->param['param_q']."%'";
		    $resultado=mysqli_query($this->conn,$sql);
			while($mostrar=mysqli_fetch_array($resultado)){
				$idcliente = $mostrar['idcliente'];
				$nombre = $mostrar['nombre'];
				$dni = $mostrar['dni'];
				$telefono = $mostrar['telefono'];
				$correo = $mostrar['correo'];
				$estado = $mostrar['estado'];
				
				$estadoBadge = ($estado == 'A') 
					? "<span class='badge status-badge status-active'>Activo</span>" 
					: "<span class='badge status-badge status-inactive'>Inactivo</span>";
				
				$c .= "<tr>";
				$c .= "<td class='px-4 fw-bold'>$nombre</td>";
				$c .= "<td>$dni</td>";
				$c .= "<td>$telefono</td>";
				$c .= "<td>$correo</td>";
				$c .= "<td>$estadoBadge</td>";
				$c .= "<td class='text-center'>";
				$c .= "<a href=\"javascript:datosCliente($idcliente)\" class='action-btn btn-view' title='Ver'><i class='fas fa-eye'></i></a>";
				$c .= "<a href=\"javascript:vistamodificarCliente($idcliente,'$nombre','$dni','$telefono','$correo')\" class='action-btn btn-edit' title='Modificar'><i class='fas fa-edit'></i></a>";
				$c .= "<a href=\"javascript:eliminarCliente($idcliente,'$nombre')\" class='action-btn btn-delete' title='Eliminar'><i class='fas fa-trash'></i></a>";
				$c .= "</td>";
				$c .= "</tr>";
			}
			$c .= "</tbody></table></div>";			
			$c .= "</div></div><div id='contenidocliente'></div>";
			return $c;
	    }
		private function datosCliente(){
			$idcliente = $this->param['idcliente'];
	    	$c = "<div class='card card-gradient p-4' style='max-width: 600px; margin: 0 auto;'>";
            $c .= "<h3 class='text-center mb-4'><i class='fas fa-user me-2'></i> Datos del Cliente</h3>";
            $c .= "<div class='card-body bg-white rounded-3 p-3 text-dark'>";
            $c .= "<table class='table table-bordered align-middle'>";
		    $sql = "select idcliente,nombre,dni,telefono,correo,estado from cliente where idcliente=$idcliente";
		    $resultado=mysqli_query($this->conn,$sql);
			while($mostrar=mysqli_fetch_array($resultado)){
				$idcliente = $mostrar['idcliente'];
				$nombre = $mostrar['nombre'];
				$dni = $mostrar['dni'];
				$telefono = $mostrar['telefono'];
				$correo = $mostrar['correo'];
				$estado = $mostrar['estado'];
				$c .= "<tr><th class='bg-light' width='30%'>ID Cliente:</th><td>$idcliente</td></tr>";			
				$c .= "<tr><th class='bg-light'>Nombre:</th><td>$nombre</td></tr>";
				$c .= "<tr><th class='bg-light'>DNI:</th><td>$dni</td></tr>";
				$c .= "<tr><th class='bg-light'>Teléfono:</th><td>$telefono</td></tr>";
				$c .= "<tr><th class='bg-light'>Correo:</th><td>$correo</td></tr>";
				$c .= "<tr><th class='bg-light'>Estado:</th><td>$estado</td></tr>";
			}			
			$c .= "</table>";
            $c .= "<div class='text-center mt-3'><button class='btn btn-secondary' onclick='listarClientes()'><i class='fas fa-arrow-left me-2'></i> Volver</button></div>";
            $c .= "</div></div>";				
		    return $c;
	    }
		
		private function modificarCliente(){
			$idcliente = $this->param['idcliente'];
			$nombre = $this->param['nombre'];
			$dni = $this->param['dni'];
			$telefono = $this->param['telefono'];
			$correo = $this->param['correo'];
			$estado = 'A';
			$sql = "update cliente set nombre='$nombre',dni='$dni',telefono='$telefono',correo='$correo' where idcliente=$idcliente";
			mysqli_query($this->conn,$sql);
	    	return $this->listaClientes();			
	    }
		private function eliminarCliente(){
			$idcliente = $this->param['idcliente'];
			$sql = "update cliente set estado ='I' where idcliente=$idcliente";
			mysqli_query($this->conn,$sql);
			return $this->listaClientes();			
	    }			    
	}
 ?>