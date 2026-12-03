<?php 
	//session_start();  
	include_once '../modelo/modeloVendedor.php';

	$param = array();
	if(isset($_POST['idvendedor']))
	{
		$param['idvendedor'] = $_POST['idvendedor'];
	}
	if(isset($_POST['nombre']))
	{
		$param['nombre'] = $_POST['nombre'];
	}
	if(isset($_POST['usuario']))
	{
		$param['usuario'] = $_POST['usuario'];
	}
	if(isset($_POST['clave']))
	{
		$param['clave'] = $_POST['clave'];
	}
	if(isset($_POST['genero']))
	{
		$param['genero'] = $_POST['genero'];
	}	
	
	$param['param_opcion'] = $_POST['param_opcion'];
	$Vendedor = new Vendedor_model();
	echo $Vendedor->gestionar($param);
?>