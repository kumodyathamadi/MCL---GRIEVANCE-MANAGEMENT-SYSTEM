<?php
session_start();
if (isset($_GET['method'])) {
    $method = $_GET['method'];

if ($method == "get_upload_progress") {    
$key = ini_get("session.upload_progress.prefix") . "myForm";
if (!empty($_SESSION[$key])) {
    $current = $_SESSION[$key]["bytes_processed"];
    $total = $_SESSION[$key]["content_length"];
    IF($current !=$total)
    {    
    $progress['vprog']=$current < $total ? ceil($current / $total * 100) : 100;
    $progress['size']=$total;
    $progress['done']=0;
    }
 else {
    $progress['vprog']=100;
    $progress['size']=$total;
    $progress['done']=1;
    
    }
     echo json_encode($progress);
}
else {
    $progress['vprog']=100;
    $progress['size']=0;
    $progress['done']=1;
    echo json_encode($progress);
}  
    }
	
	
	if ($method == "get_upload_progress_cad") {    
$key = ini_get("session.upload_progress.prefix") . "myForm_cad";
if (!empty($_SESSION[$key])) {
    $current = $_SESSION[$key]["bytes_processed"];
    $total = $_SESSION[$key]["content_length"];
    IF($current !=$total)
    {    
    $progress['vprog']=$current < $total ? ceil($current / $total * 100) : 100;
    $progress['size']=$total;
    $progress['done']=0;
    }
 else {
    $progress['vprog']=100;
    $progress['size']=$total;
    $progress['done']=1;
    
    }
     echo json_encode($progress);
}
else {
    $progress['vprog']=100;
    $progress['size']=0;
    $progress['done']=1;
    echo json_encode($progress);
}  
    }


}


?>