<?php
/**
 * Performance profiling helper.
 *
 * Tracks execution time for labeled code sections.
 */
class Profiler {
    /**
     * Start times for profiling labels.
     *
     * @var array
     */
    private $startTimes = [];

    /**
     * Start profiling a labeled section.
     *
     * @param string $label Section label.
     * @return void
     */
    public function start($label) {
        $this->startTimes[$label] = microtime(true);
    }

    /**
     * Stop profiling a labeled section and return elapsed time.
     *
     * @param string $label Section label.
     * @return float|null Elapsed seconds or null if not started.
     */
    public function stop($label) {
        if (isset($this->startTimes[$label])) {
            $elapsed = microtime(true) - $this->startTimes[$label];
            unset($this->startTimes[$label]);
            return $elapsed;
        }
        return null;
    }

    /**
     * Profile a callable and log execution time if enabled.
     *
     * @param callable $callable Function to profile.
     * @param string $label Label for logging.
     * @return mixed Return value of the callable.
     */
    public static function profileCallable($callable, $label, $forceProfiling = false) {
        $debugLevel = Configure::read('Debug.Level');
        $profilerEnabled = Configure::read('Debug.Profiler.Enabled');
        $profilerLogEnabled = KoshkilLog::isLogEnabled("profile");

        if (!$forceProfiling && ($debugLevel < 2 || !$profilerEnabled || !$profilerLogEnabled)) {
            return call_user_func($callable);
        }
        $start = microtime(true);
        $result = call_user_func($callable);
        $elapsed = sprintf("%1.4f", microtime(true) - $start);
        if ($elapsed >= Configure::read('Debug.Profiler.lowThreshold', 0)) {
            KoshkilLog::addLog("profile","$label executed in $elapsed seconds");
        }
        return $result;
    }
}