<?php
require_once ('dbUpdate_dana.php');
require_once ('system_db.php');
$systemAccess = new system_db();
$dataAccess = new dbUpdate();

if (isset($_GET['method'])) 
    { 
    $method = $_GET['method'];
 
                 
       
          if ($method == "get_next_barcode") {
       $agrr= $dataAccess->get_next_barcode($_GET);
       echo json_encode($agrr);  
      }
	  
	  
	   if ($method == "get_next_mch_req_no") {
       $agrr= $dataAccess->get_next_mch_req_no($_GET);
       echo json_encode($agrr);  
      }
	  
	  
	  if ($method == "get_factory_of_logged_in_user") {
        $agrr = $dataAccess->get_factory_of_logged_in_user($_GET);
        echo json_encode($agrr);
    }
	
	
	 if ($method == "get_search_category") {
		
		 
        $agrr = $dataAccess->get_search_category($_GET);
        echo json_encode($agrr);
    }
	
	
	
	
	 if ($method == "get_buyer_data") {
       $wr="";
       $table='get_buyer_data';
       $agrr= $systemAccess->get_data($wr,$table);
       
       echo json_encode($agrr);   
	   
        }
		
		
		  
	  if ($method == "get_dept_data") {
        $agrr = $dataAccess->get_dept_data($_GET);
        echo json_encode($agrr);
    }
	
		  
	  if ($method == "get_dept_data_master") {
        $agrr = $dataAccess->	get_dept_data_master($_GET);
        echo json_encode($agrr);
    }
	
	
		
		
			  
	  if ($method == "get_sesion_data") {
        $agrr = $dataAccess->get_sesion_data($_GET);
        echo json_encode($agrr);
    }
	
	
	 if ($method == "get_sesion_data_master") {
        $agrr = $dataAccess->get_sesion_data_master($_GET);
        echo json_encode($agrr);
    }
		
		
		
		
		
		 if ($method == "save_smpl_details") {
        $agrr = $dataAccess->save_smpl_details($_GET);
        echo json_encode($agrr);
    }
	
	
		
		
		
	if ($method == "get_style_data") {
       $wr="";
       $table='get_style_data';
       $agrr= $systemAccess->get_data($wr,$table);
       
       echo json_encode($agrr);   
	   
        }
		
		
		
		if ($method == "get_dev_type") {
       $wr="";
       $table='get_dev_types';
       $agrr= $systemAccess->get_data($wr,$table);
       
       echo json_encode($agrr);   
	   
        }
		
		
		if ($method == "get_design_referance_temp") {
       $wr="";
       $table='get_design_referance_temp';
       $agrr= $systemAccess->get_data($wr,$table);
       
       echo json_encode($agrr);   
	   
        }
		
		
		
		if ($method == "get_all_styles") {
       $wr="";
       $table='get_all_styles';
       $agrr= $systemAccess->get_data($wr,$table);
       
       echo json_encode($agrr);   
	   
        }
		
		
	
	
	 if ($method == "get_lib_data") {
        $agrr = $dataAccess->get_lib_data($_GET);
        echo json_encode($agrr);
    }
	
	
	
	 if ($method == "get_original_barcode") {
        $agrr = $dataAccess->get_original_barcode($_GET);
        echo json_encode($agrr);
    }
	
	
		 if ($method == "get_all_smpl_img") {
        $agrr = $dataAccess->get_all_smpl_img($_GET);
        echo json_encode($agrr);
    }
	
	
	 if ($method == "get_item_type") {
        $agrr = $dataAccess->get_item_type($_GET);
        echo json_encode($agrr);
    }
	
	
	
	
	
	
	
	if ($method == "get_barcode_to_sticker") {
        $agrr = $dataAccess->get_barcode_to_sticker($_GET);
        echo json_encode($agrr);
    }
	
	
	if ($method == "get_barcode_to_sticker_BUYING_ONLY") {
        $agrr = $dataAccess->get_barcode_to_sticker_BUYING_ONLY($_GET);
        echo json_encode($agrr);
    }
	
	if ($method == "get_barcode_to_sticker_tempory") {
        $agrr = $dataAccess->get_barcode_to_sticker_tempory($_GET);
        echo json_encode($agrr);
    }
	
	
	
	
	if ($method == "get_smpl_one_quantities") {
        $agrr = $dataAccess->get_smpl_one_quantities($_GET);
        echo json_encode($agrr);
    }
	
	if ($method == "get_com_shop_smpl_qty") {
        $agrr = $dataAccess->get_com_shop_smpl_qty($_GET);
        echo json_encode($agrr);
    }
	
	 if ($method == "get_type") {
        $wr="";
       $table='smpl_type_master';
       $agrr= $systemAccess->get_data($wr,$table);
       echo json_encode($agrr);
        
}


if ($method == "get_box_no") {
        $wr="";
       $table='get_box_no';
       $agrr= $systemAccess->get_data($wr,$table);
       echo json_encode($agrr);
        
}






 if ($method == "get_pro_type_new_dana") {
        $agrr = $dataAccess->get_pro_type_new_dana($_GET);
        echo json_encode($agrr);
    }
	
	
	 if ($method == "update_costing_order_userdefined_values") 
      {
      $agrr= $dataAccess->update_costing_order_userdefined_values($_POST);
      echo json_encode($agrr);
      }
	  
	   if ($method == "add_orders_new_dana") {
        $agrr = $dataAccess->add_orders_new_dana($_GET);
        echo json_encode($agrr);
    }
	
	 if ($method == "add_target_new_dana") {
        $agrr = $dataAccess->add_target_new_dana($_GET);
        echo json_encode($agrr);
    }
	
	 if ($method == "check_monthly_active_target") {
        $agrr = $dataAccess->check_monthly_active_target($_GET);
        echo json_encode($agrr);
    }
	
	
	if ($method == "add_smpl_tempory") {
        $agrr = $dataAccess->add_smpl_tempory($_GET);
        echo json_encode($agrr);
    }
	
	
	if ($method == "get_tna_style") {
        $agrr = $dataAccess->get_tna_style($_GET);
        echo json_encode($agrr);
    }
	
	
    
     
              }
?>








