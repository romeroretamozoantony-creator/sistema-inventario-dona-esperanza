<?php 
	//session_start();  
	include_once '../modelo/modeloProducto.php';

	$param = array();
	if(isset($_POST['idproducto']))
	{
		$param['idproducto'] = $_POST['idproducto'];
	}
	if(isset($_POST['nombre']))
	{
		$param['nombre'] = $_POST['nombre'];
	}
	if(isset($_POST['precio']))
	{
		$param['precio'] = $_POST['precio'];
	}
	if(isset($_POST['stock']))
	{
		$param['stock'] = $_POST['stock'];
	}
	if(isset($_POST['tipo']))
	{
		$param['tipo'] = $_POST['tipo'];
	}
	if(isset($_POST['idalmacen']))
	{
		$param['idalmacen'] = $_POST['idalmacen'];
	}
	if(isset($_POST['param_q']))
	{
		$param['param_q'] = $_POST['param_q'];
	}
	if(isset($_POST['cantidad']))
	{
		$param['cantidad'] = $_POST['cantidad'];
	}
	if(isset($_POST['idvendedor']))
	{
		$param['idvendedor'] = $_POST['idvendedor'];
	}	
	if(isset($_POST['idventa']))
	{
		$param['idventa'] = $_POST['idventa'];
	}	
	$param['param_opcion'] = $_POST['param_opcion'];
	$Producto = new Producto_model();
	echo $Producto->gestionar($param);
?>