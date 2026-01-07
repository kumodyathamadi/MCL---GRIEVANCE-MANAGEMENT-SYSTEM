<?php
    class system_db 
{
        function connect() {
            require_once("../ConnectionManager.php");
            $newDb = new ConManagerMIMS();
            $newDb->getConnection();
            return $newDb->db;
        }
      
        function connect2($db) {
            require_once("../ConnectionManager.php");
            $newDb = new ConManagerMIMS();
            $newDb->mytb = $db;
            $newDb->getConnection();
            return $newDb->db;
        }
        
         function bo() {
            require_once("../ConnectionManager.php");
            $newDb = new ConManagerMIMS();
            return $newDb;
        }

        function flush($result, $db_connection) {
            mysql_free_result($result);
            mysql_close($db_connection);
        }


        function getDate() {
            $today = date("Y-m-d h:i:s");
            return $today;
        }
        
        
           
        

		
		
		
function gett_sys_access_to_report($id) 
       {
           $db = self::connect();
		   
		   $id = $_GET['id'];
		   
		   
		   
            $sql="SELECT
	assign_grievances_to_dept.id,
	assign_grievances_to_dept.emp_name,
	assign_grievances_to_dept.emp_number,
	assign_grievances_to_dept.nature_of_empl,
	assign_grievances_to_dept.date_of_Incident,
	assign_grievances_to_dept.location_Incident,
	assign_grievances_to_dept.witnesses_name,
	assign_grievances_to_dept.describe_Incident,
	assign_grievances_to_dept.policies_violated,
	assign_grievances_to_dept.resolution_Req,
	CONCAT( department_master.Location, ' - ', department_master.department ) AS assign_dept,
	assign_grievances_to_dept.remark 
FROM
	assign_grievances_to_dept
	LEFT OUTER JOIN department_master ON assign_grievances_to_dept.assign_dept = department_master.id";
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol;
        }  
	
		 

        
          
        
    
        

	       
       

}      

    ?>
