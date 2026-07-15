<?php
Koshkil::usesModel('galeria');
Koshkil::usesModel('noticias.noticias');
Koshkil::usesModel('tablas.idiomas');
Koshkil::uses('sys.tools.utils.imageUtils');
class api {

    public function obtenerNoticiasPorCategoria() {
        return $this->obtenerNoticias();
    }
    
    public function obtenerNoticias() {
        $parameters=Koshkil::$controller->Request->all();
        $user=TMUsuarios::where('usr_user',$parameters["username"])->first();

		$qbNoticias=TMNoticias::alias('n')->mainLanguage('n')
            ->belongsToUser($user->usr_codigo,'n')
            ->select(["n.*","concat(u.usr_nombre,' ',u.usr_apellido) as usr_nombre"])
			->join(TMCategorias::alias('c'),"n.cat_codigo=c.cat_codigo")
            ->join(TMUsuarios::alias('u'),"n.usr_codigo=u.usr_codigo")
			->where('not_estado','1')
			;
            
        if (isset($parameters['order']) && is_array(@json_decode($parameters['order'],true))) {
            foreach(json_decode($parameters['order'],true) as $field=>$direction) {
                $qbNoticias->order($field,$direction);
            }
        } else {
            $qbNoticias->order('not_fecha_publicacion','desc')
                ->order('not_fecha','desc');
        }
    

        $parameters["single_record"]=false;
        if (isset($parameters["news_id"])) {
			$qbNoticias->where("n.not_codigo",$parameters["news_id"]);
            $parameters["single_record"]=true;
            if (isset($parameters["quantity"]) && intval($parameters["quantity"])>0) {
                $qbNoticias->take(intval($parameters["quantity"]));
            }
		} else if (isset($parameters["news_url"])) {
            $parameters["single_record"]=true;

            $getNewsbyURLQB=TMNoticias::alias('n')->belongsToUser($user->usr_codigo,'n')
                ->where('n.not_url',$parameters["news_url"]);

            if(isset($parameters["language"])) {
                $idi_codigo=$parameters["language"];
                if (!is_numeric($idi_codigo)) {
                    $idioma=TMIdiomas::alias('i')->belongsToUser($this->usr_codigo)
                        ->where('idi_abrev',$idi_codigo)
                        ->first();
                    if($idioma){
                        $idi_codigo=$idioma->idi_codigo;
                    } else
                        $idi_codigo=0;
                    $getNewsbyURLQB->where('n.idi_codigo',$idi_codigo);
                }
            } else {
                $getNewsbyURLQB->where('n.idi_codigo',0);
            }
            $getNewsByURL=$getNewsbyURLQB->first();
            $qbNoticias->where("n.not_codigo",$getNewsByURL->not_parent!=0?$getNewsByURL->not_parent:$getNewsByURL->not_codigo);
		} elseif (isset($parameters["category_id"])) {
			$idsCategorias = $this->getCategoryTree($parameters["category_id"]);
            $qbNoticias->where("n.cat_codigo","in",$idsCategorias);
        } else if (isset($parameters["exclude_category_id"] )) {
            $qbNoticias->where("c.cat_codigo","not in",json_decode($parameters["exclude_category_id"],true));
		} else if (isset($parameters["category_url"] )) {
            $qbNoticias->where("c.cat_url",$parameters["category_url"]);
        } elseif (isset($parameters["tag_id"])) {
            $qbNoticias->where("FIND_IN_SET('{$parameters ["tag_id"]}',n.not_etiquetas)");
        } else if (isset($parameters["tag_url"] )) {
            $qbNoticias->select([
                    [
                        TMEtiquetas::alias('nt')
                            ->select("CONCAT('|',GROUP_CONCAT(tag_url SEPARATOR '|'),'|')")
                            ->where('FIND_IN_SET(nt.tag_codigo, REPLACE(REPLACE(REPLACE(n.not_etiquetas,\'[\',\'\'),\']\',\'\'),\'"\',\'\'))'),
                            "news_tags"
                    ]
                ])
                ->having("news_tags",'LIKE',"%|{$parameters["tag_url"]}|%");
        }
        if (isset($parameters["query"])) {
            // WITH QUERY EXPANSION
            $qbNoticias->select("(match(not_titulo,not_contenido) against ('{$parameters["query"]}' WITH QUERY EXPANSION)) as relevance")
                ->where("(match(not_titulo,not_contenido) against ('{$parameters["query"]}' WITH QUERY EXPANSION)>=1)");
            ;
        }
        if(isset($parameters["single_record"]) && $parameters["single_record"]===true) {
            $noticia=$qbNoticias->first();
            $retVal["news"] = $this->getNewsInfo($noticia,$parameters);
        } else {
            if ($parameters["limit"]) {
                $qbNoticias->take($parameters["limit"]);
            }
            if ($parameters["offset"]) {
                $qbNoticias->offset($parameters["offset"]);
            }
            $noticias=$qbNoticias->get();
            $retVal = array (
                "news" => array ()
            );
            foreach($noticias as $noticia) {
                $newsInfo=$this->getNewsInfo($noticia,$parameters);
                if (!$newsInfo) continue;
                $retVal["news"][]=$newsInfo;
            }
        }

		return $retVal;
    }
    
    private function getCategoryTree($parent) {
        $categoria=TMCategorias::alias('nc')->mainLanguage('nc')
            ->belongsToUser(Koshkil::$controller->usuario->usr_codigo,'nc')
            ->where('cat_codigo',$parent)
            ->first();
            ;
        $retVal = array ();
        if(!$categoria) return $retVal;
		$retVal [] = $parent;
        $children=TMCategorias::alias('nc')->mainLanguage('nc')
            ->belongsToUser(Koshkil::$controller->usuario->usr_codigo,'nc')
            ->where('cat_parent',$categoria->cat_codigo)
            ->get();
            ;
        if ($children->count()>0) {
            foreach ($children as $category ) {
				$retVal [] = intval ($category->cat_codigo);
				$_retVal = $this->getCategoryTree ($category->cat_codigo);
				foreach ( $_retVal as $id ) {
					$id = intval ( $id );
					if (! in_array ( $id, $retVal ))
						$retVal [] = $id;
				}
			}
		} else
			$retVal [] = intval ( $categoria->cat_codigo );

		return $retVal;
	}
    
    private function getNewsInfo($noticia,$parameters) {
        if (!$noticia) return [];
        $categoria=$noticia->categoria;
        if (isset($parameters["language"])) {
            $noticiaTraducida=$noticia->translation($parameters["language"]);
            if (!$noticiaTraducida) return false;
            $categoriaTraducida=$categoria->translation($parameters["language"]);
        } else {
            $noticiaTraducida=$noticia;
            $categoriaTraducida=$categoria;
        }


		$excerpt = strip_tags($noticiaTraducida->not_bajada);
		if (!$excerpt) {
			$excerpt = substr(strip_tags($noticiaTraducida->not_contenido), 0, Configure::read("System.Text.MaxLength"));
			if (!preg_match("/[0-9a-z]/si", substr($excerpt, -1))){
				$excerpt = substr($excerpt, 0, -1);
            }
		}

		$record = array (
			"news_id" => $noticia->not_codigo,
			"news_title" => $noticiaTraducida->not_titulo,
			"news_author" => $noticia->usr_nombre,
			"search_relevance" => trim(sprintf("%01.2f", $noticia->relevance)),
			"news_excerpt" => $excerpt,
			"news_url" => $noticiaTraducida->not_url,
			"news_content" => $noticiaTraducida->not_contenido,
			"news_date" => $noticia->not_fecha_publicacion!='00/00/0000'?$noticia->record["not_fecha_publicacion"]:$noticia->record["not_fecha"],
			"news_category_id" => $categoria->cat_codigo,
			"news_category_url" => $categoriaTraducida->cat_url,
			"news_category" => str_replace("&quot;",'"',$categoriaTraducida->cat_nombre),
			"news_lat" =>  trim($noticia->not_latitud),
			"news_long" =>  trim($noticia->not_longitud),
            "news_images" => $this->getNewsImages($noticia->not_codigo,$noticia->owner()->usr_codigo),
            "news_tags"=>[]
		);

        $tags=explode(",",$noticia->etiquetas());
        foreach($tags as $tag) {
            $etiqueta=TMEtiquetas::alias('nt')
                ->belongsToUser($user->usr_codigo,'nt')
                ->where('idi_codigo',$noticiaTraducida->idi_codigo)
                ->where('tag_nombre',$tag)
                ->first();

            $record["news_tags"][]=[
                'tag_name'=>$etiqueta->tag_nombre,
                'tag_url'=>$etiqueta->tag_url,
            ];
        }

        $record["news_content"]=$this->processImagesURL($record["news_content"],$noticia->owner()->usr_codigo);
		if ($parameters["single_record"]) {
			$record=array_merge($record,array(
				"news_keywords" => str_replace("&quot;",'"',$noticiaTraducida->not_keywords),
				"news_description" => str_replace("&quot;",'"',$noticiaTraducida->not_description),
			));
		}
        if ($noticia->imagenCabecera()) {
            $imageFullPath="";
            $user=Koshkil::$controller->usuario;
            if (!$user->hasFtp())
                $imageFullPath="http".(Configure::read("Http.Ssl.Force")!==false?"s":"")."://".$_SERVER ["SERVER_NAME"];
            else if ($user->usr_ftp_url)
                $imageFullPath="//{$user->usr_ftp_url}";

            $record ["news_cover_image"]=$imageFullPath.$noticia->imagenCabecera();
        }

        if ($parameters["shortVersion"]) {
            $retVal=$record;
            $record=[];
            foreach($retVal as $key=>$value) {
                if(in_array($key,$parameters["shortVersion"])) {
                    $record[$key]=$value;
                }
            }
        }

		return $record;
	}

    private function getNewsImages($not_codigo, $usr_codigo) {
		$images=TMGaleria::where('gal_grupo','noticias')
			->where('gal_relacionado',$not_codigo)
            ->where('gal_tipo','image')
			->order('gal_indice','asc')
			->get();

		$retVal = array ();
		$id = 1;
        $user=Koshkil::$controller->usuario;
        $imageFullPath="";
        if (!$user->hasFtp() || ($user->hasFtp() && !$user->usr_ftp_url))
            $imageFullPath="http".(Configure::read("Http.Ssl.Force")!==false?"s":"")."://".$_SERVER ["SERVER_NAME"];
        else if ($user->usr_ftp_url)
            $imageFullPath="//{$user->usr_ftp_url}";

		foreach ($images as $image) {
			$imagePath=$imageFullPath.Koshkil::getPath("/webroot/users-uploads/{$usr_codigo}/galleries/{$image["gal_grupo"]}/{$image["gal_archivo"]}");
			$retVal[$id]=$imagePath;
			$id++;
		}
		return $retVal;
	}

    private function processImagesURL($content,$usr_codigo) {
		$content = str_replace("&quot;",'"',$content);
		preg_match_all ("#<img ([^>]*)>#si", $content, $matches, PREG_SET_ORDER);
        $imageFullPath="";
        $user=Koshkil::$controller->usuario;
        if (!$user->hasFtp())
            $imageFullPath="http".(Configure::read("Http.Ssl.Force")!==false?"s":"")."://".$_SERVER ["SERVER_NAME"];
        else if ($user->usr_ftp_url)
            $imageFullPath="//{$user->usr_ftp_url}";

		if ($matches) {
			foreach($matches as $match) {
				$parameters = imagesUtils::getTagParameters($match[1]);
                if (isset($parameters["data-type"]) && $parameters["data-type"]!="image") {
                    $imagePath=Koshkil::getPath("/webroot/users-uploads/{$usr_codigo}/galleries/noticias/{$parameters["data-src"]}");
                    $pathInfo=pathinfo($imagePath);
                    $documentIcon=$pathInfo["extension"];
                    $img='<a target="_blank" href="'.$imageFullPath.$imagePath.'"><img src="/webroot/img/icons/'.$documentIcon.'.png"></a>';
                } else {
                    $img = "<img";
                    $imgAttr=[];
                    $class=false;
                    $classes=["img-responsive"];
                    foreach ($parameters as $attr => $value) {
                        switch($attr) {
                            case "class":
                                $class=true;
                                $imgClasses=explode(" ",$value);
                                $value = implode(" ",$classes+$imgClasses);
                                $imgAttr["class"]=$value;
                                break;
                            case "data-src":
                                $value = "{$imageFullPath}/$value";
                                $imgAttr["src"]=$value;
                                break;
                            case "data-type": break;
                            case "data-alt": ;
                                $imgAttr["alt"]=$value;
                                break;
                            default:
                                $imgAttr[$attr]=$value;
                                break;
                        }
                    }
                    foreach($imgAttr as $attr=>$value) {
                        $img.=" {$attr}=\"{$value}\"";
                    }
                    $img .= ">";
                }
				$content = str_replace($match [0], $img, $content);
			}
		}
		return $content;
	}
}