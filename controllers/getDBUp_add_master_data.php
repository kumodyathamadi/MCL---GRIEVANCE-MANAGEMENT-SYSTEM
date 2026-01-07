<?php
require_once ('dbUpdate_add_master_data.php');
require_once ('system_db.php');
$systemAccess = new system_db();
$dataAccess = new dbUpdate();

if (isset($_GET['method'])) 
    { 
    $method = $_GET['method'];
 
                 
       
       if ($method == "add_departments_to_master_data") {
       $agrr= $dataAccess->add_departments_to_master_data($_GET);
       echo json_encode($agrr);  
      }
	  
	  
	  


  if ($method == "assign_dept_hods") {
       $agrr= $dataAccess->assign_dept_hods($_GET);
       echo json_encode($agrr);  
      }



  if ($method == "load_depts") {
       $agrr= $dataAccess->load_depts($_GET);
       echo json_encode($agrr);  
      }
	
              }
?>








