<?php
Koshkil::uses('sys.web.Rest.RestProvider');
Koshkil::UsesModel('noticias.noticias');
Koshkil::UsesModel('noticias.categorias');
Koshkil::UsesModel('noticias.etiquetas');

class ManagerApiController extends RestProvider {

    public function obtenerNoticiasPorCategoria() {
        return $this->obtenerNoticias();
    }

    public function obtenerNoticias() {
        $request=Configure::read('Api.Request.Parameters');
        $apiUser=Configure::read('Api.Login.User');

		$qbNoticias=TMNoticias::alias('n')->mainLanguage('n')
            ->belongsToUser($apiUser['usr_codigo'],'n')
            ->select(array("n.*","concat(u.usr_nombre,' ',u.usr_apellido) as usr_nombre"))
			->join(TMCategorias::alias('c'),"n.cat_codigo=c.cat_codigo")
            ->join(TMUsuarios::alias('u'),"n.usr_codigo=u.usr_codigo")
			->where('not_estado','1')
			;
            
        if ($request['order'] && is_array(@json_decode($request['order'],true))) {
            foreach(json_decode($request['order'],true) as $field=>$direction) {
                $qbNoticias->order($field,$direction);
            }
        } else {
            $qbNoticias->order('not_fecha_publicacion','desc')
                ->order('not_fecha','desc');
        }
    
        if ($request['special']) {
            $qbNoticias->where('not_destacada','1');
        }

		if ($request["limit"]) {
            $offset=0;
            if ($request["offset"]) {
                $offset=$request["offset"];
            }
			$qbNoticias->offset($offset)->take($request["limit"]);
		}

        $request["single_record"]=false;
        if (isset($request ["news_id"])) {
			$qbNoticias->where("n.not_codigo",$request["news_id"]);
            $request["single_record"]=true;
            if ($request["quantity"]>0) {
                $qbNoticias->take($request["quantity"]);
            }
		} else if (isset($request["news_url"])) {
            $request["single_record"]=true;

            $getNewsbyURLQB=TMNoticias::alias('n')->belongsToUser($apiUser['usr_codigo'],'n')
                ->alias("n")
                ->where('n.not_url',$request["news_url"]);

            if($request["language"]) {
                $idi_codigo=$request["language"];
                if (!is_numeric($idi_codigo)) {
                    $idioma=TMIdiomas::alias('i')->belongsToUser($this->usr_codigo)->where('idi_abrev',$idi_codigo)->first();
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
		} elseif (isset($request ["category_id"])) {
			$idsCategorias = $this->getCategoryTree($request ["category_id"]);
            $qbNoticias->where("n.cat_codigo","in",$idsCategorias);
        } else if (isset($request ["exclude_category_id"] )) {
            $qbNoticias->where("c.cat_codigo","not in",json_decode($request["exclude_category_id"],true));
		} else if (isset($request ["category_url"] )) {
            $qbNoticias->where("c.cat_url",$request["category_url"]);
        } elseif (isset($request ["tag_id"])) {
            $qbNoticias->where("FIND_IN_SET('{$request ["tag_id"]}',n.not_etiquetas)");
        } else if (isset($request ["tag_url"] )) {
            $qbNoticias->select([
                    [
                        TMEtiquetas::alias('nt')
                            ->select("CONCAT('|',GROUP_CONCAT(tag_url SEPARATOR '|'),'|')")
                            ->where('FIND_IN_SET(nt.tag_codigo, REPLACE(REPLACE(REPLACE(n.not_etiquetas,\'[\',\'\'),\']\',\'\'),\'"\',\'\'))'),
                            "news_tags"
                    ]
                ])
                ->having("news_tags",'LIKE',"%|{$request["tag_url"]}|%");
        }
        if ($request["query"]) {
            // WITH QUERY EXPANSION
            $qbNoticias->select("(match(not_titulo,not_contenido) against ('{$request["query"]}' WITH QUERY EXPANSION)) as relevance")
                ->where("(match(not_titulo,not_contenido) against ('{$request["query"]}' WITH QUERY EXPANSION)>=1)");
            ;
        }
        if($request["single_record"]) {
            $noticia=$qbNoticias->first();
            $retVal["news"] = $this->getNewsInfo($noticia,$request);
        } else {
            if ($request["limit"]) {
                $qbNoticias->take($request["limit"]);
            }
            if ($request["offset"]) {
                $qbNoticias->offset($request["offset"]);
            }
            $noticias=$qbNoticias->get();
            $retVal = array (
                "news" => array ()
            );
            foreach($noticias as $noticia) {
                $newsInfo=$this->getNewsInfo($noticia,$request);
                if (!$newsInfo) continue;
                $retVal["news"][]=$newsInfo;
            }
        }

		return $retVal;
    }

    private function getNewsInfo($noticia,$request) {
        if (!$noticia) return [];
        $categoria=$noticia->categoria;
        if ($request["language"]) {
            $noticiaTraducida=$noticia->translation($request["language"]);
            if (!$noticiaTraducida) return false;
            $categoriaTraducida=$categoria->translation($request["language"]);
        } else {
            $noticiaTraducida=$noticia;
            $categoriaTraducida=$categoria;
        }


		$excerpt = strip_tags ( $noticiaTraducida->not_bajada );
		if (!$excerpt) {
			$excerpt = substr ( strip_tags ( $noticiaTraducida->not_contenido ), 0, Koshkil::Get ( "MAX_TEXT_LENGTH" ) );
			if (! preg_match ( "/[0-9a-z]/si", substr ( $excerpt, - 1 ) ))
				$excerpt = substr ( $excerpt, 0, - 1 );
		}

		$record = array (
			"news_id" => $noticia->not_codigo,
			"news_title" => $noticiaTraducida->not_titulo,
			"news_author" => $noticia->usr_nombre,
			"search_relevance" => trim ( sprintf ( "%01.2f", $noticia->relevance)),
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
                ->belongsToUser($apiUser['usr_codigo'],'nt')
                ->where('idi_codigo',$noticiaTraducida->idi_codigo)
                ->where('tag_nombre',$tag)
                ->first();

            $record["news_tags"][]=[
                'tag_name'=>$etiqueta->tag_nombre,
                'tag_url'=>$etiqueta->tag_url,
            ];
        }

        $record["news_content"]=$this->processImagesURL($record["news_content"],$noticia->owner()->usr_codigo);
		if ($request["single_record"]) {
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
            else if ($apiUser['usr_ftp_url'])
                $imageFullPath="//{$apiUser['usr_ftp_url']}";

            $record ["news_cover_image"]=$imageFullPath . $noticia->imagenCabecera();
        }

        if ($request["shortVersion"]) {
            $retVal=$record;
            $record=[];
            foreach($retVal as $key=>$value) {
                if(in_array($key,$request["shortVersion"])) {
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
        if (!$user->hasFtp() || ($user->hasFtp() && !$apiUser['usr_ftp_url']))
            $imageFullPath="http".(Configure::read("SSL")!==false?"s":"")."://".$_SERVER ["SERVER_NAME"];
        else if ($apiUser['usr_ftp_url'])
            $imageFullPath="//{$apiUser['usr_ftp_url']}";

		foreach ($images as $image) {
			$imagePath=$imageFullPath.Koshkil::getPath ( "/resources/users-uploads/galleries/{$usr_codigo}/{$image["gal_grupo"]}/{$image["gal_archivo"]}" );
			$retVal[$id]=$imagePath;
			$id++;
		}
		return $retVal;
	}

    private function processImagesURL($content,$usr_codigo) {
		$content = str_replace("&quot;",'"',$content);
		preg_match_all ( "#<img ([^>]*)>#si", $content, $matches, PREG_SET_ORDER );
        $imageFullPath="";
        $user=Koshkil::$controller->usuario;
        if (!$user->hasFtp())
            $imageFullPath="http".(Configure::read("SSL")!==false?"s":"")."://".$_SERVER ["SERVER_NAME"];
        else if ($apiUser['usr_ftp_url'])
            $imageFullPath="//{$apiUser['usr_ftp_url']}";

		if ($matches) {
			foreach ( $matches as $match ) {
				$request = imagesUtils::getTagParameters ( $match [1] );
                if ($request["data-type"] && $request["data-type"]!="image") {
                    $imagePath=Koshkil::getPath ( "/resources/users-uploads/galleries/{$usr_codigo}/noticias/{$request["data-src"]}" );
                    $pathInfo=pathinfo($imagePath);
                    $documentIcon=$pathInfo["extension"];
                    $img='<a target="_blank" href="'.$imageFullPath.$imagePath.'"><img src="/resources/img/icons/'.$documentIcon.'.png"></a>';
                } else {
                    $img = "<img";
                    $imgAttr=[];
                    $class=false;
                    $classes=["img-responsive"];
                    foreach ( $request as $attr => $value ) {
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
				$content = str_replace ( $match [0], $img, $content );
			}
		}
		return $content;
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

}