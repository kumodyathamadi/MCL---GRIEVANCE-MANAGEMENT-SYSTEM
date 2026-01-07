<?php
require_once ('dbUpdate_emp_grievance.php');
require_once ('system_db.php');
$systemAccess = new system_db();
$dataAccess = new dbUpdate();

if (isset($_GET['method'])) 
    { 
    $method = $_GET['method'];
 
                 
       
       if ($method == "submit_my_grievance") {
       $agrr= $dataAccess->submit_my_grievance($_GET);
       echo json_encode($agrr);  
      }

	
	  
       if ($method == "get_all_employee_numbers") {
       $agrr= $dataAccess->get_all_employee_numbers($_GET);
       echo json_encode($agrr);  
      }

		
		
	if ($method == "get_employee_name") {
       $agrr= $dataAccess->get_employee_name($_GET);
       echo json_encode($agrr);  
      }


	if ($method == "load_all_the_complains") {
       $agrr= $dataAccess->load_all_the_complains($_GET);
       echo json_encode($agrr);  
      }



if ($method == "remove_Question_askkkk") {
       $agrr= $dataAccess->remove_Question_askkkk($_GET);
       echo json_encode($agrr);  
      }
	  
	  
	  if ($method == "assign_this") {
       $agrr= $dataAccess->assign_this($_GET);
       echo json_encode($agrr);  
      }
	  
	  
	   
	  if ($method == "load_the_detailSSS") {
       $agrr= $dataAccess->load_the_detailSSS($_GET);
       echo json_encode($agrr);  
      }


	  
		
		  if ($method == "get_assign_departmentssssssss") {
       $agrr= $dataAccess->get_assign_departmentssssssss($_GET);
       echo json_encode($agrr);  
      }
	  
	  
	  
	   if ($method == "get_search_depat_vise_assign_dept") {
       $agrr= $dataAccess->get_search_depat_vise_assign_dept($_GET);
       echo json_encode($agrr);  
      }
	  

	  if ($method == "load_complains") {
       $agrr= $dataAccess->load_complains($_GET);
       echo json_encode($agrr);  
      }
	  
	  
	  
	   if ($method == "get_ddetails") {
       $agrr= $dataAccess->get_ddetails($_GET);
       echo json_encode($agrr);  
      }
	  
	   if ($method == "this_is_last_insert") {
       $agrr= $dataAccess->this_is_last_insert($_GET);
       echo json_encode($agrr);  
      }
	  
	  
	  
	  	   if ($method == "display_HOD") {
       $agrr= $dataAccess->display_HOD($_GET);
       echo json_encode($agrr);  
      }



     
              }
?>








