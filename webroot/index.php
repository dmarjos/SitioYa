<?php
require_once('../core/Koshkil.php');
require('../vendor/autoload.php');


Koshkil::Uses('com.Application');

$app=new Application();
$app->run();
$app->done();
