<?php
/**
 * Lightweight collection used to hold model instances or arrays.
 *
 * Supports ArrayAccess, Countable and Iterator to behave like a native array
 * while optionally hydrating items into model instances.
 */
#[AllowDynamicProperties]
class TCollection implements ArrayAccess, Countable, Iterator {

	/**
	 * Collection-level attributes.
	 *
	 * @var array
	 */
	private $attributes=[];

	/**
	 * Collection items (raw data or objects).
	 *
	 * @var array
	 */
	private $items=[];

	/**
	 * Class name for hydrating items.
	 *
	 * @var string|null
	 */
	private $itemClass=null;

	/**
	 * Current iteration index.
	 *
	 * @var int
	 */
	private $currentIndex=0;

	/**
	 * Whether to trigger events on item retrieval.
	 *
	 * @var bool
	 */
	private $triggerEvents=false;

	/**
	 * Set the class name used to hydrate items when accessed.
	 *
	 * @param string $itemClass Fully qualified class name.
	 * @return void
	 */
	public function setItemClass($itemClass) {
		$this->itemClass=$itemClass;
	}
	
	/**
	 * Enable or disable event triggering for retrieved items.
	 *
	 * @param bool $value True to trigger events.
	 * @return void
	 */
	public function setTriggerEvents($value) {
		$this->_triggerEvents=$value;
	}
	
	/**
	 * Add an item to the collection.
	 *
	 * @param mixed $item Item to add.
	 * @param mixed $key Optional key; if not provided, appends to the end.
	 * @return void
	 */
	public function addItem($item,$key=false) {
		if ($key===false)
			$this->items[]=$item;
		else
			$this->items[$key]=$item;
	}

	/**
	 * Replace all items with a new array.
	 *
	 * @param array $items Array of items.
	 * @return void
	 */
	public function setData($items) {
		if(is_array($items)) {
			$this->items=$items;
		}
	}

	/**
	 * Apply a callback to all raw items using array_map.
	 *
	 * @param callable $callback Function to apply.
	 * @return void
	 */
	public function map(callable $callback) {
		array_map($callback, $this->items);
	}

	/**
	 * Get an item by key, hydrating it if a class is configured.
	 *
	 * @param mixed $key Item key/index.
	 * @return mixed Hydrated item or raw data.
	 */
	private function _getItem($key) {
		if($this->itemClass) {
			$rawItem=$this->items[$key];
			
			// OPTIMIZATION: If already hydrated, return immediately
			if (is_a($rawItem,$this->itemClass)) {
				return $rawItem;
			}
			
			// OPTIMIZATION: Create and hydrate the object once
			$item=new $this->itemClass();
			if(method_exists($item,'rawAttributes')) {
				$item->rawAttributes($rawItem);
			} else if (method_exists($item,'set')) {
				foreach($rawItem as $field => $value) {
					$item->set($field,$value);
				}
			}

			if ($this->_triggerEvents && method_exists($item,'triggerEvent')) {
				$item=$item->triggerEvent("getrecord",$item);
			}

			// OPTIMIZATION: Cache the hydrated object back into the collection
			// This prevents re-hydration on subsequent accesses
			$this->items[$key] = $item;

			return $item;
		} else {
			return $this->items[$key];
		}
	}
	/**
	 * Get the first item in the collection.
	 *
	 * @return mixed First item or null if empty.
	 */
	public function first() {
		return $this->_getItem(0);
	}

	/**
	 * Get the last item in the collection.
	 *
	 * @return mixed Last item or null if empty.
	 */
	public function last() {
		return $this->_getItem(count($this->items)-1);
	}

	/**
	 * Get item at the specified key.
	 *
	 * @param int|string $key Item key or index.
	 * @return mixed Item at key or null.
	 */
	public function getItem($key) {
		return $this->_getItem($key);
	}

	/**
	 * Get all keys from the collection.
	 *
	 * @return array Array of keys.
	 */
	public function getKeys() {
		return array_keys($this->items);
	}

	/**
	 * Serialize the collection to string.
	 *
	 * @return string Serialized items.
	 */
	public function __toString() {
		return serialize($this->items);
	}

	/**
	 * Get a collection-level attribute.
	 *
	 * @param string $attribute Attribute name.
	 * @return mixed Attribute value.
	 */
	public function __get($attribute) {
		return $this->attributes[$attribute];
	}

	/**
	 * Set a collection-level attribute.
	 *
	 * @param string $attribute Attribute name.
	 * @param mixed $value Attribute value.
	 * @return void
	 */
	public function __set($attribute,$value) {
		$this->attributes[$attribute]=$value;
	}

	/**
	 * Get the number of items in the collection (Countable).
	 *
	 * @return int Number of items.
	 */
	#[\ReturnTypeWillChange]
	public function count() {
		return count($this->items);
	}

	/**
	 * Iterate over items and call callback with each hydrated item.
	 *
	 * @param callable $callback Function to invoke for each item.
	 * @return void
	 */
	public function each($callback) {
		if(!is_callable($callback)) {
			return;
		}
		foreach($this->items as $idx=>$item) {
			call_user_func($callback,$this->_getItem($idx));
		}
	}
	/**
	 * Return a new collection containing a slice of items.
	 *
	 * @param int $offset Starting index.
	 * @param int|false $take Number of items to take; if false, take until end.
	 * @return TCollection New collection instance.
	 */
	public function slice($offset,$take=false) {
		if ($take===false) {
			$take=$this->count()-$offset;
		} else if ($take<0) {
			$take=$this->count()-($offset-$take);
		}
		$retVal=new TCollection();
		for($idx=0; $idx<$take; $idx++) {
			$retVal->addItem($this[$offset+$idx]);
		}
		return $retVal;
	}

	/**
	 * ArrayAccess Methods
	 */

	#[\ReturnTypeWillChange]
	public function offsetExists ($offset) {
		return isset($this->items[$offset])?true:false;
	}

	/**
	 * @param offset
	 */
	#[\ReturnTypeWillChange]
	public function offsetGet ($offset) {
		if (isset($this->items[$offset]))
			return $this->_getItem($offset);
		else
			return null;

	}

	/**
	 * @param offset
	 * @param value
	 */
	#[\ReturnTypeWillChange]
	public function offsetSet ($offset, $value) {
		$this->items[$offset]=$value;
	}

	/**
	 * @param offset
	 */
	#[\ReturnTypeWillChange]
	public function offsetUnset ($offset) {
		unset($this->items[$offset]);
	}

	/**
	 * Iterator Methods
	 */
	#[\ReturnTypeWillChange]
	public function current() {
		return $this->_getItem($this->currentIndex);
	}

	/**
	 * Move to the next item (Iterator).
	 *
	 * @return mixed Next item or null if at end.
	 */
	#[\ReturnTypeWillChange]
	public function next() {
		$this->currentIndex++;
		if($this->currentIndex>($this->count()-1)) {
			return null;
		}
		return $this->_getItem($this->currentIndex);
	}

	/**
	 * Get the current key (Iterator).
	 *
	 * @return int Current index.
	 */
	#[\ReturnTypeWillChange]
	public function key() {
		return $this->currentIndex;
	}

	/**
	 * Rewind to the first item (Iterator).
	 *
	 * @return void
	 */
	#[\ReturnTypeWillChange]
	public function rewind() {
		$this->currentIndex=0;
	}

	/**
	 * Check if current position is valid (Iterator).
	 *
	 * @return bool True if valid position.
	 */
	#[\ReturnTypeWillChange]
	public function valid() {
		return isset($this->items[$this->currentIndex]);
	}

}
