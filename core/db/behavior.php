<?php
/**
 * Base class for model behaviors.
 *
 * Behaviors extend model functionality by providing reusable methods
 * that can be attached to multiple models.
 */
class Behavior {

    /**
     * The model record instance the behavior is currently operating on.
     *
     * @var TModel|null
     */
    public $record;
    
}