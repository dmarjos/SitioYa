<?php
Koshkil::Uses("sys.web.TWidget");
Koshkil::Uses('sys.tools.utils.numberUtils');
class TUploads extends TWidget {

    public function run() {
        WebElements::addScript('https://unpkg.com/dropzone@5/dist/min/dropzone.min.js');
        WebElements::addScript('/js/widgets/admin/uploads.js');
        $maxFileSize = numberUtils::stringToNumber(Configure::read('System.Plugins.Defaults.imagenes.max_filesize')['value']);

        $widgetParameters=Configure::read('Widgets.Parameters.Uploads');
        
        $this->set($widgetParameters + [
            'max_filesize' => $maxFileSize ?: 10
        ]);
    }
    
}
