<?php
    class system_db 
{
        function connect() {
            require_once("ConnectionManager.php");
            $newDb = new ConManagerMain();
            $newDb->getConnection();
            return $newDb->db;
        }
       
        function connect2($db) {
            require_once("ConnectionManager.php");
            $newDb = new ConManagerMain();
            $newDb->mytb = $db;
            $newDb->getConnection();
            return $newDb->db;
        }
        
         function bo() {
            require_once("ConnectionManager.php");
            $newDb = new ConManagerMain();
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
        

function export($table,$data) {
            $db = self::connect();
            $resultDT=$db->query('select * from dynamic_table where id="'.$table.'"');
            $menuP=$resultDT->fetch_array();
            $wre=$menuP['where'];
            extract($data);
                $str = $wre;
          eval("\$str = \"$str\";");
                if( $wre != "" ){
		$sWhere = "WHERE ";
	        $sWhere .=$str;
               }
              $sql="select * from `".$menuP['view']."` ".$sWhere."";
              $resultLNMP = $db->query($sql);
            $bodb=self::bo();
            $dt=$bodb->fall($resultLNMP);
            return $dt;
        }
        
function cols($table) {
            $db = self::connect();
            $resultDT=$db->query('select * from dynamic_table where id="'.$table.'"');
            $menuP=$resultDT->fetch_array();
            $cols= array();
            $sql="SELECT column_name FROM information_schema.columns WHERE table_name='".$menuP['view']."'";
            $resultCOL = $db->query($sql);
            $bodb=self::bo();
            $rowcol=$bodb->fall($resultCOL);
            foreach($rowcol as $row)
            {
          $cols[]=$row['column_name']; 
            }
            return $cols;
        }
        
function get_data($wre,$table) {
            $db = self::connect();  
            $str = $wre;
             eval("\$str = \"$str\";");
    
                  if( $wre != "" ){
         
	        $sWhere = "WHERE ";
			
	        $sWhere .=$str;
               }
            $sQuery = "SELECT * FROM `".$table."` ".$sWhere;
            $result = $db->query($sQuery);
            $bodb=self::bo();
            $dt=$bodb->fall($result);
            return $dt;
        }

        
function get_data_er($wre,$table) {
            $db = self::connect();  
            $str = $wre;
             eval("\$str = \"$str\";");
    
                  if( $wre != "" ){
         
	        $sWhere = "WHERE ";
			
	        $sWhere .=$str;
               }
            $sQuery = "SELECT * FROM `".$table."` ".$sWhere;
            $result = $db->query($sQuery);
            $bodb=self::bo();
            $dt=$bodb->fall_er($result);
            return $dt;
        }
        
        
        
function get_left_navigation_menu() {
           $db = self::connect();
           $sql="select * from get_left_navigation_menu";
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol;
        }
        
        
  
        
        
function get_left_navigation_menu_parents() 
        {
           $db = self::connect();
           $sql="select * from get_left_navigation_menu where parent_id=0 and action=0";
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol;
        }
        
function get_left_navigation_menu_sub($id) 
       {
           $db = self::connect();
            $userlevel = $_SESSION['userlevel'];
           $sql='select * from get_left_navigation_menu where parent_id="'.$id.'" and action=0 and FIND_IN_SET("'.$userlevel.'",get_left_navigation_menu.userlevel) ORDER BY id';
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol;
        }
function get_left_navigation_menu_dtls($id) 
       {
           $db = self::connect();
           $sql='select * from get_left_navigation_menu where id="'.$id.'"';
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol;
       }
function get_employee_dtls($employee_number) 
       {
           $db = self::connect();
           $sql='SELECT * FROM user_master where user_master.Number="'.$employee_number.'"';
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol;
       }       
        
function get_dynamic_table($id) 
       {
           $db = self::connect();
           $sql='select * from dynamic_table where id="'.$id.'"';
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol;
        }


function exec($qry) 
        {
$db = self::connect();
$sql=$qry;
$result = $db->query($sql);
$bodb=self::bo();
$rowcol=$bodb->fall($result);
return $rowcol;
        }    
        
function exec_res($qry) 
        {
$db = self::connect();
$sql=$qry;
$result = $db->query($sql);
return $result;
        }         
        
 
        
function msExec($sql)
   {
   $connection = sybase_connect("10.10.10.9","fastreact","");
   $db = sybase_select_db("FR_MIAMI", $connection); 
   $sql_result = sybase_query($sql,$connection);
  while ($row = sybase_fetch_array($sql_result)){   
      $rrow[]=$row;
  }
     return $rrow;
  }
  
     
function get_data_foredt($wre,$table) {
            $db = self::connect();  
            $str = $wre;
             eval("\$str = \"$str\";");
    
                  if( $wre != "" ){
         
	        $sWhere = "WHERE ";
			
	        $sWhere .=$str;
               }
            $sQuery = "SELECT * FROM `".$table."` ".$sWhere;
            $result = $db->query($sQuery);
            while($row = $result->fetch_assoc())
                 {
                 $array[$row['id']] = $row['val'];
                 }
         return $array;
        }  
  
  
  
  
  
  
  
  
  
 
  function gett_simple_report($id) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $actual_image_name = $_SESSION['actual_image_name'];
            $date = $this->getDate();
            extract($data);
			
			
           $sql = "SELECT
	tbl_emp_grievance.emp_name,
	tbl_emp_grievance.emp_number,
CASE
		
		WHEN tbl_emp_grievance.nature_of_empl = '1' THEN
		'Permanent Employment' 
		WHEN tbl_emp_grievance.nature_of_empl = '2' THEN
		'Temporary Employment' 
		WHEN tbl_emp_grievance.nature_of_empl = '3' THEN
		'Contract Employment' 
		WHEN tbl_emp_grievance.nature_of_empl = '4' THEN
		'Part-Time Employment' 
		WHEN tbl_emp_grievance.nature_of_empl = '5' THEN
		'Internship' ELSE '0' 
	END AS nature_of_empl,
	tbl_emp_grievance.date_of_Incident,
	tbl_emp_grievance.location_Incident,
	tbl_emp_grievance.witnesses_name,
	tbl_emp_grievance.describe_Incident,
	tbl_emp_grievance.policies_violated,
	tbl_emp_grievance.resolution_Req
 
FROM
	tbl_emp_grievance 
WHERE
	tbl_emp_grievance.flag = '1' 
	AND tbl_emp_grievance.id = '$id'";


			 
		$resultLNMP = $db->query($sql);
$finfo = $resultLNMP->fetch_fields();
foreach ($finfo as $val) {
            $cols[]=$val->name; 
}
$bodb=self::bo();
$dt=$bodb->fall($resultLNMP);
$dt[dt]=$dt;
$dt[cols]=$cols;
return $dt;
}

		
		
 


       
}   





    ?>
