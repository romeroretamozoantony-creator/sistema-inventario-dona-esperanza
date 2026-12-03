<?php 
	//session_start();  
	include_once '../modelo/modeloAlmacen.php';

	$param = array();
	if(isset($_POST['idalmacen']))
	{
		$param['idalmacen'] = $_POST['idalmacen'];
	}
	if(isset($_POST['nombre']))
	{
		$param['nombre'] = $_POST['nombre'];
	}
	if(isset($_POST['direccion']))
	{
		$param['direccion'] = $_POST['direccion'];
	}
	if(isset($_POST['area']))
	{
		$param['area'] = $_POST['area'];
	}	
	
	$param['param_opcion'] = $_POST['param_opcion'];
	$Almacen = new Almacen_model();
	echo $Almacen->gestionar($param);
?>