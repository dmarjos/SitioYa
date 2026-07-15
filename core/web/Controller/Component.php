<?php
/**
 * Base component class for controller components.
 *
 * Components are reusable pieces of logic that can be shared across
 * multiple controllers. They have access to the controller instance.
 */
class Component {

    /**
     * Reference to the controller using this component.
     *
     * @var Controller|null
     */
    public $controller = null;

    /**
     * Component constructor.
     *
     * @return void
     */
    public function __construct() {}

    /**
     * Initialize the component with the controller.
     *
     * Called when the component is loaded by a controller.
     *
     * @param Controller $controller The controller instance.
     * @return void
     */
    public function initialize(Controller $controller) {
        $this->controller = $controller;
    }
}