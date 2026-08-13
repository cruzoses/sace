function dateTime() {

	/*
		FECHA:
		getDay() -> Retorna el día de la semana a partir de un dígito del 0 al 6
		getDate() -> Retorna el día del mes a partir de un dígito del 1 al 31
		getMonth() -> Retorna el mes del año a partir de un dígito del 0 al 11
		getFullYear() -> Retorna el año con 4 dígitos

	*/

	var fecha = new Date();

	var dia_semana = ["Domingo","Lunes","Martes","Miércoles","Jueves","Viernes","Sábado"];
	var mes = [
		"Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio",
		"Agosto","Septiembre","Octubre","Noviembre","Diciembre"
	];

	var dame_fecha = "Hoy " + dia_semana[fecha.getDay()] + ", " + fecha.getDate() + " de " + mes[fecha.getMonth()] + " del " + fecha.getFullYear();
	//document.write("<p>" + dame_fecha + "</p>");

	/*
		HORA:
		getHours -> retorna la hora
		getMinutes -> retorna los minutos
		getSeconds -> retorna los segundos
	*/

	var hora = new Date();
	var dame_hora = hora.getHours() + ":" + hora.getMinutes() + ":" + hora.getSeconds();
	//document.write("<p>" + dame_hora + "</p>");

}


function checkTime(i) {
	if (i < 10){
		i = "0" + i;
	}
	return i;
}

function startTime() {

	var today = new Date();
	var fecha = new Date();

	var h = today.getHours();
	var m = today.getMinutes();
	var s = today.getSeconds();

	// add a zero in front of numbers<10
	m = checkTime(m);
	s = checkTime(s);

	var dia_semana = ["Domingo","Lunes","Martes","Miércoles","Jueves","Viernes","Sábado"];
	var mes = [
		"Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio",
		"Agosto","Septiembre","Octubre","Noviembre","Diciembre"
	];

	var dame_fecha = dia_semana[fecha.getDay()] + ", " + fecha.getDate() + " de " + mes[fecha.getMonth()] + " de " + fecha.getFullYear();	

	//Check for PM and AM
	var dia_o_noche = (h > 11) ? "pm" : "am";

	//Convert to 12 hours system
	if (h > 12)
		h -= 12;

	//Add time to the headline and update every 500 milliseconds
	$('#time').html( "<strong><i class='fa fa-calendar'></i>&nbsp;" + dame_fecha + ' ' + h + ":" + m + ":" + s + " " + dia_o_noche + "</strong>");
	setTimeout(function() {
		startTime()
	}, 500	);
}
