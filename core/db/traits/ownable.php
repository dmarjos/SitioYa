<?php
Koshkil::usesModel("usuarios");
/**
 * Provides user ownership functionality for models.
 *
 * This trait automatically associates records with users and provides methods
 * to filter records by owner and check ownership permissions.
 */
trait TOwnableTrait {

    /**
     * Event handler to set up the usr_codigo field in the table structure.
     *
     * @return void
     */
    public function ownable_event_setupTableStructure() {
        if ($this->table->hasField('usr_codigo') && $this->isFillable("usr_codigo")) return;
        if (!$this->table->hasField('usr_codigo')) {
            $this->table->belongsTo("usuarios");
        }
        if (!$this->isFillable("usr_codigo")) {
            $this->fillable=array_merge($this->fillable,["usr_codigo"]);
        }
    }

    /**
     * Event handler to assign the current user as owner when creating a record.
     *
     * @param mixed $record The newly created record.
     * @return mixed The updated record.
     */
    public function ownable_event_create($record) {
        $record->fill(['usr_codigo'=>Koshkil::$controller->usuario->usr_codigo])->update();
        return $record;
    }

    /**
     * Create a new record with the current user as owner.
     *
     * @param array $data Record data.
     * @param array $tempFillable Temporarily fillable fields.
     * @return mixed Created record.
     */
    public static function createNode($data,$tempFillable=[]) {
        $instance = new static;
		if ($instance->readOnly) return;

        $data=array_merge($data,array(
            'usr_codigo'=>Koshkil::$controller->usuario->usr_codigo
        ));
        return parent::create($data,$tempFillable);
    }

    /**
     * Create a new record with a specific user as owner.
     *
     * @param array $data Record data (must include usr_codigo).
     * @param array $tempFillable Temporarily fillable fields.
     * @return mixed Created record.
     */
    public function createWithUser($data,$tempFillable=[]) {
        $record=self::create($data,$tempFillable);
        $record->fill(['usr_codigo'=>$data["usr_codigo"]])->update();
        return $record;
    }

    /**
     * Filter records to those strictly owned by a specific user.
     *
     * @param int|null $usr_codigo User ID (defaults to current user).
     * @param string|null $alias Table alias.
     * @return mixed Query builder instance.
     */
    public function strictlyBelongsToUser($usr_codigo=null,$alias=null) {
        if(!$usr_codigo) {
            $usr_codigo=Koshkil::$controller->usuario->usr_codigo;
        }

        $static = !(isset($this) && get_class($this) == __CLASS__);
        if(!$static) {
            return $this->where(($alias?$alias.".":"").'usr_codigo',$usr_codigo);
        } else {
            $instance=self::where(($alias?$alias.".":"").'usr_codigo',$usr_codigo);
            return $instance;
        }
    }

    /**
     * Filter records to those owned by a user or their parent/children.
     *
     * @param int|null $usr_codigo User ID (defaults to current user).
     * @param string|null $alias Table alias.
     * @param string|null $className Class name.
     * @return mixed Query builder instance.
     */
    public function belongsToUser($usr_codigo=null,$alias=null,$className=null) {
        $static = !(isset($this) && get_class($this) == __CLASS__);
        if(Koshkil::$controller && !$usr_codigo) {
            $user=Koshkil::$controller->usuario;
            $usr_codigo=$user->usr_codigo;
            $usr_parent=$user->usr_parent;
        } else {
            $user=TMUsuarios::noEvents(true)->find($usr_codigo);
            $usr_parent=$user ? $user->usr_parent : 0;
        }

        if(!$static) {
            $instance=$this;
        } else {
            $instance=new static;
            $instance->setClassName(get_class($instance));
        }
        if(!$alias) {
            $alias="%%ALIAS%%";
        }
        if($usr_parent!=0) {
            $whereOwner="(belongs.usr_codigo='{$usr_parent}' or belongs.usr_codigo='{$usr_codigo}' or belongs.usr_parent='{$usr_parent}')";
        } else {
            $whereOwner="(belongs.usr_codigo='{$usr_codigo}' or belongs.usr_parent='{$usr_codigo}')";
        }

        return $instance->join(TMUsuarios::alias('belongs'),$alias.'.usr_codigo=belongs.usr_codigo','inner')
            ->where($whereOwner);
    }

    /**
     * Check if this record belongs to the current user or their family.
     *
     * @return bool True if the record is owned by the current user or related users.
     */
    public function isMine() {
        $usr_codigo=Koshkil::$controller->usuario->usr_codigo;
        $usr_parent=Koshkil::$controller->usuario->usr_parent;

        Koshkil::getDatabase()->execute("SET @@group_concat_max_len = 1048576");
		if ($usr_parent=='0') {
            $users=TMUsuarios::select("GROUP_CONCAT(usr_codigo SEPARATOR ',') as usr_list")->where('usr_parent',$usr_codigo)->first();
            $allowedUsers=explode(",",$users->usr_list);
            $allowedUsers[]=$usr_codigo;
		} else {
            $users=TMUsuarios::select("GROUP_CONCAT(usr_codigo SEPARATOR ',') as usr_list")
                ->where('usr_parent',$usr_parent)
                ->where('usr_codigo','<>',$usr_codigo)
                ->first();
            $allowedUsers=explode(",",$users->usr_list);
            $allowedUsers[]=$usr_codigo;
            $allowedUsers[]=$usr_parent;
		}
        Koshkil::getDatabase()->execute("SET @@group_concat_max_len = 1024");
        return in_array($this->usr_codigo,$allowedUsers);
    }

    /**
     * Get the ultimate owner (parent) of this record.
     *
     * @return mixed User record representing the owner.
     */
    public function owner() {
        $user=TMUsuarios::find($this->usr_codigo);
        if ($user->usr_parent!='0') {
            $user=TMUsuarios::find($user->usr_parent);
        }
        return $user;
    }
}
