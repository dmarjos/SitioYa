function parseDate(str) {
    var mdy = str.split('/')
    return new Date(mdy[2], mdy[1]-1, mdy[0]);
}

function daydiff(first, second) {
    return Math.round((second-first)/(1000*60*60*24))+1;
}

function calcularDias() {
	var salida=parseDate($('#fecha_salida').val());
	var regreso=parseDate($('#fecha_regreso').val());
	$('.cuadro-dias .numero').html(daydiff(salida,regreso));
	$('.cuadro-dias .texto').css('display','block');
}

function isDate(anio,mes,dia) {
	dia=parseInt(dia,10);
	mes=parseInt(mes,10);
	var diasMes = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

	if (mes == 1 || mes > 2) {
        if (dia> diasMes[mes - 1]) {
            return false;
        }
    }

	if (mes == 2) {
    	var bisiesto = false;
        if ((!(anio % 4) && anio % 100) || !(anio % 400)) {
        	bisiesto = true;
		}

		if ((bisiesto == false) && (dia >= 29)) {
			return false;
		}

		if ((bisiesto == true) && (dia > 29)) {
			return false;
		}
	}
	
	return true;
}