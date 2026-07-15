<?php
Koshkil::usesModel("idiomas");
/**
 * Provides multi-language translation support for models.
 *
 * This trait enables models to have translations in multiple languages,
 * automatically managing translation records and retrieving them based on session language.
 */
trait TTranslatableTrait {

    /**
     * Name of the parent translation record field.
     *
     * @var string
     */
    public $translationParent="trn_parent";

    /**
     * Event handler to set up translation fields in the table structure.
     *
     * @return void
     */
    public function translatable_event_setupTableStructure() {
        if ($this->table->hasField('idi_codigo') && $this->isFillable("idi_codigo") && $this->table->hasField($this->translationParent) && $this->isFillable($this->translationParent)) return;
        if (!$this->table->hasField('idi_codigo')) {
            $this->table->belongsTo("idiomas");
        }
        if (!$this->table->hasField($this->translationParent)) {
            $this->table->integer($this->translationParent,11,false,'0');
        }
        if (!$this->isFillable("idi_codigo")) {
            $this->fillable=array_merge($this->fillable,["idi_codigo"]);
        }
        if (!$this->isFillable($this->translationParent)) {
            $this->fillable=array_merge($this->fillable,[$this->translationParent]);
        }
    }

    /**
     * Event handler to delete all translations when the main record is deleted.
     *
     * @return void
     */
    public function translatable_event_delete() {
        $className=get_class($this);
	    $className::where($this->translationParent,$this->{$this->primaryKeyColumn})->noEvents()->delete();
    }

    /**
     * Event handler to automatically retrieve translated version based on session language.
     *
     * @return mixed Translated record or original record if no translation found.
     */
    public function translatable_event_getrecord() {
        $record=func_get_arg(0);

        $language=Koshkil::$controller->Session->read("Language.abbreviature");
        if(Koshkil::$controller->Session->read("Translations.disabled")) return $record;

        if (!$language)
            return $record;
        $lang=TMIdiomas::alias('idi')->noEvents()->where('idi_abrev',$language)->first();
        $translated=$record->translation($lang->idi_codigo);
        $retVal=($translated?$translated:$record);
        return $retVal;
    }

    /**
     * Get the translation of this record for a specific language.
     *
     * @param int|string $idi_codigo Language ID or abbreviation.
     * @return mixed Translated record or null if not found.
     */
    public function translation($idi_codigo) {
        if ($idi_codigo=='es' || $idi_codigo=='0') {
            return $this;
        } else {
            //dump_var($idi_codigo);
        }
        $className=get_class($this);
        $instance=new $className();
        if (!is_numeric($idi_codigo)) {
            if ($this->hasAttribute('usr_codigo'))
                $idioma=TMIdiomas::alias('i')->belongsToUser($this->usr_codigo)->where('idi_abrev',$idi_codigo)->first();
            else
                $idioma=TMIdiomas::where('idi_abrev',$idi_codigo)->first();

            if($idioma){
                $idi_codigo=$idioma->idi_codigo;
            } else
                return null;
        }
		$translated=$instance->initBuilder()->builder()->noEvents(true,$className)
            ->where($this->translationParent,$this->recordId())
			->where("idi_codigo",$idi_codigo)
            ->first();


        return $translated;
	}

    /**
     * Get a field value with table prefix applied.
     *
     * @param string $fieldName Field name without prefix.
     * @return mixed Field value.
     */
    public function getField($fieldName) {
        if ($this->tablePrefix) {
            if (substr($this->tablePrefix,-1)!='_')
                $this->tablePrefix.='_';
            $fieldName="{$this->tablePrefix}{$fieldName}";
        }
        return $this->{$fieldName};
    }

    /**
     * Get all translations of this record.
     *
     * @return mixed Collection of translation records.
     */
    public function getTranslations() {
        $className=get_class($this);
		return $className::alias('main')
            ->joinUsing(TMIdiomas::alias('idi'),'idi_codigo')
            ->noEvents(Koshkil::$controller->Session->read("Translations.disabled"))
            ->where($this->translationParent,$this->{$this->primaryKeyColumn})
			->get();
    }

    /**
     * Filter query to only main language records (not translations).
     *
     * @param string $mainAlias Optional table alias.
     * @return mixed Query builder instance.
     */
    public function mainLanguage($mainAlias="") {
        $static = !(isset($this) && get_class($this) == __CLASS__);
        if(!$static) {
            $instance=$this;
        } else {
            $instance=new static;
            $instance->setClassName(get_class($instance));
        }
        return $instance->where(($mainAlias?$mainAlias.'.':'').'idi_codigo IS NULL')->where(($mainAlias?$mainAlias.'.':'').$instance->translationParent,0);
    }
}
