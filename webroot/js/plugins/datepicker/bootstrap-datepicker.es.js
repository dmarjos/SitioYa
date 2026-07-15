var dayNamesLong=["Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado"];
var dayNamesShort=["Dom", "Lun", "Mar", "Mie", "Jue", "Vie", "Sab"];
var dayNamesShortest=["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"];
var monthNamesLong=["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Setiembre", "Octubre", "Noviembre", "Diciembre"];
var monthNamesShort=["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Set", "Oct", "Nov", "Dic"];
try {
$.fn.datepicker.dates['es'] = {
    days: dayNamesLong,
    daysShort: dayNamesShort,
    daysMin: dayNamesShortest,
    months: monthNamesLong,
    monthsShort: monthNamesShort,
    today: "Hoy",
    clear: "Limpiar",
    format: "dd/mm/yyyy",
    titleFormat: "MM yyyy", /* Leverages same syntax as 'format' */
    weekStart: 0
};
} catch (e) {}

Date.prototype.toLocaleDateString = function() {
	var theDay=this.getDate();
	var theMonth=this.getMonth();
	return this.toFormat('DDDD DD de MMMM de YYYY');
}

Date.prototype.toFormat = function(format) {
	
	var dateValues={
		'DDDD': dayNamesLong[this.getDay()],
		'DDD': dayNamesShort[this.getDay()],
		'DD' : String('00'+this.getDate()).substr(-2),
		//'D' : this.getDate(),
		'MMMM': monthNamesLong[this.getMonth()],
		'MMM': monthNamesShort[this.getMonth()],
		'MM': String('00'+(this.getMonth()+1)).substr(-2),
		//'M': this.getMonth()+1,
		'YYYY' : this.getFullYear(),
		'YY' : this.getFullYear().toString().substr(-2),
	};
	
	var retVal=format;
	for(var elem in dateValues) {
		retVal=retVal.replace(elem,dateValues[elem]);
	}
	return retVal;
}