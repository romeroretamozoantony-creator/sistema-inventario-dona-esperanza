<?php 
	//session_start();  
	include_once '../modelo/modeloCliente.php';

	$param = array();
	if(isset($_POST['idcliente']))
	{
		$param['idcliente'] = $_POST['idcliente'];
	}
	if(isset($_POST['nombre']))
	{
		$param['nombre'] = $_POST['nombre'];
	}
	if(isset($_POST['dni']))
	{
		$param['dni'] = $_POST['dni'];
	}
	if(isset($_POST['telefono']))
	{
		$param['telefono'] = $_POST['telefono'];
	}
	if(isset($_POST['correo']))
	{
		$param['correo'] = $_POST['correo'];
	}
	/*if(isset($_POST['param_idpaciente']))
	{
		$param['param_idpaciente'] = $_POST['param_idpaciente'];
	}
	if(isset($_POST['param_apellidos']))
	{
		$param['param_apellidos'] = $_POST['param_apellidos'];
	}
	if(isset($_POST['param_nombres']))
	{
		$param['param_nombres'] = $_POST['param_nombres'];
	}
	if(isset($_POST['param_dni']))
	{
		$param['param_dni'] = $_POST['param_dni'];
	}
	if(isset($_POST['param_usuario']))
	{
		$param['param_usuario'] = $_POST['param_usuario'];
	}
	if(isset($_POST['param_lista']))
	{
		$param['param_lista'] = $_POST['param_lista'];
	}
	*/
	
	$param['param_opcion'] = $_POST['param_opcion'];
	$Cliente = new Cliente_model();
	echo $Cliente->gestionar($param);
?>