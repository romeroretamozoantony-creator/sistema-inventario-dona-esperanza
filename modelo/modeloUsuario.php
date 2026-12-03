<?php
	session_start();
	include_once("conexion.php");
	class Usuario_modelo extends Conexion{
		public function __construct(){
	    	parent::__construct();			
	    }
		public function gestionar($usuario,$clave){
			//deberia validar en una base de datos 
			$sql = "select * from vendedor where usuario='$usuario' and clave=md5('$clave')";
			$resultado=mysqli_query($this->conn,$sql);
			$existe = false;
			$idvendedor = 0;
			while($mostrar=mysqli_fetch_array($resultado)){
				$idvendedor = $mostrar['idvendedor'];				
				$existe = true;
				break;
			}
			if($existe){
				$_SESSION["misesion"] = $idvendedor;
				echo "OK";
			}else{
				echo "<script>alert(".$sql."); window.location='../index.html'</script>";
			}
		}
	}
?>