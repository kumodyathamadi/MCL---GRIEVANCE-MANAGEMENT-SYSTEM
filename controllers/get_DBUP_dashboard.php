<?php
require_once ('dbUpdate_dashboard.php');
require_once ('system_db.php');
$systemAccess = new system_db();
$dataAccess = new dbUpdate();

if (isset($_GET['method'])) 
    { 
    $method = $_GET['method'];
 
 
 
	  	if ($method == "delete_details") {
       $agrr= $dataAccess->delete_details($_GET);
       echo json_encode($agrr);  
      }
      
	  
	  
	  if ($method == "get_all_total_tickets_count") {
       $agrr= $dataAccess->get_all_total_tickets_count($_GET);
       echo json_encode($agrr);  
      }
	  
	  
	   if ($method == "get_all_new_tickets_count") {
       $agrr= $dataAccess->get_all_new_tickets_count($_GET);
       echo json_encode($agrr);  
      }
      
	  
	  
	   if ($method == "get_all_solved_tickets_counts") {
       $agrr= $dataAccess->get_all_solved_tickets_counts($_GET);
       echo json_encode($agrr);  
      }
	  
	  
	  if ($method == "get_all_pending_tickets_counts") {
       $agrr= $dataAccess->get_all_pending_tickets_counts($_GET);
       echo json_encode($agrr);  
      }

	  
	  
	  
              }
?>








