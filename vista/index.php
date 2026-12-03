 <?php
	session_start();
	if (isset($_SESSION["misesion"])){
?>
<!doctype html>
<html lang="en">
<head>
    <title>Sistema 8 MVC</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/micss.css?v=<?php echo time(); ?>" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <form method="post" name="postForm" id="wrapper">
    <!-- Layout using Table to preserve "logic" -->
    <table class="w-100" style="min-height: 100vh; border-collapse: separate; border-spacing: 0; background-color: white;">
        <thead>
            <!-- Header Top Yellow Bar -->
            <tr style="height: 50px;">
                <td colspan="2" class="bg-gradient-yellow"></td>
            </tr>
            <!-- Header Title Purple Bar -->
            <tr style="height: 60px;">
                <td colspan="2" class="px-4 align-middle bg-gradient-purple text-white">
                    <h4 class="m-0"><i class="fas fa-store me-2"></i> Sistema Mantenedor</h4>
                </td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <!-- Sidebar Cell -->
                <td id="sidebar-cell" class="align-top p-3" style="width: 280px; background-color: white;">
                     <div class="d-flex flex-column p-3 text-white h-100 rounded-3 shadow-sm bg-gradient-purple">
                        
                        <div class="list-group list-group-flush">
                             <!-- Inicio -->
                            <div class="list-group-item bg-transparent border-0 p-0 mb-2">
                                <a href="javascript:inicio()" class="d-block text-white text-decoration-none p-2 rounded hover-effect fw-bold">
                                    <i class="fas fa-home me-2"></i> Inicio
                                </a>
                            </div>

                            <!-- Accordion for Menu Items -->
                            <div class="accordion accordion-flush" id="accordionSidebar">
                                
                                <!-- Cliente -->
                                <div class="accordion-item bg-transparent border-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed bg-transparent text-white shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCliente">
                                            <i class="fas fa-users me-2"></i> Cliente
                                        </button>
                                    </h2>
                                    <div id="collapseCliente" class="accordion-collapse collapse" data-bs-parent="#accordionSidebar">
                                        <div class="accordion-body bg-white rounded text-dark p-2 mx-2">
                                            <a href="javascript:vistaagregarCliente()" class="d-block text-decoration-none text-dark p-1 hover-light"><i class="fas fa-plus me-2"></i> Agregar Cliente</a>
                                            <a href="javascript:listarClientes()" class="d-block text-decoration-none text-dark p-1 hover-light"><i class="fas fa-list me-2"></i> Lista Clientes</a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Vendedor -->
                                <div class="accordion-item bg-transparent border-0">
                                     <h2 class="accordion-header">
                                        <button class="accordion-button collapsed bg-transparent text-white shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseVendedor">
                                            <i class="fas fa-user-tie me-2"></i> Vendedor
                                        </button>
                                    </h2>
                                    <div id="collapseVendedor" class="accordion-collapse collapse" data-bs-parent="#accordionSidebar">
                                        <div class="accordion-body bg-white rounded text-dark p-2 mx-2">
                                            <a href="javascript:vistaagregarVendedor()" class="d-block text-decoration-none text-dark p-1 hover-light"><i class="fas fa-plus me-2"></i> Agregar Vendedor</a>
                                            <a href="javascript:listarVendedores()" class="d-block text-decoration-none text-dark p-1 hover-light"><i class="fas fa-list me-2"></i> Lista Vendedores</a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Producto -->
                                <div class="accordion-item bg-transparent border-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed bg-transparent text-white shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseProducto">
                                            <i class="fas fa-box me-2"></i> Producto
                                        </button>
                                    </h2>
                                    <div id="collapseProducto" class="accordion-collapse collapse" data-bs-parent="#accordionSidebar">
                                        <div class="accordion-body bg-white rounded text-dark p-2 mx-2">
                                            <a href="javascript:vistaagregarProducto()" class="d-block text-decoration-none text-dark p-1 hover-light"><i class="fas fa-plus me-2"></i> Agregar Producto</a>
                                            <a href="javascript:listarProductos()" class="d-block text-decoration-none text-dark p-1 hover-light"><i class="fas fa-list me-2"></i> Lista Productos</a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Almacen -->
                                <div class="accordion-item bg-transparent border-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed bg-transparent text-white shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAlmacen">
                                            <i class="fas fa-warehouse me-2"></i> Almacen
                                        </button>
                                    </h2>
                                    <div id="collapseAlmacen" class="accordion-collapse collapse" data-bs-parent="#accordionSidebar">
                                        <div class="accordion-body bg-white rounded text-dark p-2 mx-2">
                                            <a href="javascript:vistaagregarAlmacen()" class="d-block text-decoration-none text-dark p-1 hover-light"><i class="fas fa-plus me-2"></i> Agregar Almacen</a>
                                            <a href="javascript:listarAlmacenes()" class="d-block text-decoration-none text-dark p-1 hover-light"><i class="fas fa-list me-2"></i> Lista Almacenes</a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Venta -->
                                <div class="accordion-item bg-transparent border-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed bg-transparent text-white shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseVenta">
                                            <i class="fas fa-shopping-cart me-2"></i> Venta
                                        </button>
                                    </h2>
                                    <div id="collapseVenta" class="accordion-collapse collapse" data-bs-parent="#accordionSidebar">
                                        <div class="accordion-body bg-white rounded text-dark p-2 mx-2">
                                            <a href="javascript:vistaagregarVenta()" class="d-block text-decoration-none text-dark p-1 hover-light"><i class="fas fa-plus me-2"></i> Agregar Venta</a>
                                            <a href="javascript:listarVentas()" class="d-block text-decoration-none text-dark p-1 hover-light"><i class="fas fa-list me-2"></i> Lista Ventas</a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Salir -->
                                 <div class="list-group-item mt-3 bg-transparent border-0">
                                    <a href="javascript:salir()" class="d-block text-white text-decoration-none p-2 rounded hover-effect fw-bold">
                                         <i class="fas fa-sign-out-alt me-2"></i> Salir
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                </td>
                
                <!-- Content Cell -->
                <td id="content-cell" class="align-top p-3 bg-white">
                    <div class="d-flex flex-column h-100">
                        <div id="contenido" class="flex-grow-1 p-5 rounded-4 shadow-sm" style="background-color: #fff9c4;"> <!-- Light yellow background -->
                            <!-- AJAX Content Loaded Here -->
                        </div>
                    </div>
                </td>
            </tr>
            <!-- Footer Yellow Bar -->
             <tr style="height: 80px;">
                 <td colspan="2" class="bg-gradient-yellow"></td>
             </tr>
              <!-- Footer Purple Bar -->
              <tr style="height: 40px;">
                 <td colspan="2" class="text-center text-white align-middle bg-gradient-purple">
                     <small>&copy; 2025 - Todos los derechos reservados</small>
                 </td>
             </tr>
        </tbody>
    </table>
    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/mijs.js"></script>
  </form>
</body>
</html>
<script>
$( "#contenido" ).load( "contenidoinicio.php", function( response, status, xhr ) {
  if ( status == "error" ) {
    var msg = "Hubo error: ";
    $( "#contenido" ).html( msg + xhr.status + " " + xhr.statusText );
  }
});
function inicio(){
	 window.location= 'index.php';
 }
 function salir(){
	 $.ajax({
		url:   '../controlador/salir.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Saliendo, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				window.location= '../index.html'
				//$("#contenido").html(response);
		}
	 });
 }
 //  ------- CLIENTE
 function listarClientes(){
	 $.ajax({
		data:  {param_opcion:'listaClientes'}, //datos que se envian a traves de ajax
		url:   '../controlador/controlCliente.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function vistaagregarCliente(){
	 $.ajax({		 
		url:   '../vista/agregarcliente.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function vistamodificarCliente(idcliente,nombre,dni,telefono,correo){
	 $.ajax({
		data:  {
		idcliente:idcliente,
		nombre:nombre,
		dni:dni,
		telefono:telefono,
		correo:correo
		},		 
		url:   '../vista/modificarcliente.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function modificarCliente(){
	 var idcliente = $( "#idcliente" ).val();
	 var nombre = $( "#txtnombre" ).val();
	 var dni = $( "#txtdni" ).val();
	 var telefono = $( "#txttelefono" ).val();
	 var correo = $( "#txtcorreo" ).val();
	 if (nombre.length==0){
		 alert('Error en el ingreso de nombre');
		 return;
	 }
	 if (dni.length!=8){
		 alert('Error en el ingreso de dni');
		 return;
	 }
	 if (telefono.length==0){
		 alert('Error en el ingreso de telefono');
		 return;
	 }
	if (correo.length==0){
		 alert('Error en el ingreso de correo');
		 return;
	 }
	 
	$.ajax({		
		data:  {
		param_opcion:'modificarCliente',
		idcliente:idcliente,
		nombre:nombre,
		dni:dni,
		telefono:telefono,
		correo:correo
		}
		, //datos que se envian a traves de ajax
		url:   '../controlador/controlCliente.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve	
			window.location= 'index.php'		
				//$("#contenido").html(response);
		}
	});
}
 function agregarCliente(){
	 var nombre = $( "#txtnombre" ).val();
	 var dni = $( "#txtdni" ).val();
	 var telefono = $( "#txttelefono" ).val();
	 var correo = $( "#txtcorreo" ).val();
	 if (nombre.length==0){
		 alert('Error en el ingreso de nombre');
		 return;
	 }
	 if (dni.length!=8){
		 alert('Error en el ingreso de dni');
		 return;
	 }
	 if (telefono.length==0){
		 alert('Error en el ingreso de telefono');
		 return;
	 }
	if (correo.length==0){
		 alert('Error en el ingreso de correo');
		 return;
	 }
	 
	$.ajax({		
		data:  {
		param_opcion:'agregarCliente',
		nombre:nombre,
		dni:dni,
		telefono:telefono,
		correo:correo
		}
		, //datos que se envian a traves de ajax
		url:   '../controlador/controlCliente.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve	
			window.location= 'index.php'		
				//$("#contenido").html(response);
		}
	});
}
function datosCliente(idcliente){
	$.ajax({
		data:  {idcliente: idcliente,param_opcion:'datosCliente'}, //datos que se envian a traves de ajax
		url:   '../controlador/controlCliente.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	});
}
function eliminarCliente(idcliente,nombre){
	 var confirmAction = confirm("Confirma eliminar a: "+nombre+" ?");
	 if(confirmAction){
		 $.ajax({
			data:  {idcliente: idcliente,
			param_opcion:'eliminarCliente'					
			}, //datos que se envian a traves de ajax
			url:   '../controlador/controlCliente.php', //archivo que recibe la peticion
			type:  'post', //método de envio
			beforeSend: function () {					
				$("#contenido").html("Procesando, espere por favor...");
			},
			success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
					$("#contenido").html(response);
					//$("#contenidocliente").html('');
			} 
		 });
	 }
 }
 //  ------- VENTA
  function vistaagregarVenta(){
	 $.ajax({		 
		url:   '../vista/agregarventa.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function buscarProductoslike(param_q){	 
	 $.ajax({
		data:  {param_opcion:'buscarProductoslike',param_q:param_q.value}, //datos que se envian a traves de ajax
		url:   '../controlador/controlProducto.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenidoproductos").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenidoproductos").html(response);
		}
	 });
 }
 function agregarcarrito(idproducto){
	var cantidad = prompt("Ingrese la cantidad:", "1");
	if(cantidad>0){
		 $.ajax({
			data:  {param_opcion:'agregarcarrito',idproducto:idproducto,cantidad:cantidad,idvendedor:'<?php echo $_SESSION["misesion"]; ?>'}, //datos que se envian a traves de ajax
			url:   '../controlador/controlProducto.php', //archivo que recibe la peticion
			type:  'post', //método de envio
			beforeSend: function () {					
				$("#carrito").html("Procesando, espere por favor...");
			},
			success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
					$("#carrito").html(response);
			}
		 });
	 }
 }
function realizarVenta(){
	 $.ajax({
		data:  {param_opcion:'realizarVenta',idvendedor:'<?php echo $_SESSION["misesion"]; ?>'}, //datos que se envian a traves de ajax
		url:   '../controlador/controlProducto.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }

function listarVentas(){
	 $.ajax({
		data:  {param_opcion:'listarVentas',idvendedor:'<?php echo $_SESSION["misesion"]; ?>'}, //datos que se envian a traves de ajax
		url:   '../controlador/controlProducto.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 
 function detalleVenta(idventa){
	 $.ajax({
		data:  {idventa: idventa,param_opcion:'datosVenta'}, //datos que se envian a traves de ajax
		url:   '../controlador/controlProducto.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	});
 }
 function reporteventa(idventa){
 $.ajax({
 data:  {idventa:idventa}, //datos que se envian a traves de ajax
 url:   'reporte/reporteventa.php', //archivo que recibe la peticion
 type:  'get', //usar GET porque reporteventa.php lee $_GET
 beforeSend: function () {					
 $("#contenido").html("Procesando, espere por favor...");
 },
 xhrFields: {
 responseType: 'blob'
 },
 success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
 try {
 var blob = new Blob([response], { type: 'application/pdf' });
 var URL = window.URL || window.webkitURL;
 var downloadUrl = URL.createObjectURL(blob);
 window.open(downloadUrl);
 } catch (ex) {
 console.log(ex);
 }
 },
 error: function (err) {
 console.log("Error al intentar realizar el pdf: " + JSON.stringify(err));
 }
 });
 }
 //  ------- Vendedor
 function listarVendedores(){
	 $.ajax({
		data:  {param_opcion:'listaVendedores'}, //datos que se envian a traves de ajax
		url:   '../controlador/controlVendedor.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function vistaagregarVendedor(){
	 $.ajax({		 
		url:   '../vista/agregarvendedor.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function vistamodificarVendedor(idvendedor,nombre,usuario,clave,genero){
	 $.ajax({
		data:  {
		idvendedor:idvendedor,
		nombre:nombre,
		usuario:usuario,
		clave:clave,
		genero:genero
		},		 
		url:   '../vista/modificarvendedor.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function modificarVendedor(){
	 var idvendedor = $( "#idvendedor" ).val();
	 var nombre = $( "#txtnombre" ).val();
	 var usuario = $( "#txtusuario" ).val();
	 var clave = $( "#txtclave" ).val();
	 var genero = $( "#cbogenero" ).val();
	 if (nombre.length==0){
		 alert('Error en el ingreso de nombre');
		 return;
	 }
	 if (usuario.length==0){
		 alert('Error en el ingreso de usuario');
		 return;
	 }
	 if (clave.length==0){
		 alert('Error en el ingreso de clave');
		 return;
	 }	
	 
	$.ajax({		
		data:  {
		param_opcion:'modificarVendedor',
		idvendedor:idvendedor,
		nombre:nombre,
		usuario:usuario,
		clave:clave,
		genero:genero
		}
		, //datos que se envian a traves de ajax
		url:   '../controlador/controlVendedor.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve	
			window.location= 'index.php'		
				//$("#contenido").html(response);
		}
	});
}
 function agregarVendedor(){
	 var nombre = $( "#txtnombre" ).val();
	 var usuario = $( "#txtusuario" ).val();
	 var clave = $( "#txtclave" ).val();
	 var genero = $( "#cbogenero" ).val();
	 if (nombre.length==0){
		 alert('Error en el ingreso de nombre');
		 return;
	 }
	 if (usuario.length==0){
		 alert('Error en el ingreso de usuario');
		 return;
	 }
	 if (clave.length==0){
		 alert('Error en el ingreso de clave');
		 return;
	 }	
	 
	$.ajax({		
		data:  {
		param_opcion:'agregarVendedor',
		nombre:nombre,
		usuario:usuario,
		clave:clave,
		genero:genero
		}
		, //datos que se envian a traves de ajax
		url:   '../controlador/controlVendedor.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve	
			window.location= 'index.php'		
				//$("#contenido").html(response);
		}
	});
}
function datosVendedor(idvendedor){
	$.ajax({
		data:  {idvendedor: idvendedor,param_opcion:'datosVendedor'}, //datos que se envian a traves de ajax
		url:   '../controlador/controlVendedor.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	});
}
function eliminarVendedor(idvendedor,nombre){
	 var confirmAction = confirm("Confirma eliminar a: "+nombre+" ?");
	 if(confirmAction){
		 $.ajax({
			data:  {idvendedor: idvendedor,
			param_opcion:'eliminarVendedor'					
			}, //datos que se envian a traves de ajax
			url:   '../controlador/controlVendedor.php', //archivo que recibe la peticion
			type:  'post', //método de envio
			beforeSend: function () {					
				$("#contenido").html("Procesando, espere por favor...");
			},
			success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
					$("#contenido").html(response);
					//$("#contenidocliente").html('');
			} 
		 });
	 }
 }
 //  ------- PRODUCTO
 function listarProductos(){
	 $.ajax({
		data:  {param_opcion:'listaProductos'}, //datos que se envian a traves de ajax
		url:   '../controlador/controlProducto.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function vistaagregarProducto(){
	 $.ajax({		 
		url:   '../vista/agregarproducto.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function vistamodificarProducto(idproducto,nombre,precio,stock,tipo){
	 $.ajax({
		data:  {
		idproducto:idproducto,
		nombre:nombre,
		precio:precio,
		stock:stock,
		tipo:tipo
		},		 
		url:   '../vista/modificarproducto.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function modificarProducto(){
	 var idproducto = $( "#idproducto" ).val();
	 var nombre = $( "#txtnombre" ).val();
	 var precio = $( "#txtprecio" ).val();
	 var stock = $( "#txtstock" ).val();
	 var tipo = $( "#txttipo" ).val();
	 if (nombre.length==0){
		 alert('Error en el ingreso de nombre');
		 return;
	 }
	 if (precio.length==0){
		 alert('Error en el ingreso de precio');
		 return;
	 }
	 if (stock.length==0){
		 alert('Error en el ingreso de stock');
		 return;
	 }
	if (tipo.length==0){
		 alert('Error en el ingreso de tipo');
		 return;
	 }	 
	$.ajax({		
		data:  {
		param_opcion:'modificarProducto',
		idproducto:idproducto,
		nombre:nombre,
		precio:precio,
		stock:stock,
		tipo:tipo
		}
		, //datos que se envian a traves de ajax
		url:   '../controlador/controlProducto.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve	
			window.location= 'index.php'		
				//$("#contenido").html(response);
		}
	});
}
 function agregarProducto(){
	 var nombre = $( "#txtnombre" ).val();
	 var precio = $( "#txtprecio" ).val();
	 var stock = $( "#txtstock" ).val();
	 var tipo = $( "#txttipo" ).val();
	 var idalmacen = $( "#idalmacen" ).val();
	 
	 if (nombre.length==0){
		 alert('Error en el ingreso de nombre');
		 return;
	 }
	 if (precio.length==0){
		 alert('Error en el ingreso de precio');
		 return;
	 }
	 if (stock.length==0){
		 alert('Error en el ingreso de stock');
		 return;
	 }
	if (tipo.length==0){
		 alert('Error en el ingreso de tipo');
		 return;
	 }	 
	$.ajax({		
		data:  {
		param_opcion:'agregarProducto',
		nombre:nombre,
		precio:precio,
		stock:stock,
		tipo:tipo,
		idalmacen:idalmacen
		}
		, //datos que se envian a traves de ajax
		url:   '../controlador/controlProducto.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve	
			window.location= 'index.php'		
				//$("#contenido").html(response);
		}
	});
}
function datosProducto(idproducto){
	$.ajax({
		data:  {idproducto: idproducto,param_opcion:'datosProducto'}, //datos que se envian a traves de ajax
		url:   '../controlador/controlProducto.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	});
}
function reporteproducto(nombre,precio,stock,tipo){
	$.ajax({
		data:  {nombre:nombre,precio:precio,stock:stock,tipo:tipo}, //datos que se envian a traves de ajax
		url:   'reporte/reporteProducto.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		xhrFields: {
        responseType: 'blob'
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
			try {
				//Obtenemos la respuesta para convertirla a blob
				var blob = new Blob([response], { type: 'application/pdf' });
				var URL = window.URL || window.webkitURL;
				//Creamos objeto URL
				var downloadUrl = URL.createObjectURL(blob);
				//Abrir en una nueva pestaña
				window.open(downloadUrl);
				} catch (ex) {
				console.log(ex);
			}
		},
		error: function (err) {
			ShowModalCargando(false);
			console.log("Error al intentar realizar el pdf: " + JSON.stringify(err));
		}
	});
}
function reporteproductod(idproducto){
	$.ajax({
	data:{idproducto:idproducto},
    //cache: false,
    contentType: false,
    type: "get",
    url: "reporte/reporteProducto.php",
    //processData: false,
    xhrFields: {
        responseType: 'blob'
    },
    success: function (response, status, xhr) {
        try {
            //Obtenemos la respuesta para convertirla a blob
            var blob = new Blob([response], { type: 'application/pdf' });
            var URL = window.URL || window.webkitURL;
            //Creamos objeto URL
            var downloadUrl = URL.createObjectURL(blob);
            //Abrir en una nueva pestaña
            window.open(downloadUrl);
        } catch (ex) {
            console.log(ex);
        }
    },
    error: function (err) {
        ShowModalCargando(false);
        console.log("Error al intentar realizar el pdf: " + JSON.stringify(err));
    }
});
}
function eliminarProducto(idproducto,nombre){
	 var confirmAction = confirm("Confirma eliminar a: "+nombre+" ?");
	 if(confirmAction){
		 $.ajax({
			data:  {idproducto: idproducto,
			param_opcion:'eliminarProducto'					
			}, //datos que se envian a traves de ajax
			url:   '../controlador/controlProducto.php', //archivo que recibe la peticion
			type:  'post', //método de envio
			beforeSend: function () {					
				$("#contenido").html("Procesando, espere por favor...");
			},
			success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
					$("#contenido").html(response);
					//$("#contenidocliente").html('');
			} 
		 });
	 }
 }
 //  ------- ALMACEN
 function listarAlmacenes(){
	 $.ajax({
		data:  {param_opcion:'listaAlmacenes'}, //datos que se envian a traves de ajax
		url:   '../controlador/controlAlmacen.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function vistaagregarAlmacen(){
	 $.ajax({		 
		url:   '../vista/agregaralmacen.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function vistamodificarAlmacen(idalmacen,nombre,direccion,area){
	 $.ajax({
		data:  {
		idalmacen:idalmacen,
		nombre:nombre,
		direccion:direccion,
		area:area
		},		 
		url:   '../vista/modificaralmacen.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	 });
 }
 function modificarAlmacen(){
	 var idalmacen = $( "#idalmacen" ).val();
	 var nombre = $( "#txtnombre" ).val();
	 var direccion = $( "#txtdireccion" ).val();
	 var area = $( "#txtarea" ).val();
	 if (nombre.length==0){
		 alert('Error en el ingreso de nombre');
		 return;
	 }
	 if (direccion.length==0){
		 alert('Error en el ingreso de Direccion');
		 return;
	 }
	 if (area.length==0){
		 alert('Error en el ingreso de area');
		 return;
	 }	 
	$.ajax({		
		data:  {
		param_opcion:'modificarAlmacen',
		idalmacen:idalmacen,
		nombre:nombre,
		direccion:direccion,
		area:area
		}
		, //datos que se envian a traves de ajax
		url:   '../controlador/controlAlmacen.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve	
			window.location= 'index.php'		
				//$("#contenido").html(response);
		}
	});
}
 function agregarAlmacen(){
	 var nombre = $( "#txtnombre" ).val();
	 var direccion = $( "#txtdireccion" ).val();
	 var area = $( "#txtarea" ).val();
	 if (nombre.length==0){
		 alert('Error en el ingreso de nombre');
		 return;
	 }
	 if (direccion.length==0){
		 alert('Error en el ingreso de direccion');
		 return;
	 }
	 if (area.length==0){
		 alert('Error en el ingreso de area');
		 return;
	 }
		 
	$.ajax({		
		data:  {
		param_opcion:'agregarAlmacen',
		nombre:nombre,
		direccion:direccion,
		area:area
		}
		, //datos que se envian a traves de ajax
		url:   '../controlador/controlAlmacen.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve	
			window.location= 'index.php'		
				//$("#contenido").html(response);
		}
	});
}
function datosAlmacen(idalmacen){
	$.ajax({
		data:  {idalmacen: idalmacen,param_opcion:'datosAlmacen'}, //datos que se envian a traves de ajax
		url:   '../controlador/controlAlmacen.php', //archivo que recibe la peticion
		type:  'post', //método de envio
		beforeSend: function () {					
			$("#contenido").html("Procesando, espere por favor...");
		},
		success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
				$("#contenido").html(response);
		}
	});
}
function eliminarAlmacen(idalmacen,nombre){
	 var confirmAction = confirm("Confirma eliminar a: "+nombre+" ?");
	 if(confirmAction){
		 $.ajax({
			data:  {idalmacen: idalmacen,
			param_opcion:'eliminarAlmacen'					
			}, //datos que se envian a traves de ajax
			url:   '../controlador/controlAlmacen.php', //archivo que recibe la peticion
			type:  'post', //método de envio
			beforeSend: function () {					
				$("#contenido").html("Procesando, espere por favor...");
			},
			success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve				
					$("#contenido").html(response);
					//$("#contenidocliente").html('');
			} 
		 });
	 }
 }	

 //-------
function checkInput(input) {
    var query = input.value;
    var id = input.id;
    var opcion = '';
    var url = '';

    if (id == 'txtbuscarcliente') {
        opcion = 'listaClienteslike';
        url = '../controlador/controlCliente.php';
    } else if (id == 'txtbuscaralmacen') {
        opcion = 'listaAlmaceneslike';
        url = '../controlador/controlAlmacen.php';
    } else if (id == 'txtbuscarproducto') { // For admin product list
        opcion = 'listaProductoslike';
        url = '../controlador/controlProducto.php';
    } else if (id == 'txtbuscarvendedor') {
        opcion = 'listaVendedoreslike';
        url = '../controlador/controlVendedor.php';
    }
    
    if (opcion != '') {
        $.ajax({
            data: { param_opcion: opcion, param_q: query },
            url: url,
            type: 'post',
            success: function(response) {
                // Try to extract only the list content to avoid losing focus
                var tempDiv = $('<div>').html(response);
                var listContent = tempDiv.find('#contenidolista').html();
                
                if(listContent) {
                    $('#contenidolista').html(listContent);
                } else {
                    // Fallback: replace content (will lose focus)
                    $("#contenido").html(response);
                    // Try to restore focus
                    var inputField = document.getElementById(id);
                    if(inputField) {
                        inputField.focus();
                        var val = inputField.value; 
                        inputField.value = ''; 
                        inputField.value = val;
                    }
                }
            }
        });
    }
}

function buscarProductoslike(input) {
    var query = input.value;
    $.ajax({
        data: { param_opcion: 'buscarProductoslike', param_q: query },
        url: '../controlador/controlProducto.php',
        type: 'post',
        success: function(response) {
             $("#contenidoproductos").html(response);
        }
    });
}

function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}

function lettersOnly(){
	var charCode = event.keyCode;
	if ((charCode > 64 && charCode < 91) || (charCode > 96 && charCode < 123) || charCode == 8 || charCode == 32)
		return true;
	else
		return false;
}
</script>

<?php
	}else{
		echo "No tiene sesion iniciada";
	}
?>