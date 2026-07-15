<?php
/**
 * Provides ordering/sorting functionality for model records.
 *
 * This trait enables models to maintain an order index and provides methods
 * to move records up/down in the sort order.
 */
trait TOrderableTrait {

    /**
     * Name of the order index field column.
     *
     * @var string
     */
    protected $orderField="idx_order";

    /**
     * Event handler to set up the order field in the table structure.
     *
     * @return void
     */
    public function orderable_event_setupTableStructure() {
        $this->fillable=array_merge($this->fillable,[$this->orderField]);
        $this->table->integer($this->orderField,11,false,'0');
	}

    /**
     * Event handler to assign the next available index when creating a record.
     *
     * @param mixed $record The newly created record.
     * @return mixed The updated record.
     */
    public function orderable_event_create($record) {
        if($record->builder()->hasEventsEnabled()) {
            $record->fill([$this->orderField=>$record->nextIndex()])->update();
        }
        return $record;
    }

    /**
     * Get the orderField name.
     */
    public function getOrderField() {
        return $this->orderField;
    }
    
    /**
     * Get the current order index of this record.
     *
     * @return int Current index value.
     */
    public function currentIndex() {
        return $this->{$this->orderField};
    }

	/**
	 * Move this record up one position in the order.
	 *
	 * @return void
	 */
	public function indexUp() {
        $tableName=$this->tableName();
		$newIndex=$this->currentIndex()-1;
		if ($newIndex==0) return;
		$users=Koshkil::$controller->usuario->siblingOrChildren();

        $conditions=[
            "{$this->orderField}='{$newIndex}'"
        ];
        if ($this->hasField("usr_codigo")) {
            $users=Koshkil::$controller->usuario->siblingOrChildren();
            $conditions[]=" usr_codigo in ('".implode(", ",$users)."')";
        }
        if(method_exists($this,'indexConditions')) {
            $conditions[]=$this->indexConditions();
        }

        //        dump_var($users);
        Koshkil::getDatabase()->execute("update {$tableName} set {$this->orderField}={$this->orderField}+1 where " . implode(' AND ', $conditions));

		$this->{$this->orderField}=$newIndex;
		$this->update();
	}

	/**
	 * Get the next available index for a new record.
	 *
	 * @return int Next index value.
	 */
	public function nextIndex() {
        $newIndex=$this->maxIndex() + 1;
		return $newIndex;

	}

    public function maxIndex() {

        $tableName=$this->tableName();
        $orderField=$this->orderField;
        $instance = $this;
    
        $conditions=[];
        if ($instance->hasField("usr_codigo")) {
            $users=Koshkil::$controller->usuario->siblingOrChildren();
            $conditions[]=" usr_codigo in ('".implode("', '",$users)."')";
        }
        if(method_exists($instance, 'indexConditions')) {
            $conditions[]=$instance->indexConditions();
        }

        $users=Koshkil::$controller->usuario->siblingOrChildren();
        $rec=Koshkil::getDatabase()->getRow("select max({$orderField}) as ultimo from {$tableName}" . ($conditions ? " where " . implode(' AND ', $conditions) : ''));
        $maximo=$rec["ultimo"];
        return $maximo;
    }

	/**
	 * Move this record down one position in the order.
	 *
	 * @return void
	 */
	public function indexDown() {
        $tableName=$this->tableName();
        if (!$users=Koshkil::$controller->usuario) return;

        $maximo=$this->maxIndex();

		$newIndex=$this->currentIndex()+1;
		if ($newIndex>$maximo) return;

        $conditions=[
            "{$this->orderField}='{$newIndex}'"
        ];

        if ($this->hasField("usr_codigo")) {
            $users=Koshkil::$controller->usuario->siblingOrChildren();
            $conditions[]=" usr_codigo in ('".implode(", ",$users)."')";
        }
        
        if(method_exists($this,'indexConditions')) {
            $conditions[]=$this->indexConditions();
        }

        $extraConditions="";
        if(method_exists($this,'indexConditions')) {
            $extraConditions=" AND ".$this->indexConditions();
        }

		Koshkil::getDatabase()->execute("update {$tableName} set {$this->orderField}={$this->orderField}-1 where " . implode(' AND ', $conditions));

		$this->{$this->orderField}=$newIndex;
		$this->update();
	}

    /**
     * Get the current order index of this record.
     *
     * @return int Current index value.
     */
    public function getOrderIndex() {
        return $this->currentIndex();
    }

     /**
     * Set a new order index for this record.
     *
     * Adjusts the order of other records accordingly.
     *
     * @param int $newIndex The new index to set.
     * @return int The updated index value.
     */
    public function setOrderIndex($newIndex) {
        $tableName=$this->tableName();
        if (!$users=Koshkil::$controller->usuario) return;

        $maximo=$this->maxIndex();
        if ($newIndex<1) $newIndex=1;
        if ($newIndex>$maximo) $newIndex=$maximo;

        $currentIndex = $this->currentIndex();
        if ($newIndex == $currentIndex) {
            return $currentIndex;
        }

        $conditions = [];
        if ($this->hasField("usr_codigo")) {
            $users=Koshkil::$controller->usuario->siblingOrChildren();
            $conditions[]=" usr_codigo in ('".implode("', '",$users)."')";
        }
        
        if(method_exists($this,'indexConditions')) {
            $conditions[]=$this->indexConditions();
        }

        if ($newIndex < $currentIndex) {
            // Moving up
            Koshkil::getDatabase()->execute("update {$tableName} set {$this->orderField}={$this->orderField}+1 where {$this->orderField} >= {$newIndex} AND {$this->orderField} < {$currentIndex} AND " . implode(' AND ', $conditions));
        } elseif ($newIndex > $currentIndex) {
            // Moving down
            Koshkil::getDatabase()->execute("update {$tableName} set {$this->orderField}={$this->orderField}-1 where {$this->orderField} <= {$newIndex} AND {$this->orderField} > {$currentIndex} AND " . implode(' AND ', $conditions));
        }
        
        $this->fill([$this->orderField=>$newIndex])->update();

        return $newIndex;
    }
}
