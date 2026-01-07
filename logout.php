<?php
require_once("config.php");
include("class.login.php");
$log = new logmein();
//Log out
$log->logout();
//do something
header("Location: http://$webhost/login.php" ) ;


?>