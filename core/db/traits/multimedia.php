<?php
Koshkil::Uses("sys.db.model");
Koshkil::Uses("sys.tools.utils.htmlUtils");
Koshkil::usesModel("galeria");
Koshkil::usesModel("users_uploads");

/**
 * Provides multimedia management functionality for models.
 *
 * This trait enables models to work with images, documents, videos, and audio files
 * through the gallery system. It handles file uploads, retrieval, and embedding in content.
 */
trait TMultimediaTrait {

    /**
     * Name of the description field for multimedia content.
     *
     * @var string|null
     */
    protected $descriptionField;

    /**
     * Group identifier for multimedia files.
     *
     * @var string|null
     */
    protected $group;

    /**
     * Gallery model class name for file management.
     *
     * @var string
     */
    protected $galleryModel="TMGaleria";

    /**
     * Event handler to delete all associated multimedia when the record is deleted.
     *
     * @return void
     */
    public function multimedia_event_delete() {
        foreach($this->files() as $imagen) {
            $imagen->delete();
        }
    }

    /**
     * Set the multimedia group identifier for this model instance.
     *
     * @param string $group Group identifier used to organize multimedia files.
     * @return void
     */
    public function setMultimediaGroup($group) {
        $this->group=$group;
    }

    /**
     * Get the multimedia gallery model for this model instance.
     *
     * @return string|null Gallery model class name used for managing multimedia files.
     */
    public function getGalleryModel() {
        return $this->galleryModel;
    }

    /**
     * Set the multimedia gallery model for this model instance.
     *
     * @param string $galleryModel Gallery model class name used for managing multimedia files.
     * @return void
     */
    public function setGalleryModel($galleryModel) {
        $this->galleryModel=$galleryModel;
    }

    /**
     * Get the multimedia group identifier for this model instance.
     *
     * @return string|null Group identifier used to organize multimedia files.
     */
    public function getMultimediaGroup() {
        return $this->group;
    }

    /**
     * Decode base64 content and fix image source paths.
     *
     * @param string $descripcion Base64 encoded description with images.
     * @return string Decoded description with corrected image paths.
     */
    public function base64Decode($descripcion) {
		$descripcion=base64_decode($descripcion);
        preg_match_all("/<img ([^>]*)>/si",$descripcion,$matches,PREG_SET_ORDER);
        foreach($matches as $match) {
			$attr=htmlUtils::getTagParameters($match[1]);
			$attr["src"]=Koshkil::getPath($attr["src"]);
            if($attr["data-src"]) $attr["data-src"]=Koshkil::getPath($attr["data-src"]);
			$descripcion=str_replace($match[1],htmlUtils::getAttrString($attr),$descripcion);
		}
		return $descripcion;
	}

    /**
     * Get documents associated with this record, optionally filtered by MIME type.
     *
     * @param string|bool $mime Optional MIME type filter.
     * @return mixed Collection of document records.
     */
    public function documentos($mime=false) {
        return $this->files('document',$mime);
    }

    /**
     * Get images associated with this record.
     *
     * @return mixed Collection of image records.
     */
    public function imagenes() {
        return $this->files('image');
    }

    /**
     * Get video embeds (YouTube, Vimeo, Google Drive) associated with this record.
     *
     * @return mixed Collection of video records.
     */
    public function videos() {
        return $this->multimedia(['youtube','vimeo','googledrive']);
    }

    /**
     * Get audio/sound files (SoundCloud) associated with this record.
     *
     * @return mixed Collection of sound records.
     */
    public function sonidos() {
        return $this->multimedia('souncloud');
    }

    /**
     * Get file attachments by type and optionally filtered by MIME type.
     *
     * @param string|array|bool $type Type(s) of files ('document', 'image', etc.).
     * @param string|bool $mime Optional MIME type filter.
     * @return mixed Collection of file records.
     */
    public function files($type=false,$mime=false) {
		if (!$type) $type=['document','image'];
		if (!is_array($type)) $type=[$type];

        $recordId=$this->recordId();
        if ($this->hasAttribute("idi_codigo")) {
            if ($this->idi_codigo!='0' && $this->{$this->translationParent}!='0') {
                $recordId=$this->{$this->translationParent};
            }
        }
        $galleryModel=$this->galleryModel;
        $qb=$galleryModel::where("gal_grupo",$this->group)
			->where("(cast(gal_relacionado as char)='".$recordId."' or (cast(gal_relacionado as char)='0' and gal_sesion='".session_id()."'))")
			->where('gal_tipo','in',$type)
			->order('gal_indice','asc');
        if ($mime!==false)
        $qb->where('gal_mime','like',"%{$mime}%");
		return $qb->get();
	}

    /**
     * Get embedded multimedia records by type (SoundCloud, Vimeo, YouTube, etc.).
     *
     * @param string|array|bool $type Type(s) of multimedia embeds.
     * @return mixed Collection of multimedia records.
     */
    public function multimedia($type=false) {
        if (!$type) $type=['soundcloud','vimeo','youtube'];
		if (!is_array($type)) $type=[$type];
        $recordId=$this->recordId();
        if ($this->hasAttribute("idi_codigo")) {
            if ($this->idi_codigo!='0' && $this->{$this->translationParent}!='0') {
                $recordId=$this->{$this->translationParent};
            }
        }
        $galleryModel=$this->galleryModel;
		return $galleryModel::where("gal_grupo",$this->group)
			->where("(cast(gal_relacionado as char)='".$recordId."' or (cast(gal_relacionado as char)='0' and gal_sesion='".session_id()."'))")
			->where('gal_tipo','in',$type)
			->order('gal_indice','asc')
			->get();
	}

    /**
     * Get structured information about all multimedia types attached to this record.
     *
     * @return array Associative array with keys: images, documents, videos, sounds.
     */
    public function multimediaInfo() {
        $retVal=[];
        $retVal["images"]=$this->imagenes('image');
        $retVal["documents"]=$this->imagenes('document');
        $retVal["videos"]=$this->multimedia(['youtube','vimeo']);
        $retVal["sounds"]=$this->multimedia('soundcloud');
    }

    /**
     * Parse the description field into segments of text, images, documents, and videos.
     *
     * @return array Associative array of segments (seg_N_txt, seg_N_img, seg_N_doc, seg_N_vid).
     */
    public function multimediaSegments(){
        $cuerpo=$this->{$this->descriptionField};
		$partes=preg_split("/(<img[^>]*data-type=\"[^\"]+\"[^>]*>)/",$cuerpo,-1,PREG_SPLIT_DELIM_CAPTURE);
		$segmentos=[];
    	$segmento=0;
    	foreach($partes as $str) {
			$str=trim($str);
    		if (empty($str)) continue;
    		$segmento++;
			if (substr($str,0,5)=="<img ") {
				$parsedHtml=htmlUtils::parseTag($str);
				switch ($parsedHtml["attributes"]["data-type"]) {
					case 'image':
                        $segmentos["seg_{$segmento}_img"]=$parsedHtml["attributes"]["data-src"];
                        break;
                    case 'document':
                        $segmentos["seg_{$segmento}_doc"]=$parsedHtml["attributes"]["data-src"];
                        break;
                    case 'video':
                        $segmentos["seg_{$segmento}_vid"]=$parsedHtml["attributes"]["data-src"];
                        break;
				}
			} else {
				/**
				 * Process standalone image placeholders in content (e.g., [imagen:1]).
				 *
				 * @param string $segmento Content segment.
				 * @return string Processed segment with image tags.
				 */
    			preg_match_all("/(<p([^>]*)>(.*)<\/p>)/Usi",$str,$matches,PREG_SET_ORDER);
    			if ($matches) {
    				$paragraphs=[];
	    			foreach($matches as $match) {
	    				$paragraphs[]="<p>".trim(strip_tags($match[3],'<a><b><i>'))."</p>";
	    			}
	    			$str=implode("",$paragraphs);
	    			$segmentos["seg_{$segmento}_txt"]=$str;
    			} else {
    				$segmentos["seg_{$segmento}_txt"]="<p>".trim(strip_tags($str,'<a><b><i>'))."</p>";
				}
    		}
    	}
        foreach($segmentos as &$segmento) {
            $segmento=$this->processStandaloneImages($segmento);
        }
		return $segmentos;
	}

	/**
	 * Process standalone image placeholders in content (e.g., [imagen:1]).
	 *
	 * @param string $segmento Content segment.
	 * @return string Processed segment with image embeds.
	 */
    private function processStandaloneImages($segmento) {
        $images=$this->imagenes();
    	preg_match_all("~\[imagen:([0-9]+)\]~si",$segmento,$matches,PREG_SET_ORDER);
		/**
		 * Process standalone document placeholders in content (e.g., [documento:1]).
		 *
		 * @param string $segmento Content segment.
		 * @return string Processed segment with document links.
		 */
    	foreach($matches as $match) {
    		$match[1]=intval(trim($match[1]))-1;
    		if ($match[1]<0) continue;
    		if (isset($images[$match[1]])) {
    			$replacement='<img src="'.$images[$match[1]]->fullPath().'" style="float: left;"/>';
			} else {
				$replacement='';
			}
			$segmento=str_replace($match[0],$replacement,$segmento);
    	}
    	return $segmento;
    }

    /**
     * Process standalone document placeholders in content (e.g., [documento:1]).
     *
     * @param string $segmento Content segment.
     * @return string Processed segment with document links.
     */
    private function processStandaloneDocuments($segmento) {
        $images=$this->documentos();
    	preg_match_all("~\[documento:([0-9]+)\]~si",$segmento,$matches,PREG_SET_ORDER);
    	foreach($matches as $match) {
    		$match[1]=intval(trim($match[1]))-1;
    		if ($match[1]<0) continue;
    		if (isset($images[$match[1]])) {
                $doc=$images[$match[1]];
    			$replacement='<a href="'.$doc->fullPath().'"><i class="fa '.$doc->getThumb(true).'"></i>&nbsp;'.$doc->gal_titulo?$doc->gal_titulo:$doc->gal_archivo.'</a>';
			} else
				$replacement='';

			$segmento=str_replace($match[0],$replacement,$segmento);
    	}
    	return $segmento;
    }

    /**
     * Process standalone video placeholders in content (e.g., [video:1]).
     *
     * @param string $segmento Content segment.
     * @return string Processed segment with video tags.
     */
    private function processStandaloneVideos($segmento) {
        $images=$this->videos();
    	preg_match_all("~\[video:([0-9]+)\]~si",$segmento,$matches,PREG_SET_ORDER);
    	foreach($matches as $match) {
    		$match[1]=intval(trim($match[1]))-1;
    		if ($match[1]<0) continue;
    		if (isset($images[$match[1]])) {
    			$replacement='<video src="'.$images[$match[1]]->fullPath().'" style="float: left;"/>';
			} else
				$replacement='';

			$segmento=str_replace($match[0],$replacement,$segmento);
    	}
    	return $segmento;
    }

}
