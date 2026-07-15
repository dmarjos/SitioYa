<?php
Koshkil::uses("sys.exceptions.network");

/**
 * FTP client class
 * 
 * Provides FTP/FTPS connection and file transfer capabilities
 */
class FTPClient {
    /**
     * FTP server hostname.
     *
     * @var string
     */
    private $host="";

    /**
     * FTP server port.
     *
     * @var int
     */
    private $port=21;

    /**
     * FTP username.
     *
     * @var string
     */
    private $user="";

    /**
     * FTP password.
     *
     * @var string
     */
    private $pass="";

    /**
     * Base folder path on the FTP server.
     *
     * @var string
     */
    private $baseFolder="";

    /**
     * FTP connection resource.
     *
     * @var resource|null
     */
    private $handler=null;

    /**
     * Whether the client has successfully logged in.
     *
     * @var bool
     */
    private $loggedIn=false;

    /**
     * Constructor
     * 
     * @param string $host The FTP host (can include port with host:port format)
     * @param string $user The FTP username
     * @param string $pass The FTP password
     * @param string $base The base folder path on the FTP server
     */
    public function __construct($host,$user,$pass,$base) {
        list($h,$p)=explode(":",$host);
        $this->host=$h;
        if ($p) $this->port=$p;
        $this->user=$user;
        $this->pass=$pass;
        $this->baseFolder=$base;
    }

    /**
     * Close the FTP connection
     * 
     * @return void
     * @throws TNetworkLoginFirstException If connect() hasn't been called first
     */
    public function close() {
        if (!$this->handler) {
            throw new TNetworkLoginFirstException("Please call connect() first");
        }
        @ftp_close($this->handler);
    }
    
    /**
     * Connect to the FTP server
     * 
     * Attempts SSL connection first, falls back to regular FTP if SSL fails
     * 
     * @return void
     * @throws TNetworkConnectException If connection fails
     */
    public function connect() {
        $this->handler=@ftp_ssl_connect($this->host,$this->port);
        if (!$this->handler) {
            $this->handler=@ftp_connect($this->host,$this->port);
        }
        if (!$this->handler) {
            throw new TNetworkConnectException("Connection to {$this->host}:{$this->port} refused");
        }
    }

    /**
     * Login to the FTP server
     * 
     * @return void
     * @throws TNetworkLoginFirstException If connect() hasn't been called first
     * @throws TNetworkLoginIncorrectException If login credentials are incorrect
     * @throws TNetworkConnectException If passive mode cannot be enabled
     */
    public function login() {
        if (!$this->handler) {
            throw new TNetworkLoginFirstException("Please call connect() first");
        }
        $this->loggedIn=ftp_login($this->handler,$this->user,$this->pass);
        if (!$this->loggedIn) {
            throw new TNetworkLoginIncorrectException("Login Incorrect. Please review credentials. Attempted login with user: {$this->user} / pass: {$this->pass}");
        }
        if (Configure::read('Extensions.Ftp.PassiveMode')===true) {
            if (!ftp_pasv($this->handler,true)) {
                throw new TNetworkConnectException("Can not set PASSIVE mode ON");
            }
        }
    }

    /**
     * Create a directory on the FTP server
     * 
     * Creates nested directories if needed
     * 
     * @param string $dir The directory path to create
     * @return void
     * @throws TNetworkLoginFirstException If connect() hasn't been called first
     * @throws TNetworkLoginIncorrectException If not logged in
     * @throws TNetworkFolderNotFoundException If base folder doesn't exist
     */
    public function mkdir($dir) {
        if (!$this->handler) {
            throw new TNetworkLoginFirstException("Please call connect() first");
        }
        if (!$this->loggedIn) {
            throw new TNetworkLoginIncorrectException("Login Incorrect. Please review credentials");
        }
        if (substr($this->baseFolder,0,1)!="/") $this->baseFolder="/{$this->baseFolder}";
        if (!@ftp_chdir($this->handler,$this->baseFolder)) {
            throw new TNetworkFolderNotFoundException("Base folder {$this->baseFolder} doesn't exist");
        }
        if (substr($dir,0,1)=="/") $dir=substr($dir,1);
        if (substr($dir,-1)=="/") $dir=substr($dir,0,-1);
        $parts = explode('/',$dir);
        foreach($parts as $folder) {
            if(!@ftp_chdir($this->handler, $folder)){
                ftp_mkdir($this->handler, $folder);
                ftp_chdir($this->handler, $folder);
                //ftp_chmod($ftpcon, 0777, $part);
            }
        }
    }
    
    /**
     * Change the current directory on the FTP server
     * 
     * @param string $dir The directory path to change to
     * @return void
     * @throws TNetworkLoginFirstException If connect() hasn't been called first
     * @throws TNetworkLoginIncorrectException If not logged in
     * @throws TNetworkFolderNotFoundException If directory doesn't exist
     */
    public function chdir($dir) {
        if (!$this->handler) {
            throw new TNetworkLoginFirstException("Please call connect() first");
        }
        if (!$this->loggedIn) {
            throw new TNetworkLoginIncorrectException("Login Incorrect. Please review credentials");
        }

        if (substr($this->baseFolder,0,1)!="/") $this->baseFolder="/{$this->baseFolder}";
        if (!@ftp_chdir($this->handler,$this->baseFolder)) {
            throw new TNetworkFolderNotFoundException("Base folder {$this->baseFolder} doesn't exist");
        }
        if (substr($dir,0,1)=="/") $dir=substr($dir,1);
        if (substr($dir,-1)=="/") $dir=substr($dir,0,-1);
        if(!@ftp_chdir($this->handler, $dir)){
            throw new TNetworkFolderNotFoundException("Folder {$dir} doesn't exist");
        }
    }

    /**
     * Upload a file to the FTP server
     * 
     * @param string $local Path to the local file
     * @param string $remote Path where to upload the file on the server
     * @return void
     * @throws TNetworkLoginFirstException If connect() hasn't been called first
     * @throws TNetworkLoginIncorrectException If not logged in
     * @throws TNetworkUploadFailureException If upload fails
     */
    public function put($local,$remote) {
        if (!$this->handler) {
            throw new TNetworkLoginFirstException("Please call connect() first");
        }
        if (!$this->loggedIn) {
            throw new TNetworkLoginIncorrectException("Login Incorrect. Please review credentials");
        }
        if (count(explode("/",$remote))>1) {
            $this->chdir(dirname($remote));
            $remote=basename($remote);
        }
        if (!ftp_put($this->handler,$remote,$local,FTP_BINARY)) {
            throw new TNetworkUploadFailureException("File upload failed. Try with PASSIVE mode ON");
        }
    }

    /**
     * Delete a file from the FTP server
     * 
     * @param string $remoteFile Path to the file to delete on the server
     * @return void
     * @throws TNetworkLoginFirstException If connect() hasn't been called first
     * @throws TNetworkLoginIncorrectException If not logged in
     * @throws TNetworkFolderNotFoundException If base folder doesn't exist
     */
    public function delete($remoteFile) {
        if (!$this->handler) {
            KoshkilLog::error("Please call connect() first");
            throw new TNetworkLoginFirstException("Please call connect() first");
        }
        if (!$this->loggedIn) {
            KoshkilLog::error("Login Incorrect. Please review credentials");
            throw new TNetworkLoginIncorrectException("Login Incorrect. Please review credentials");
        }
        if (substr($this->baseFolder,0,1)!="/") $this->baseFolder="/{$this->baseFolder}";
        if (!@ftp_chdir($this->handler,$this->baseFolder)) {
            KoshkilLog::error("Base folder {$this->baseFolder} doesn't exist");
            throw new TNetworkFolderNotFoundException("Base folder {$this->baseFolder} doesn't exist");
        }
        if (substr($remoteFile,0,1)=='/') $remoteFile=substr($remoteFile,1);
        if (!@ftp_delete($this->handler,$remoteFile)) {
            KoshkilLog::error("File delete failed. Remote File: {$remoteFile}");
            //throw new TNetworkUploadFailureException("File delete failed. Remote File: {$remoteFile}");
        }
    }
}
