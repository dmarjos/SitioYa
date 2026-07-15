<?php
Koshkil::Uses('sys.tools.inflector');
Koshkil::Uses('sys.db.schema.traits.SchemaDefinitionsTrait');
Koshkil::Uses('sys.db.schema.traits.SchemaColumnTypesTrait');
Koshkil::Uses('sys.db.schema.traits.SchemaRelationsTrait');
Koshkil::Uses('sys.db.schema.traits.SchemaKeysTrait');
Koshkil::Uses('sys.db.schema.traits.SchemaColumnsTrait');

/**
 * Represents a database table schema.
 *
 * Provides a fluent interface for defining table structure including columns,
 * keys, relationships, and database-specific settings.
 */
class Table {
    use SchemaDefinitionsTrait,
        SchemaColumnTypesTrait,
        SchemaRelationsTrait,
        SchemaKeysTrait,
        SchemaColumnsTrait;
        
    /** 
     * The parent model that owns this table
     * 
     * @var $parentModel The parent model instance.
     */
    private $parentModel;

    /** 
     * Name of the database table 
     * 
     * @var string $tableName Name of the table.
     */
    protected string $tableName;

    /**
     * Structure of the table including fields and keys.
     * 
     * @var array $structure Array with 'fields' and 'keys' definitions.
     */
    private array $structure = ['fields' => [], 'keys' => []];

    /**
     * Database table settings.
     *
     * @var string $collate Collation setting for the table.
     * @var string $engine Storage engine for the table.
     * @var string $charset Character set for the table.
     */
    private string $collate = "latin1_spanish_ci";
    private string $engine = "InnoDB";
    private string $charset = "latin1";
    
    /**
     * Relationships with other tables.
     * 
     * @var array $belongsTo Tables this table belongs to.
     * @var array $hasMany Tables that have many records related to this table.
     * @var array $hasOne Tables that have one record related to this table.
     */
    private array $belongsTo = [];
    private array $hasMany = [];
    private array $hasOne = [];

    /**
     * Cache for storing accessed relations.
     */
    private array $_cache = [];

    /**
     * Name of the primary key column.
     */
    private ?string $primaryKey = null;
    
    /**
     * Initialize a new table schema.
     *
     * @param string $tableName Name of the database table.
     */
    public function __construct($tableName, $parentModel = null) {
        $this->tableName = $tableName;
        $this->parentModel = $parentModel;
        if (Configure::check('Database.Settings.collate')) {
            $this->collate = Configure::read('Database.Settings.collate');
        }
        if (Configure::check('Database.Settings.engine')) {
            $this->engine = Configure::read('Database.Settings.engine');
        }
        if (Configure::check('Database.Settings.charset')) {
            $this->charset = Configure::read('Database.Settings.charset');
        }
    }

    /**
     * Get the complete table structure definition.
     *
     * @return array Structure with 'fields' and 'keys' arrays.
     */
    public function getStructure() {
        return $this->structure;
    }

    /**
     * Set the complete table structure definition.
     *
     * @param array $structure Structure with 'fields' and 'keys' arrays.
     */
    public function setStructure($structure) {
        $this->structure = $structure;
    }

    /**
     * Get the complete table structure definition.
     *
     * @return array Structure with 'fields' and 'keys' arrays.
     */
    public function getFullStructure() {
        return [
            "fields" => $this->structure['fields'],
            "keys" => $this->structure['keys'],
            "initial_records" => $this->structure['initial_records'] ?? [],
            "hasOne" => $this->hasOne,
            "hasMany" => $this->hasMany,
            "belongsTo" => $this->belongsTo,
            "behaviors" => $this->parentModel->getBehaviors(),
            "translationParent" => $this->parentModel->translationParent,
            "tablePrefix" => $this->parentModel->getTablePrefix(),
            "orderField" => method_exists($this->parentModel, 'getOrderField') ? $this->parentModel->getOrderField() : null,
            "parentField" => method_exists($this->parentModel, 'getParentField') ? $this->parentModel->getParentField() : null,
            "textField" => method_exists($this->parentModel, 'getTextField') ? $this->parentModel->getTextField() : null,
            "multimediaGroup" => method_exists($this->parentModel, 'getMultimediaGroup') ? $this->parentModel->getMultimediaGroup() : null,
            "galleryModel" => method_exists($this->parentModel, 'getGalleryModel') ? $this->parentModel->getGalleryModel() : null,
        ];
    }

    /**
     * Set the complete table structure definition.
     *
     * @param array $structure Structure with 'fields' and 'keys' arrays.
     */
    public function setFullStructure($structure) {
        $this->structure = [
            "fields" => $structure['fields'],
            "keys" => $structure['keys']
        ];
        if ($structure['initial_records']) {
            $this->structure['initial_records'] = $structure['initial_records'];
        }
        if ($structure['hasOne']) {
            $this->hasOne = $structure['hasOne'];
        }
        if ($structure['hasMany']) {
            $this->hasMany = $structure['hasMany'];
        }
        if ($structure['belongsTo']) {
            $this->belongsTo = $structure['belongsTo'];
        }
        if ($structure['behaviors']) {
            $this->parentModel->setBehaviors($structure['behaviors']);
        }
        if ($structure['translationParent']) {
            $this->parentModel->translationParent = $structure['translationParent'];
        }
        if ($structure['tablePrefix']) {
            $this->parentModel->setTablePrefix($structure['tablePrefix']);
        }
        if ($structure['orderField'] && method_exists($this->parentModel, 'setOrderField')) {
            $this->parentModel->setOrderField($structure['orderField']);
        }
        if ($structure['textField'] && method_exists($this->parentModel, 'setTextField')) {
            $this->parentModel->setTextField($structure['textField']);
        }
        if ($structure['parentField'] && method_exists($this->parentModel, 'setParentField')) {
            $this->parentModel->setParentField($structure['parentField']);
        }
        if ($structure['multimediaGroup'] && method_exists($this->parentModel, 'setMultimediaGroup')) {
            $this->parentModel->setMultimediaGroup($structure['multimediaGroup']);
        }
        if ($structure['galleryModel'] && method_exists($this->parentModel, 'setGalleryModel')) {
            $this->parentModel->setGalleryModel($structure['galleryModel']);
        }
    }

    /**
     * Define initial records to be inserted when the table is created.
     *
     * @param array $records Array of associative arrays representing rows.
     * @return $this
     */
    public function initialRecords($records) {
        $this->structure['initial_records'] = $records;
        return $this;
    }


}