<?php
Koshkil::Uses("sys.tools.utils.stringUtils");
/**
 * URL rewrite manager.
 *
 * Manages URL rewriting rules and processes incoming URIs against defined patterns.
 * Supports regular expression-based rewrites with flags (L, NC, RW) and integrates
 * with plugin-specific rewrite rules.
 */
class RewriteManager {

	/**
	 * Array of rewrite rules.
	 *
	 * @var array
	 */
	private static $rules=array(
		["rule"=>'^resources/js/controllers/([^\.]*)\.js$',"target"=>'/$1?before_create=javascript',"flags"=>"NC","debug"=>false],
		//["rule"=>'^widgets/([^/]*)/(.*)$',"target"=>'/$1?before_create=javascript',"flags"=>"NC","debug"=>false],
	);

	/**
	 * Add a URL rewrite rule.
	 *
	 * @param string $expression Regular expression pattern to match.
	 * @param string $rewrite Target rewrite pattern.
	 * @param string $flags Comma-separated flags (L, NC, RW). Default is "L,NC".
	 * @param bool $top Whether to add the rule at the top of the stack. Default is false.
	 * @return void
	 */
	public static function addRule($expression,$rewrite,$flags="L,NC",$top=false) {
		if ($top) {
			array_unshift(self::$rules,["rule"=>$expression,"target"=>$rewrite,"flags"=>$flags]);
		} else {
			self::$rules[]=["rule"=>$expression,"target"=>$rewrite,"flags"=>$flags];
		}
	}

	/**
	 * Add a plugin-specific rewrite rule.
	 *
	 * @param string $expression Regular expression pattern to match.
	 * @param string $controllersPath Path to plugin controllers.
	 * @param string $flags Comma-separated flags. Default is "NC".
	 * @return void
	 */
	public static function addPluginRule($expression,$controllersPath,$flags="NC") {
		array_unshift(self::$rules,["rule"=>$expression,"controllersPath"=>$controllersPath,"flags"=>$flags]);
	}

	/**
	 * Dump all registered rewrite rules for debugging.
	 *
	 * @return void
	 */
	public static function dumpRules() {
		dump_var(self::$rules);
	}

	/**
	 * Process all rewrite rules against the current request URI.
	 *
	 * Applies registered rewrite rules in sequence, performing pattern matching
	 * and URI transformations. Supports L (last), NC (no case), and RW (rewrite)
	 * flags. Updates $_SERVER globals and $_GET parameters based on rewrites.
	 *
	 * @return void
	 */
	public static function processRules() {
        $scriptName=$_SERVER["SCRIPT_NAME"];
		if (isset($_SERVER["SCRIPT_URL"]) && $_SERVER["SCRIPT_URL"]!="/webroot/") {
			$requestedUri=$_SERVER["SCRIPT_URL"].(isset($_SERVER["QUERY_STRING"])?"?".$_SERVER["QUERY_STRING"]:"");
		}else if (isset($_SERVER["REDIRECT_URL"]) && $_SERVER["REDIRECT_URL"]!="/webroot/") {
			$requestedUri=$_SERVER["REDIRECT_URL"].(isset($_SERVER["REDIRECT_QUERY_STRING"])?"?".$_SERVER["REDIRECT_QUERY_STRING"]:"");
		}else{
            $requestedUri=str_replace($scriptName,"",$_SERVER["REQUEST_URI"]);
        }
        $requestedUri=str_replace('/webroot/',"",$requestedUri);

        if(strpos($requestedUri,'?')===false) {
            $requestedUri.='?';
        }
		list($uri,$qs)=@explode("?",$requestedUri);
        if($uri=='/') {
            $uri="";
        }
		if(substr($uri,0,1)=='/') {
			$uri=substr($uri,1);
		}
		//$uri=str_replace("-","_",$uri);
		Koshkil::loadConfig('rewrite.php');
		self::$rules=Configure::read('System.Web.Rewrite')??[];
		self::$rules=array_merge(self::$rules,PluginsManager::rewriteRules());
		if (Configure::read('Debug.Rewrite')>=5) {
			KoshkilLog::addLog('rewrite','------ REQUESTED URI : ',$uri);
		}
		foreach(self::$rules as $rule) {
			$regExp='~'.$rule["rule"].'~s';
			$ruleFlags=explode(",",$rule["flags"]);
			if (in_array("NC",$ruleFlags))
				$regExp.="i";

			if (Configure::read('Debug.Rewrite')>=5) {
				KoshkilLog::addLog('rewrite','------ REWRITE RULE: ',$rule["rule"]);
			}
			if (preg_match_all($regExp,$uri,$matches,PREG_SET_ORDER)) {
				if (Configure::read('Debug.Rewrite')>=5) {
					KoshkilLog::addLog('rewrite','------ LAST RULE: MATCHED');
				}
				$rewritedUrl=$rule["target"];
				if (preg_match_all('~(\$([0-9]*))~',$rule["target"],$replacements,PREG_SET_ORDER)) {
					foreach($replacements as $replacement) {
						$rewritedUrl=stringUtils::replace_all($replacement[1],$matches[0][intval($replacement[2])],$rewritedUrl);
					}
				}
				if(strpos($rewritedUrl,'?')===false) {
					$rewritedUrl.='?';
				}
				list($newURI,$qs)=explode("?",$rewritedUrl);
				$newURI=Koshkil::GetLink($newURI);
				$oldQS=$_SERVER["REDIRECT_QUERY_STRING"]??'';
				if ($oldQS) $qs.="&".$oldQS;
				$_SERVER["REDIRECT_URL"]=$newURI;
				$_SERVER["REDIRECT_QUERY_STRING"]=$qs;
				if ($qs) parse_str($qs,$_GET);

				if (Configure::read('Debug.Rewrite')>=5) {
					KoshkilLog::addLog('rewrite','------ REWRITTEN URI: ',$newURI);
				}

				if (in_array("L",explode(",",$rule["flags"]))) {
					break;
				} else if (in_array("RW",explode(",",$rule["flags"]))) {
					$uri=$_SERVER["REDIRECT_URL"];
					if (substr($uri,0,1)=="/") $uri=substr($uri,1);
				}
			}

		}
	}
}
