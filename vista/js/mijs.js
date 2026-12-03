var n = 0;
function mensaje(){
	alert('Hola mundo cruel');
}
function mostrar(){
	var nombre = document.getElementById("txtnombre").value;
	var edad = document.getElementById("txtedad").value;
	alert('Su nombre es: '+nombre+'\n'+ 'Su edad es: '+ edad);
}
function loro(){
	document.getElementById("txtloro").value = document.getElementById("txtedad").value;
}
function contador(){
	n = n + 1;
	document.getElementById("contador").innerHTML = n;
}
function encadena(){
	var texto = document.getElementById("txtnombre").value;
	//texto = texto.toUpperCase();
	//texto = texto.toLowerCase();
	//texto = texto.charAt(0);
	temp = "";
	for (i=0;i<texto.length;i++){
		temp = temp + texto.charAt(i) + " "
	}
	temp = temp + " " + texto.indexOf('a');
	temp = temp + " " + texto.substring(2);
	temp = temp + " " + texto.substring(1,3);
	document.getElementById("txtnombre").value = temp;
}
function enarreglo(){
	var dias = ['domingo','lunes','martes','miercoles','jueves','viernes','sabado'];
	const fecha = new Date();
	nrodia = fecha.getDay();
	alert(dias[nrodia]);
}
function sueldoneto(){
	var sueldo = document.getElementById("txtsueldo").value;
	var bono = 100;
	sueldo = parseFloat(sueldo);
	
	if (sueldo>2000){
		sueldo = sueldo - sueldo*8/100;
	}
	if (sueldo<900){
		sueldo = sueldo + bono;
	}
	
	document.getElementById("sueldoneto").innerHTML=sueldo;

	//alert(sueldo);
}