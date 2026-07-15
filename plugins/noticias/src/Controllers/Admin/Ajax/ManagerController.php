<?php
Koshkil::uses('com.AdminAjaxController');

Koshkil::UsesModel('noticias.noticias');

class ManagerController extends AdminAjaxController {

    public function setFlag() {
        $noticia=TMNoticias::find($this->Request->id);
        if (!$noticia) {
            $retVal=[
                'status'=>'error',
                'message'=>__('errors.news_not_found', [], 'errors')
            ];
            return;
        } else {
            $retVal=[
                'status'=>'ok'
            ];
            $flag=$this->Request->flag;
            $noticia->fill(["not_{$flag}"=>$this->Request->value])->update();
        }

        $this->jsonize($retVal);
    }

    public function checkSlug() {
        $slug=$this->Request->slug;
        $retVal=[
            'status'=>'ok',
            'slug'=>$slug
        ];
        $noticiaSlugQB=TMNoticias::alias('n')->belongsToUser()->where('not_url',$slug);
        if ($this->Request->id) {
            if ($this->Request->idioma!='es') {
                $noticiaSlugQB->joinUsing(TMIdiomas::alias('i'),'idi_codigo')
                    ->where('i.idi_abrev',$this->Request->idioma)
                    ->where('not_parent','<>',$this->Request->id);
            } else {
                $noticiaSlugQB->where('not_codigo','<>',$this->Request->id);
            }
        }
        $noticiaSlug=$noticiaSlugQB->first();
        if ($noticiaSlug) $retVal['status']='error';
        $this->jsonize($retVal);
    }

    public function createSlug() {
        $slug=stringUtils::makeUrl($this->Request->titulo);
        $retVal=[
            'status'=>'ok',
            'slug'=>$slug
        ];
        $noticiaSlugQB=TMNoticias::alias('n')->belongsToUser(null,'n')->where('not_url',$slug);
        if ($this->Request->id) {
            if ($this->Request->idioma!='es') {
                $noticiaSlugQB->joinUsing(TMIdiomas::alias('i'),'idi_codigo')
                    ->where('i.idi_abrev',$this->Request->idioma)
                    ->where('not_parent','<>',$this->Request->id);
            } else {
                $noticiaSlugQB->where('not_codigo','<>',$this->Request->id);
            }
        }
        $noticiaSlug=$noticiaSlugQB->first();
        if ($noticiaSlug) $retVal['status']='error';
        $this->jsonize($retVal);
    }

    public function obtenerListado() {
        $noticias=TMNoticias::alias('n')->mainLanguage()
            ->belongsToUser()
            ->order('not_fecha_publicacion','desc')
            ->get();

        $retVal=[
            'rows'=>[]
        ];
        foreach($noticias as $noticia) {
            $retVal['rows'][]=[
                "id"=>$noticia->not_codigo,
                "estado"=>$noticia->not_estado,
                "titulo"=>$noticia->not_titulo,
                "fecha"=>'<span class="hidden">'.$noticia->record()['not_fecha_publicacion'].'</span>'.$noticia->not_fecha_publicacion,
                "categoria"=>$noticia->categoria()->cat_nombre,
            ];
        }
        $this->jsonize($retVal);
    }

}