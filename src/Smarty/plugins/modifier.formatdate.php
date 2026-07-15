<?php
function smarty_modifier_formatdate($string,$format="") {
    if ($format=="") $format="d/m/Y H:i";

    $dt=preg_match_all("/([0-9]{2})\/([0-9]{2})\/([0-9]{4}) ([0-9]{2}):([0-9]{2}):([0-9]{2})/si",$string,$matches) ||
        preg_match_all("/([0-9]{2})\/([0-9]{2})\/([0-9]{4}) ([0-9]{2}):([0-9]{2})/si",$string,$matches) ||
        preg_match_all("/([0-9]{2})\/([0-9]{2})\/([0-9]{4})/si",$string,$matches);
    list($f,$h)=explode(" ",$string);
    if ($dt) {
        $f=implode("-",array_reverse(explode("/",$f)));
    }
    $string=trim($f." ".$h);

    $dayNamesLong=["Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado"];
	$dayNamesShort=["Dom", "Lun", "Mar", "Mie", "Jue", "Vie", "Sab"];
	$dayNamesShortest=["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"];
	$monthNamesLong=["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "setiembre", "octubre", "noviembre", "diciembre"];
	$monthNamesShort=["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Set", "Oct", "Nov", "Dic"];

	$time=strtotime($string);

	$formatos=array(
			'DDDD'=>$dayNamesLong[intval(date("w",$time))],
			'DDD'=>$dayNamesShort[intval(date("w",$time))],
			'DD'=> date("d",$time),
			'D'=> intval(date("d",$time)),
			//'D' : this.getDate(),
			'MMMM'=>$monthNamesLong[intval(date("m",$time))-1],
			'MMM'=>$monthNamesShort[intval(date("m",$time))-1],
			'MM'=>date("m",$time),
			//'M': this.getMonth()+1,
			'YYYY'=>date("Y",$time),
			'YY'=>substr(date("Y",$time),-2),

			'HH'=>date("H",$time),
			'mm'=>date("i",$time),
	);

	$retVal=$format;
	foreach($formatos as $idx=>$value)
		$retVal=preg_replace("/\b".$idx."\b/u",$value,$retVal);

	return $retVal;
}
