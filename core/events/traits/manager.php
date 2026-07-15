<?php
/**
 * Provides event management functionality for classes.
 *
 * This trait enables classes to define event handlers using method naming convention
 * (prefix_event_eventname) and trigger those events at runtime.
 */
trait TEventManagerTrait {

    /**
     * Registered event handlers by class and name.
     *
     * @var array
     */
    private $events=[];

    /**
     * Load and register all event handler methods from the class.
     *
     * Scans class methods for the pattern {prefix}_event_{eventname} and registers them.
     *
     * @return void
     */
    public function loadClassEvents() {
        $methods=get_class_methods($this);
        foreach($methods as $methodName) {
            $__mns=explode("_",$methodName);
            if (count($__mns)==3 && $__mns[1]=='event') {
                $eventClass=$__mns[0];
                $eventName=$__mns[2];
                if (!isset($this->events[$eventClass]))
                    $this->events[$eventClass]=[];
                $this->events[$eventClass][$eventName]=[$this,$methodName];
            }
        }
    }

    /**
     * Trigger an event and call all registered handlers.
     *
     * @param string $eventName Name of the event to trigger.
     * @param mixed ...$parameters Parameters to pass to event handlers.
     * @return mixed Result from the last event handler or null.
     */
    public function triggerEvent() {
        $parameters=func_get_args();
        $eventName=array_shift($parameters);
        if (count($parameters)==1)
            $retVal=$parameters[0];
        else if(count($parameters)>1)
            $retVal=$parameters;
        else
            $retVal=null;
        foreach($this->events as $eventClass =>$events) {
            if (isset($this->events[$eventClass][$eventName])) {
                $retVal=call_user_func_array($this->events[$eventClass][$eventName],$parameters);
            }
        }
        return $retVal;
    }

    /**
     * Get the list of registered events.
     *
     * @return array Array of events by class and event name.
     */
    public function eventsList() {
        return $this->events;
    }

    /**
     * Unbind an event handler.
     *
     * @param string|null $eventClass Event class prefix or null to unbind from all classes.
     * @param string $event Event name to unbind.
     * @return $this
     */
    public function unbindEvent($eventClass,$event) {
        $static = !(isset($this) && get_class($this) == __CLASS__);
        if ($static)
            $instance=new static;
        else
            $instance=$this;

        if (!$eventClass) {
            foreach($instance->events as $class => $events) {
                if (isset($events[$event]))
                    unset($instance->events[$class][$event]);
            }
        } else if (isset($instance->events[$eventClass]))
                unset($instance->events[$eventClass][$event]);

//        dump_var($instance->events);
        return $instance;
    }
}
