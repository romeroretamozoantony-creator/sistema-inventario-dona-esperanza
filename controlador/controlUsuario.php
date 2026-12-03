<?php
	include_once '../modelo/modeloUsuario.php';
	if(isset($_POST['usuario'])){
		if(isset($_POST['clave'])){
			$Usuario = new Usuario_modelo();
			$Usuario->gestionar($_POST['usuario'],$_POST['clave']);
		}		
	}
?>