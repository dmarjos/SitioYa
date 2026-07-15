<?php
/**
 * Provides hierarchical tree structure functionality for models.
 *
 * This trait enables models to form parent-child relationships, creating tree structures
 * with methods to traverse, create, and manage hierarchical data.
 */
trait THierarchyTrait {

    /**
     * Name of the parent field column.
     *
     * @var string
     */
    protected $parentField="hrc_parent";

    /**
     * Name of the text display field column.
     *
     * @var string
     */
    protected $textField="hrc_text";

    /**
     * Event handler to set up the parent field in the table structure.
     *
     * @return void
     */
    public function hierarchy_event_setupTableStructure() {
        $this->fillable=array_merge($this->fillable,[$this->parentField]);
        $this->table->integer($this->parentField,11,false,'0');
	}

    /**
     * Event handler to load children when retrieving a record.
     *
     * @param mixed $record The retrieved record.
     * @return mixed|null The record with children loaded.
     */
    public function hierarchy_event_getrecord($record) {
        if(!$record) return null;
        $record->children=static::noEvents()->where($record->getParentField(),$record->recordId())->get();
        //dump_var(["------------",$record->getParentField(),$record->recordId(),$record,"----------"]);
        return $record;
    }

    /**
     * Create a new root node (parent = 0).
     *
     * @param array $data Record data.
     * @param array $tempFillable Temporarily fillable fields.
     * @return mixed Created record.
     */
    public static function create($data,$tempFillable=[]) {
        $instance = new static;
		if ($instance->readOnly) return;

        $data=array_merge($data,array(
            $instance->parentField=>'0',
        ));
        return parent::create($data,$tempFillable);
    }

    /**
     * Query for all root nodes (records with no parent).
     *
     * @return mixed Query builder instance.
     */
    public static function roots() {

        $static = !(isset($this) && get_class($this) == __CLASS__);
        if(!$static) {
            return $this->where($this->parentField,'0');
        } else {
            $instance = new static;
            return $instance->where($instance->parentField,'0');
        }

    }

    /**
     * Get the name of the parent field.
     *
     * @return string Parent field name.
     */
    public function getParentField() {
        return $this->parentField;
    }

    /**
     * Get the parent ID of this record.
     *
     * @return mixed Parent record ID.
     */
    public function getParentId() {
        $id=$this->{$this->getParentField()};
        return $id;
    }

    /**
     * Check if this record is a root node.
     *
     * @return bool True if root, false otherwise.
     */
    public function isRoot() {
        return $this->{$this->getParentField()}=='0';
    }

    /**
     * Check if this record is a child node.
     *
     * @return bool True if child, false otherwise.
     */
    public function isChild() {
        return !$this->isRoot();
    }

    /**
     * Get the root ancestor of this record.
     *
     * @return mixed The root record.
     */
    public function getRoot() {
        $parentId = $this->getParentId();

        if ( !is_null($parentId) && $currentParent = static::find($parentId) ) {
          return $currentParent->getRoot();
        } else {
          return $this;
        }
    }

    /**
     * Get the parent record of this node.
     *
     * @return mixed Parent record or null.
     */
    public function getParent() {
        $parent=static::noEvents(true,get_class($this))->where($this->primaryKeyColumn,$this->getParentId())->first();
        return $parent;
    }

    /**
     * Get all records in tree structure starting from a parent.
     *
     * @param int $parent Parent ID to start from (default: 0 for roots).
     * @return mixed Collection of records with children loaded.
     */
    public static function all($parent=0) {
        $static = !(isset($this) && get_class($this) == __CLASS__);
        if ($static) {
            $instance=new static;
            $retVal=static::where($instance->getParentField(),$parent)->get();
        } else {
            $retVal=$this->where($this->getParentField(),$parent)->get();
        }
        foreach($retVal as $key=>$node) {
            $node->children=static::all($node->recordId());
            $retVal->addItem($node,$key);
        }
        return $retVal;
    }

    /**
     * Create a new record as a child of this node.
     *
     * @param array $data Record data.
     * @return mixed Created record.
     */
    public function createAsChild($data) {
        $instance = new static;
		if ($instance->readOnly) return;

        $data=array_merge($data,array(
            $instance->getParentField()=>$this->recordId(),
        ));
        //dump_var($data);
        return parent::create($data);
    }

    /**
     * Make this node a root by setting its parent to 0.
     *
     * @return void
     */
    public function makeRoot() {
        $instance = new static;
		if ($instance->readOnly) return;
        $this->fill([$instance->getParentField()=>0])->update();
    }

    /**
     * Make this node a child of another node.
     *
     * @param mixed $parentNode The parent node.
     * @return void
     */
    public function makeChildOf($parentNode) {
        $instance = new static;
		if ($instance->readOnly) return;
        $this->fill([$instance->getParentField()=>$parentNode->recordId()])->update();
    }

    /**
     * Get all direct children of this node.
     *
     * @return mixed Collection of child records.
     */
    public function children() {

        $retVal=static::noEvents(true,get_class($this))->where($this->getParentField(),$this->recordId())->get();
        return $retVal;

    }

    public function setParentField($parentField) {
        $this->parentField = $parentField;
    }

    public function setTextField($textField) {
        $this->textField = $textField;
    }

    public function getTextField() {
        return $this->textField;
    }

}
