<?php 
	include_once("conexion.php");

	class Vendedor_model extends Conexion{
		private $param = array();
	    public function __construct(){
	    	parent::__construct();			
	    }	

	    public function gestionar($param){
	    	$this->param = $param;
	    	switch ($this->param['param_opcion'])
			{	
				case 'listaVendedores':
					echo $this->listaVendedores();
					break;
				case 'agregarVendedor':
					echo $this->agregarVendedor();
					break;
				case 'datosVendedor':
					return $this->datosVendedor();
					break;
				case 'listaVendedoreslike':
					echo $this->listaVendedoreslike();
					break;	
				case 'modificarVendedor':
					echo $this->modificarVendedor();
					break;	
				case 'eliminarVendedor':
					echo $this->eliminarVendedor();
					break;	
				
			}
	    }
		private function listaVendedores(){
			$c = "<div class='card list-card mb-4'>";
			$c .= "<div class='card-body p-4'>";
			
			// Search bar
			$c .= "<div class='mb-4'>";
			$c .= "<input type='text' class='form-control search-input' id='txtbuscarvendedor' name='txtbuscarvendedor' placeholder='Buscar Vendedor' onkeyup=\"checkInput(this);\">";
			$c .= "</div>";

			$c .= "<div id='contenidolista' class='table-responsive rounded-3 shadow-sm bg-white'>";
			$c .= "<table class='table table-hover mb-0 align-middle w-100'>";
			$c .= "<thead class='table-header-purple'>";
			$c .= "<tr>";
			$c .= "<th class='py-3 px-4'><i class='fas fa-user-tie me-2'></i> Nombre</th>";
			$c .= "<th class='py-3'><i class='fas fa-user me-2'></i> Usuario</th>";
			$c .= "<th class='py-3'><i class='fas fa-venus-mars me-2'></i> Género</th>";
			$c .= "<th class='py-3 text-center'>Acciones</th>";
			$c .= "</tr>";
			$c .= "</thead>";
			$c .= "<tbody>";
			
			$sql = "select idvendedor,nombre,usuario,clave,genero from vendedor";
			$resultado=mysqli_query($this->conn,$sql);
			
			while($mostrar=mysqli_fetch_array($resultado)){
				$idvendedor = $mostrar['idvendedor'];
				$nombre = $mostrar['nombre'];
				$usuario = $mostrar['usuario'];
				$clave = $mostrar['clave'];
				$genero = $mostrar['genero'];
				
				$c .= "<tr>";
				$c .= "<td class='px-4 fw-bold'>$nombre</td>";
				$c .= "<td>$usuario</td>";
				$c .= "<td>$genero</td>";
				$c .= "<td class='text-center'>";
				$c .= "<a href=\"javascript:datosVendedor($idvendedor)\" class='action-btn btn-view' title='Ver'><i class='fas fa-eye'></i></a>";
				$c .= "<a href=\"javascript:vistamodificarVendedor($idvendedor,'$nombre','$usuario','$clave','$genero')\" class='action-btn btn-edit' title='Modificar'><i class='fas fa-edit'></i></a>";
				$c .= "<a href=\"javascript:eliminarVendedor($idvendedor,'$nombre')\" class='action-btn btn-delete' title='Eliminar'><i class='fas fa-trash'></i></a>";
				$c .= "</td>";
				$c .= "</tr>";
			}
			$c .= "</tbody></table></div>";			
			$c .= "</div></div><div id='contenidovendedor'></div>";			
		    return $c;
	    }
		private function agregarVendedor(){
			$nombre = $this->param['nombre'];
			$usuario = $this->param['usuario'];
			$clave = $this->param['clave'];
			$genero = $this->param['genero'];
			
			
			$sql = "insert into vendedor(nombre,usuario,clave,genero) values('$nombre','$usuario',md5('$clave'),'$genero')";
			mysqli_query($this->conn,$sql);
			return $this->listaVendedores();
			
	    }
		private function listaVendedoreslike(){
			$c = "<div class='card list-card mb-4'>";
			$c .= "<div class='card-body p-4'>";
			
			// Search bar
			$c .= "<div class='mb-4'>";
			$c .= "<input type='text' class='form-control search-input' id='txtbuscarvendedor' name='txtbuscarvendedor' placeholder='Buscar Vendedor' onkeyup=\"checkInput(this);\">";
			$c .= "</div>";

			$c .= "<div id='contenidolista' class='table-responsive rounded-3 shadow-sm bg-white'>";
			$c .= "<table class='table table-hover mb-0 align-middle w-100'>";
			$c .= "<thead class='table-header-purple'>";
			$c .= "<tr>";
			$c .= "<th class='py-3 px-4'><i class='fas fa-user-tie me-2'></i> Nombre</th>";
			$c .= "<th class='py-3'><i class='fas fa-user me-2'></i> Usuario</th>";
			$c .= "<th class='py-3'><i class='fas fa-venus-mars me-2'></i> Género</th>";
			$c .= "<th class='py-3 text-center'>Acciones</th>";
			$c .= "</tr>";
			$c .= "</thead>";
			$c .= "<tbody>";
			
			$sql = "select idvendedor,nombre,usuario,clave,genero from vendedor where nombre like '%".$this->param['param_q']."%'";
		    $resultado=mysqli_query($this->conn,$sql);
			while($mostrar=mysqli_fetch_array($resultado)){
				$idvendedor = $mostrar['idvendedor'];
				$nombre = $mostrar['nombre'];
				$usuario = $mostrar['usuario'];
				$clave = $mostrar['clave'];
				$genero = $mostrar['genero'];
				
				$c .= "<tr>";
				$c .= "<td class='px-4 fw-bold'>$nombre</td>";
				$c .= "<td>$usuario</td>";
				$c .= "<td>$genero</td>";
				$c .= "<td class='text-center'>";
				$c .= "<a href=\"javascript:datosVendedor($idvendedor)\" class='action-btn btn-view' title='Ver'><i class='fas fa-eye'></i></a>";
				$c .= "<a href=\"javascript:vistamodificarVendedor($idvendedor,'$nombre','$usuario','$clave','$genero')\" class='action-btn btn-edit' title='Modificar'><i class='fas fa-edit'></i></a>";
				$c .= "<a href=\"javascript:eliminarVendedor($idvendedor,'$nombre')\" class='action-btn btn-delete' title='Eliminar'><i class='fas fa-trash'></i></a>";
				$c .= "</td>";
				$c .= "</tr>";
			}
			$c .= "</tbody></table></div>";			
			$c .= "</div></div><div id='contenidovendedor'></div>";
			return $c;
	    }
		private function datosVendedor(){
			$idvendedor = $this->param['idvendedor'];
	    	$c = "<div class='card card-gradient p-4' style='max-width: 600px; margin: 0 auto;'>";
            $c .= "<h3 class='text-center mb-4'><i class='fas fa-user-tie me-2'></i> Datos del Vendedor</h3>";
            $c .= "<div class='card-body bg-white rounded-3 p-3 text-dark'>";
            $c .= "<table class='table table-bordered align-middle'>";
		    $sql = "select idvendedor,nombre,usuario,clave,genero from vendedor where idvendedor=$idvendedor";
		    $resultado=mysqli_query($this->conn,$sql);
			while($mostrar=mysqli_fetch_array($resultado)){
				$idvendedor = $mostrar['idvendedor'];
				$nombre = $mostrar['nombre'];
				$usuario = $mostrar['usuario'];
				$clave = $mostrar['clave'];
				$genero = $mostrar['genero'];
				$c .= "<tr><th class='bg-light' width='30%'>ID Vendedor:</th><td>$idvendedor</td></tr>";			
				$c .= "<tr><th class='bg-light'>Nombre:</th><td>$nombre</td></tr>";
				$c .= "<tr><th class='bg-light'>Usuario:</th><td>$usuario</td></tr>";
				$c .= "<tr><th class='bg-light'>Género:</th><td>$genero</td></tr>";
			}			
			$c .= "</table>";
            $c .= "<div class='text-center mt-3'><button class='btn btn-secondary' onclick='listarVendedores()'><i class='fas fa-arrow-left me-2'></i> Volver</button></div>";
            $c .= "</div></div>";				
		    return $c;
	    }
		
		private function modificarVendedor(){
			$idvendedor = $this->param['idvendedor'];
			$nombre = $this->param['nombre'];
			$usuario = $this->param['usuario'];
			$clave = $this->param['clave'];
			$genero = $this->param['genero'];
			
			$sql = "update vendedor set nombre='$nombre',usuario='$usuario',clave='$clave',genero='$genero' where idvendedor=$idvendedor";
			mysqli_query($this->conn,$sql);
	    	return $this->listaVendedores();			
	    }
		private function eliminarVendedor(){
			$idvendedor = $this->param['idvendedor'];
			$sql = "delete from vendedor where idvendedor=$idvendedor";
			mysqli_query($this->conn,$sql);
			return $this->listaVendedores();			
	    }			    
	}
 ?>