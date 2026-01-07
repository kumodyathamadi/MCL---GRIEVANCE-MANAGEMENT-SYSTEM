<?php
require_once("config.php");
require_once("class.login.php");
$log = new logmein();

    if($log->login($_REQUEST['username'], $_REQUEST['password']) == true){

        if($_REQUEST['username']=='BI_VIEW'){
            header( "Location: http://$webhost/index.php?page=TEST%20BED&tableID=" ) ;
            
        }else{
       header( "Location: http://$webhost/index.php" ) ;
        }

    }else{


     header( "Location: http://$webhost/login.php" ) ;
    }

?>