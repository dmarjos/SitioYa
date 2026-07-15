<?php
Koshkil::Uses("sys.library.phpmailer.core");
Koshkil::Uses("sys.tools.utils.encodingUtils");
Koshkil::UsesModel("email_template","EmailTemplates");
Koshkil::UsesModel("usuario","Usuarios");
/**
 * Email helper wrapping PHPMailer and project templates.
 */
class emailUtils {
	/**
	 * Template variables.
	 *
	 * @var array
	 */
	private $variables=[];

	/**
	 * Whether to actually send emails.
	 *
	 * @var bool
	 */
	public $actuallySend=true;

	/**
	 * PHPMailer instance.
	 *
	 * @var PHPMailer|null
	 */
	private $mailer=null;

	/**
	 * Initialize the emailUtils instance and configure PHPMailer.
	 *
	 * Loads email configuration and sets up SMTP connection parameters.
	 */
	function __construct() {
		$this->mailer = new PHPMailer();
		Koshkil::loadConfigFile('email.php');
		$this->mailer->isSMTP();
		$this->mailer->SMTPDebug = 0;
		$this->mailer->Host = Configure::get("Email.Smtp.host");
		$this->mailer->Port = Configure::get("Email.Smtp.port");
		$this->mailer->SMTPAuth = true;
		if (Configure::get("Email.Smtp.secure")) {
			$this->mailer->SMTPSecure = 'tls';
		}
		$this->mailer->Username = Configure::get("Email.Smtp.username");
		$this->mailer->Password = Configure::get("Email.Smtp.password");
		$this->actuallySend=Configure::get("Email.Options.useRealAddress");
		$this->mailer->setFrom(Configure::get("Email.Options.Sender.address"), Configure::get("Email.Options.Sender.name"));

	}
	/**
	 * Set a template variable used when rendering email templates.
	 *
	 * @param string $var Variable name.
	 * @param mixed $value Value to set (will be utf8-encoded).
	 * @return void
	 */
	public function setVariable($var,$value) {
		$this->variables[$var]=encodingUtils::utf8_encode($value);
	}

	/**
	 * Repeatedly replace all occurrences of $search with $replacement.
	 *
	 * @param string $search
	 * @param string $replacement
	 * @param string $subject
	 * @return string
	 */
	public function replace_all($search,$replacement,$subject) {
		while(strpos($subject,$search)!==false) {
			$subject=str_replace($search,$replacement,$subject);
		}
		return $subject;
	}

	/**
	 * Placeholder for sending an email using configured variables and template.
	 *
	 * @return mixed True on success or error message.
	 */
	public function sendEmail() {

	}

	/**
	 * Send an email using a named template to a single address.
	 *
	 * @param string $name Recipient name.
	 * @param string $address Recipient email address.
	 * @param string $template Template identifier.
	 * @param array|string|null $attachments Optional attachments.
	 * @return bool|string True on success, or error string on failure.
	 */
	public function sendMailByAddress($name,$address,$template,$attachments=null) {

		$emailTemplate=EmailTemplates::where('tmp_nombre',$template)->first();

		$sender=Usuarios::where('usr_codigo',Koshkil::$controller->usr_codigo())->first();
		$body=$emailTemplate["tmp_contenido"];

		$this->variables["nombre_usuario"]=$sender["usr_nombre"]." ".$sender["usr_apellido"];
		foreach($this->variables as $var => $val) {
			$body=$this->replace_all("[".$var."]",encodingUtils::utf8_decode($val),$body);
			$emailTemplate["tmp_titulo"]=$this->replace_all("[".$var."]",encodingUtils::utf8_decode($val),$emailTemplate["tmp_titulo"]);
		}
		if ($this->actuallySend===false)
			$this->mailer->addAddress(Configure::read('Email.Options.sendTo.address'), Configure::read('Email.Options.sendTo.name'));
		else
			$this->mailer->addAddress($address, $name);
		$this->mailer->Subject = encodingUtils::utf8_decode($emailTemplate["tmp_titulo"]);

		$body=nl2br($body);
		Koshkil::$controller->view->assign("EMAIL_CONTENT_FROM_DB",$body);
		Koshkil::$controller->view->assign("email_subject",$emailTemplate["tmp_titulo"]);
		Koshkil::$controller->view->assign("serverName",$_SERVER["SERVER_NAME"]);
		$emailHtml=$body; //Koshkil::$controller->view->fetch("email.tpl");

		$this->mailer->Body=encodingUtils::utf8_decode($emailHtml);
		$this->mailer->AltBody=encodingUtils::utf8_decode(strip_tags(str_replace("<br/>","\n",$body)));

		if ($attachments!==null) {
			if (!is_array($attachments)) $attachments=[$attachments];
			foreach($attachments as $attachment) {
				if (is_array($attachment) && isset($attachment["file"]) && isset($attachment["name"]))
					$this->mailer->AddAttachment($attachment["file"],$attachment["name"]);
				else if (is_string($attachment))
					$this->mailer->AddAttachment($attachment,basename($attachment));
			}
		}
		//if (!$this->actuallySend) return true;
		if ($this->mailer->send())
			return true;
		else {
			error_log("EMAIL SEND SERROR ".$this->mailer->ErrorInfo);
			return $this->mailer->ErrorInfo;
		}

	}

	/**
	 * Send a plain-text email to a single address.
	 *
	 * @param string $address Recipient email address.
	 * @param string $subject Email subject.
	 * @param string $text Body text.
	 * @param array|string|null $attachments Optional attachments.
	 * @return bool|string True on success or error string.
	 */
	public function sendTextMailByAddress($address,$subject,$text,$attachments=null) {

		if ($this->actuallySend===false)
			$this->mailer->addAddress(Configure::read('Email.Options.sendTo.address'), Configure::read('Email.Options.sendTo.name'));
		else
			$this->mailer->addAddress($address, "");

		$this->mailer->Subject = encodingUtils::utf8_decode($subject);

		$body=nl2br($text);
		$emailHtml=$body; //Koshkil::$controller->view->fetch("email.tpl");

		$this->mailer->Body=encodingUtils::utf8_decode($emailHtml);
		$this->mailer->AltBody=encodingUtils::utf8_decode(strip_tags(str_replace("<br/>","\n",$body)));

		if ($attachments!==null) {
			if (!is_array($attachments)) $attachments=[$attachments];
			foreach($attachments as $attachment) {
				if (is_array($attachment) && isset($attachment["file"]) && isset($attachment["name"]))
					$this->mailer->AddAttachment($attachment["file"],$attachment["name"]);
				else if (is_string($attachment))
					$this->mailer->AddAttachment($attachment,basename($attachment));
			}
		}
		//if (!$this->actuallySend) return true;
		if ($this->mailer->send())
			return true;
		else {
			error_log("EMAIL SEND SERROR ".$this->mailer->ErrorInfo);
			return $this->mailer->ErrorInfo;
		}
	}

	/**
	 * Send a templated email to multiple addresses.
	 *
	 * @param array $addresses Map of email => name.
	 * @param string $template Template identifier.
	 * @return bool|string True on success or error message.
	 */
	public function sendMailByAddresses($addresses,$template) {

		$emailTemplate=EmailTemplates::where('tmp_nombre',$template)->first();

		$body=$emailTemplate["tmp_contenido"];

		foreach($this->variables as $var => $val) {
			$body=$this->replace_all("[".$var."]",encodingUtils::utf8_decode($val),$body);
			$emailTemplate["tmp_titulo"]=$this->replace_all("[".$var."]",encodingUtils::utf8_decode($val),$emailTemplate["tmp_titulo"]);
		}

		if ($this->actuallySend===false) {
			$this->mailer->addAddress(Configure::read('Email.Options.sendTo.address'), Configure::read('Email.Options.sendTo.name'));
		} else {
			foreach($addresses as $address=>$name) {
				$this->mailer->addAddress($address, $name);
			}
		}
		$this->mailer->Subject = $emailTemplate["tmp_titulo"];

		$body=nl2br($body);
		Koshkil::$controller->view->assign("EMAIL_CONTENT_FROM_DB",$body);
		Koshkil::$controller->view->assign("email_subject",$emailTemplate["tmp_titulo"]);
		Koshkil::$controller->view->assign("serverName",$_SERVER["SERVER_NAME"]);
		$emailHtml=Koshkil::$controller->view->fetch("email.tpl");

		$this->mailer->Body=$emailHtml;
		$this->mailer->AltBody=strip_tags(str_replace("<br/>","\n",$body));

		if ($this->mailer->send())
			return true;
		else {
			error_log("EMAIL SEND SERROR ".$this->mailer->ErrorInfo);
			return $this->mailer->ErrorInfo;
		}

	}

	/**
	 * Send a plain-text email to multiple addresses.
	 *
	 * @param array $addresses Map of email => name.
	 * @param string $subject Subject line.
	 * @param string $text Body text.
	 * @param array|string|null $attachments Optional attachments.
	 * @return bool|string True on success or error string.
	 */
	public function sendTextMailByAddresses($addresses,$subject,$text,$attachments=null) {

		if ($this->actuallySend===false) {
			$this->mailer->addAddress(Configure::read('Email.Options.sendTo.address'), Configure::read('Email.Options.sendTo.name'));
		} else {
			foreach($addresses as $address=>$name) {
				$this->mailer->addAddress($address, $name);
			}
		}

		$this->mailer->Subject = encodingUtils::utf8_decode($subject);

		$body=nl2br($text);
		$emailHtml=$body; //Koshkil::$controller->view->fetch("email.tpl");

		$this->mailer->Body=encodingUtils::utf8_decode($emailHtml);
		$this->mailer->AltBody=encodingUtils::utf8_decode(strip_tags(str_replace("<br/>","\n",$body)));

		foreach($addresses as $address=>$name)
			$this->mailer->addAddress($address, $name);

			if ($attachments!==null) {
			if (!is_array($attachments)) $attachments=[$attachments];
			foreach($attachments as $attachment) {
				if (is_array($attachment) && isset($attachment["file"]) && isset($attachment["name"]))
					$this->mailer->AddAttachment($attachment["file"],$attachment["name"]);
				else if (is_string($attachment))
					$this->mailer->AddAttachment($attachment,basename($attachment));
			}
		}
		//if (!$this->actuallySend) return true;
		if ($this->mailer->send())
			return true;
		else {
			error_log("EMAIL SEND SERROR ".$this->mailer->ErrorInfo);
			return $this->mailer->ErrorInfo;
		}
	}

	/**
	 * Send a templated email to a user identified by `usr_codigo`.
	 *
	 * @param mixed $usr_codigo User identifier.
	 * @param string $template Template identifier.
	 * @return bool|string True on success or error string.
	 */
	public function sendMailByUser($usr_codigo,$template) {
		$user=Usuarios::where('usr_codigo',$usr_codigo)->first();
		if (!$user) {
			return false;
		}
		$this->setVariable("nombre_destinatario",$user["usr_nombre"]." ".$user["usr_apellido"]);
		$this->setVariable("email_destinatario",$user["usr_email"]);
		return $this->sendMailByAddress($user["usr_nombre"]." ".$user["usr_apellido"],$user["usr_email"],$template);
	}

	/**
	 * Send a templated email to users matching rules.
	 *
	 * @param mixed $rules Rule set used for recipient selection.
	 * @param string $template Template identifier.
	 * @return bool|string True on success or error string.
	 */
	public function sendMailByRules($rules,$template) {
		$users=Usuarios::get();
		$addresses=[];
		foreach($users as $user) {
			if (Koshkil::$controller->meetRules($rules,UserRules::VIEW,$user["usr_codigo"])) {
				$addresses[$user["usr_email"]]=$user["usr_nombre"]." ".$user["usr_apellido"];
			}
		}
		return $this->sendMailByAddresses($addresses,$template);
	}

}
