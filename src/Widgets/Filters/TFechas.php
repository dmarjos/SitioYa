<?php
Koshkil::Uses( "sys.web.TWidget" );
class TFechas extends TWidget {

    public function run() {
        $this->view->assign("startRange",$this->parameters["fromDate"]);
        $this->view->assign("endRange",$this->parameters["toDate"]);

        WebElements::addScript('http://cdn.jsdelivr.net/momentjs/latest/moment.min.js');
        WebElements::addScript('http://cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js');
        WebElements::addScript('/js/plugins/datepicker/bootstrap-datepicker.es.js');
        WebElements::addScript('/js/widgets/filters/fechas.js');
    }
    
}
