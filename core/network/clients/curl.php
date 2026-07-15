<?php
Koshkil::Uses ( "sys.tools.agent" );

/**
 * cURL client class
 * 
 * Wrapper class for making HTTP requests using cURL
 */
class curl {
	/**
	 * cURL handle resource.
	 *
	 * @var resource|false
	 */
	private $ch = false;
	
	/**
	 * Constructor
	 * 
	 * @param string $url The URL to initialize the cURL session with
	 */
	function __construct($url) {
		$this->ch = curl_init ( $url );
	}
	
	/**
	 * Set a single cURL option
	 * 
	 * @param int $option The cURL option constant
	 * @param mixed $value The value to set
	 * @return void
	 */
	public function setOption($option, $value) {
		curl_setopt ( $this->ch, $option, $value );
	}
	
	/**
	 * Set multiple cURL options
	 * 
	 * @param array $options Array of cURL options to set
	 * @return bool False if options is not an array, void otherwise
	 */
	public function setOptions($options) {
		if (! is_array ( $options ))
			return false;
		curl_setopt_array ( $this->ch, $options );
	}
	
	/**
	 * Execute the cURL request
	 * 
	 * @param bool $return Whether to return the response or output directly
	 * @return mixed Response content or array with error status
	 */
	public function execute($return = true) {
		if ($return)
			$this->setOption ( CURLOPT_RETURNTRANSFER, true );
		
		$uagent = new agent ();
		//curl_setopt ( $this->ch, CURLOPT_USERAGENT, $uagent->random_uagent () );
		
		$retVal = curl_exec ( $this->ch );
		$curlError=curl_error($this->ch);
		if($curlError) {
			$retVal=['status'=>'error','message'=>$curlError];
		}
		return $retVal;
	}

	/**
	 * Set POST variables for the request
	 * 
	 * @param array $vars Array of POST variables to send
	 * @return void
	 */
	public function setPostVars($vars) {
		$postData=arrayUtils::buildQueryForCURL($vars);
		$this->setOption(CURLOPT_POSTFIELDS,$postData);
	}
}