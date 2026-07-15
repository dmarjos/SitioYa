<?php
Koshkil::Uses('sys.tools.utils.fileUtils');
/**
 * Database management utilities.
 *
 * Provides helpers used during development and migrations such as
 * listing tables and ensuring model table structures match the database.
 */
class Manager {

	/**
	 * Return a list of tables and a sample row count for each.
	 *
	 * @return array
	 */
	public static function getTables() {
		$db=Koshkil::getDatabase();
		$tables=$db->getRecords("show tables");
		$retVal=[];
		foreach($tables['data'] as $table) {
			$tableInfo=[
				'name'=>$table['Tables_in_'.Configure::read("Database.master.Name")]
			];
			$result=$db->getRecords('select * from '.$tableInfo['name']);
			$tableInfo['rows']=$result['records'];
			$retVal[]=$tableInfo;
		}
		KoshkilLog::debug('------ TABLAS: ',$retVal);
		return $retVal;
	}

	/**
	 * Ensure the given model's table exists and matches the defined structure.
	 * If `Database.AutoUpdateSchema` is enabled the table will be created or
	 * altered to match the model's structure.
	 *
	 * @param TModel $model
	 * @return bool True when the table is present and up-to-date.
	 */
	public static function checkTable($model) {
		$db=Koshkil::getDatabase();
		$structure=$model->getStructure();
		$tbl_name=$model->getTableName();
		foreach(["fields","keys"] as $section) {
			if (!isset($structure[$section])) return false;
		}

		$structureCheck=$structure;
		$columns=[];
		foreach($structure["fields"] as $fieldName=>$column) {
			$columnDef="`{$fieldName}` {$column["type"]}";
			if (isset($column["length"]) && !empty($column["length"])) $columnDef.="({$column["length"]})";
			if ($column["extra"]) $columnDef.=" ".$column["extra"];
			$columns[]=$columnDef;
		}
		$keys=[];
		$primaryKeyColumn=null;
		foreach($structure["keys"] as $keyDef) {
			if ($keyDef["primary"]) {
				$keys[]="PRIMARY KEY ({$keyDef["fields"]})";
				$primaryKeyColumn=$keyDef["fields"];
			} else if ($keyDef["foreign"]) {
				// Foreign keys are not implemented in MyISAM
				if ($keyDef["references"]["table"] instanceof Model) {
					$references = $keyDef["references"]["table"]->getTableName();
				} else {
					$references = $keyDef["references"]["table"];
				}
				$references .= "({$keyDef["references"]["field"]})";
				$fkName = $keyDef["key_name"] ?? "fk_{$tbl_name}_{$keyDef["fields"]}";
				if (!isset($keyDef["on_delete"])) {
					$keyDef["on_delete"]="NO ACTION";
				}
				if (!isset($keyDef["on_update"])) {
					$keyDef["on_update"]="NO ACTION";
				}
				$keys[] = "CONSTRAINT `ct_{$fkName}` FOREIGN KEY `{$fkName}` ({$keyDef["fields"]}) REFERENCES {$references} ON DELETE {$keyDef["on_delete"]} ON UPDATE {$keyDef["on_update"]}";
			} else if (strtolower($keyDef["key_type"]??'')!="fulltext"){
				$keys[]="KEY `{$keyDef["key_name"]}` ({$keyDef["fields"]})";
			} else {
				$keys[]="FULLTEXT KEY `{$keyDef["key_name"]}` ({$keyDef["fields"]})";
			}
		}
		$tableEngine = $model->getTable()->getTableEngine();
		$charset = $model->getTable()->getTableCharset();
		$collate = $model->getTable()->getTableCollate();
		$createTable="CREATE TABLE {$tbl_name} (".implode(", ",$columns).($keys?", ".implode(",",$keys):'').") ENGINE={$tableEngine} DEFAULT CHARSET={$charset} COLLATE {$collate};";
//		KoshkilLog::error("------ CHECK IF TABLE EXISTS: {$tbl_name}");
		$tableExists=$db->getRow("show tables like '{$tbl_name}'");
		if (!$tableExists) {
			try {
				$db->execute($createTable);
			} catch(Exception $e) {
				KoshkilLog::addLog("sql_error", "SQL ERROR:\n", $createTable);
			}
			$model->triggerEvent('tableCreated');
			if ($structure["initial_records"]) {
				$modelClass=get_class($model);
				$AutoUpdateSchema = Configure::read("Database.AutoUpdateSchema");
				Configure::write("Database.AutoUpdateSchema",false);
				foreach($structure["initial_records"] as $data) {
					$modelClass::create($data);
				}
				Configure::write("Database.AutoUpdateSchema",$AutoUpdateSchema);
				$model->triggerEvent('tablePopulated');
			}
		} else {
			$rec=$db->getRow("show create table {$tbl_name}");
			$sql=$rec["Create Table"];
			preg_match_all("/\n[\s]*([^\s]+)\s([\w]+)(\([^\)]+\))?(\n\))?/s", $sql, $matches);
			$changedStructure=[];

			if (!preg_match("/ENGINE={$tableEngine}/s",$sql)) {
				$db->execute("ALTER TABLE {$tbl_name} ENGINE={$tableEngine}");
			}

			if (!preg_match("/DEFAULT CHARSET={$charset} COLLATE={$collate}/s",$sql)) {
				$db->execute("ALTER TABLE {$tbl_name} CONVERT TO CHARACTER SET {$charset} COLLATE {$collate}");
			}
			$fields=$matches[1];
			$types=$matches[2];
			$sizes=$matches[3];
			$fieldsInTable=[];
			foreach($fields as $idx=>$field){
				if (substr($field,0,1)=="`" && substr($field,-1)=="`") {
					$fieldName=substr($field,1,-1);
					$size=$sizes[$idx];
					$size=str_replace("(","",$size);
					$size=str_replace(")","",$size);
					$fieldsInTable[$fieldName]=["type"=>$types[$idx],"length"=>$size];
				}
			}
			foreach($structure["fields"] as $fieldName=>$field) {
				if (!$fieldsInTable[$fieldName]) {
					$columnDef="`{$fieldName}` {$field["type"]}";
					if ($field["length"] && !empty($field["length"])) $columnDef.="({$field["length"]})";
					if ($field["extra"]) $columnDef.=" ".$field["extra"];
					$changedStructure[]="ADD {$columnDef}";
				} else {
					if ($field["type"]!=$fieldsInTable[$fieldName]["type"] || (isset($field["length"]) && isset($fieldsInTable[$fieldName]["length"]) && $fieldsInTable[$fieldName]["length"] && $field["length"]!=$fieldsInTable[$fieldName]["length"])) {
						$columnDef="`{$fieldName}` {$field["type"]}";
						if (isset($field["length"]) && !empty($field["length"])) $columnDef.="({$field["length"]})";
						if ($field["extra"]) $columnDef.=" {$field["extra"]}";
						$changedStructure[]="CHANGE `{$fieldName}` {$columnDef}";
					}
				}
			}
			foreach($fieldsInTable as $fieldName=>$fieldDef) {
				if (!isset($structure["fields"][$fieldName])) {
					$changedStructure[]="DROP `{$fieldName}`";
				}
			}
			if ($changedStructure) {
				$sql="ALTER TABLE {$tbl_name} ";
				$sql.=implode(", ",$changedStructure);
				try {
					$db->execute($sql);
				} catch(Exception $e) {
					KoshkilLog::error("EXCEPTION: ".$e->getMessage().", SQL: {$sql}");
				}
			}

			if (!isset($structure["keys"])) {
				$structure["keys"]=[];
			}
			foreach($structure["keys"] as $keyDef) {
				if ($keyDef["primary"]) {
					continue;
				} else if ($keyDef["foreign"]) {
					// Foreign keys are not implemented in MyISAM
					if ($keyDef["references"]["table"] instanceof Model) {
						$references = $keyDef["references"]["table"]->getTableName();
					} else {
						$references = $keyDef["references"]["table"];
					}
					$references .= "({$keyDef["references"]["field"]})";
					$fkName = $keyDef["key_name"] ?? "fk_{$tbl_name}_{$keyDef["fields"]}";
					if (!isset($keyDef["on_delete"])) $keyDef["on_delete"]="NO ACTION";
					if (!isset($keyDef["on_update"])) $keyDef["on_update"]="NO ACTION";
					$dropKey = "DROP FOREIGN KEY `ct_{$fkName}`; DROP KEY `ct_{$fkName}`;";
					$regExp="/CONSTRAINT `ct_{$fkName}`/sim";
					$key = "ALTER TABLE {$tbl_name} ADD CONSTRAINT `ct_{$fkName}` FOREIGN KEY `{$fkName}` ({$keyDef["fields"]}) REFERENCES {$references} ON DELETE {$keyDef["on_delete"]} ON UPDATE {$keyDef["on_update"]}";
				} else {
					$dropKey = "DROP INDEX `{$keyDef["key_name"]}`";
					$regExp="/KEY `{$keyDef["key_name"]}` \(`" . implode("`, `", explode(",", $keyDef["fields"])) . "`\)/sim";
					if(strtoupper($keyDef["key_type"])=="FULLTEXT") {
						$key="CREATE FULLTEXT INDEX `{$keyDef["key_name"]}` on `{$tbl_name}`(`" . implode("`, `", explode(",", $keyDef["fields"])) . "`)";
					} else {
						$key="CREATE INDEX `{$keyDef["key_name"]}` ({$keyDef["fields"]}) on `{$tbl_name}`";
					}
				}
				if (!@preg_match_all($regExp,$rec["Create Table"])) {
					$keyType = $keyDef['foreign'] ? 'FOREIGN KEY' : 'INDEX';
					if (preg_match("/KEY `{$keyDef["key_name"]}`/s",$rec["Create Table"])) {
						$db->execute("{$dropKey} on `{$tbl_name}`");
					}
					$db->execute("{$key}");
				}
			}
		}
		return true;
	}

}
