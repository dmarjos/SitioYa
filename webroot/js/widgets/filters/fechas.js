var ranges=[];
$(document.body).ready(function() {
	$('#select-range').daterangepicker({
		startDate: $('#fromDate').val(),
		endDate: $('#toDate').val(),
		"maxDate": (new Date()).toFormat("DD/MM/YYYY"),
		"opens": "left",
		"alwaysShowCalendars": true,
		"ranges": ranges,
		locale: {
            format: 'DD/MM/YYYY',
			"separator": " - ",
			"applyLabel": "Aplicar",
			"cancelLabel": "Cancelar",
            "fromLabel": "Desde",
            "toLabel": "Hasta",
            "customRangeLabel": "Personalizado",
            "weekLabel": "W",
            "daysOfWeek": dayNamesShortest,
            "monthNames": monthNamesLong,
		}
    });
	$('#select-range').on('apply.daterangepicker', function(ev, picker) {
		//do something, like clearing an input
		$('#apply-date-range #fromDate').val(picker.startDate.format('YYYY-MM-DD'));
		$('#apply-date-range #toDate').val(picker.endDate.format('YYYY-MM-DD'));
		$('.loading').removeClass('hidden');
		$('#apply-date-range').submit();
	});
});
