<?php
/**
 * Network connection exception
 * 
 * Thrown when a network connection fails
 */
class TNetworkConnectException extends Exception {}

/**
 * Network login first exception
 * 
 * Thrown when attempting an operation before logging in
 */
class TNetworkLoginFirstException extends Exception {}

/**
 * Network login incorrect exception
 * 
 * Thrown when login credentials are incorrect
 */
class TNetworkLoginIncorrectException extends Exception {}

/**
 * Network folder not found exception
 * 
 * Thrown when a requested folder does not exist
 */
class TNetworkFolderNotFoundException extends Exception {}

/**
 * Network upload failure exception
 * 
 * Thrown when a file upload operation fails
 */
class TNetworkUploadFailureException extends Exception {}
