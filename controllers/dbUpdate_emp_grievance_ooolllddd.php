<?php

require_once("../class.login.php");
require_once("../config.php");
$log = new logmein();

if ($log->logincheck($_SESSION['loggedin']) == false) {
    header("Location: http://$webhost/login.php");
}

class dbUpdate {

    function connect() {
        require_once("ConnectionManager.php");
        $newDb = new ConManagerMain();
        $newDb->getConnection();
        return $newDb->db;
    }

    function connect_to_cloud() {
        require_once("ConnectionManager.php");
        $newDb = new ConManagerMain();
        $newDb->getConnection();
        return $newDb->db;
    }

    function connect_999() {
        require_once("ConnectionManager_999.php");
        $newDb = new ConManagerMain_new();
        $newDb->getConnection();
        return $newDb->db;
    }

    function connect2() {
        require_once("ConnectionManager.php");
        $newDb = new ConManagerMain();
        $newDb->mytb = 'gate_pass';
        $newDb->getConnection();
        return $newDb->db;
    }

    function connect3() {
        require_once("ConnectionManager.php");
        $newDb = new ConManagerMain();
        $newDb->mytb = 'gatepass';
        $newDb->host = '192.168.150.80';
        $newDb->getConnection();
        return $newDb->db;
    }

    function bo_999() {
        require_once("ConnectionManager_999.php");
        $newDb = new ConManagerMain_new();
        return $newDb;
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

    function getBasicOperation() {
        require_once("BasicOperations.php");
        $basicOperation = new BasicOperation();
        return $basicOperation;
    }

    function sendMail($to, $body, $uname) {
        shell_exec("php sendMail.php $to $body $uname > /dev/null 2>/dev/null &");
    }

    function getDate() {
        $today = date("Y-m-d h:i:s");
        return $today;
    }

    function getlog_location() {
        $factory = $_SESSION['Location'];
        return $factory;
    }

    function set_location($factory) {
        $_SESSION['Location'] = $factory;
        return 1;
    }





//LOAD EMP NUMBER FROM SESSION


function get_all_employee_numbers($data){




        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $date = $this->getDate();
	 $sql = "SELECT
	grievance.users_with_mail.emp_no AS val,
	grievance.users_with_mail.id AS id 
FROM
	grievance.users_with_mail 
WHERE
	grievance.users_with_mail.emp_no = '".$userID."' 
ORDER BY
	grievance.users_with_mail.emp_no";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }








// GET EMP NAME


function get_employee_name($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $date = $this->getDate();
		$sql = "SELECT
	grievance.users_with_mail.emp_name AS VAL,
	grievance.users_with_mail.id AS ID 
FROM
	grievance.users_with_mail 
WHERE
	grievance.users_with_mail.emp_no = '".$userID."' 
ORDER BY
	grievance.users_with_mail.emp_no
		";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }







//INSERT PROBLEM TO DB    



function submit_my_grievance($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        extract($data);
		
				
      $sqlmaster = "INSERT INTO grievance.tbl_emp_grievance(
		emp_name,
		date_submitted,
		emp_number,
		nature_of_empl,
		date_of_Incident,
		time_of_Incident,
		location_Incident,
		witnesses_name,
		describe_Incident,
		policies_violated,
		resolution_Req,

		flag
		)
		VALUES
		( '" . $emp_name . "',
			'" . $date_submitted . "',
			'" . $emp_number . "',
			'" . $nature_of_empl . "',
			'" . $date_of_Incident . "',
			'" . $time_of_Incident . "',
			'" . $location_Incident . "',			
			'" . $witnesses_name . "',
			'" . $describe_Incident . "',
			'" . $policies_violated . "',
			'" . $resolution_Req . "',
			'1')";
		
	$resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;     

 }
 
 
 
 
 
 
 

  function delete_detail($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $actual_image_name = $_SESSION['actual_image_name'];
            $date = $this->getDate();
            extract($data);
			
			
             $sqlmaster = "DELETE 
			FROM
				help_desk.user_concerns 
			WHERE
				`emp_no` = '".$emp_no."' 
				AND `emp_mail` = '".$emp_mail."' 
				AND `emp_dept` = '".$emp_dept."' 
				AND `section` = '".$section."' 
				AND `department` = '".$department."' 
				AND `summary` = '".$summary."' 
				AND `problem` = '".$problem."' 
				AND `attachment` = '".$actual_image_name."'";


			 $resultmaster = $db->query($sqlmaster);    
				   return $resultmaster;
		}
 
 
 
 
 
  function load_all_the_complains($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $actual_image_name = $_SESSION['actual_image_name'];
            $date = $this->getDate();
            extract($data);
			
			
           echo $sqlmaster = "SELECT
			 grievance.tbl_emp_grievance.id,
				grievance.tbl_emp_grievance.emp_name, 
				grievance.tbl_emp_grievance.date_submitted, 
				grievance.tbl_emp_grievance.emp_number, 
			
		CASE 
	WHEN grievance.tbl_emp_grievance.nature_of_empl = '1' THEN
		'Permanent Employment'
	WHEN grievance.tbl_emp_grievance.nature_of_empl = '2' THEN
		'Temporary Employment'
	WHEN grievance.tbl_emp_grievance.nature_of_empl = '3' THEN
		'Contract Employment'
	WHEN grievance.tbl_emp_grievance.nature_of_empl = '4' THEN
		'Part-Time Employment'
	WHEN grievance.tbl_emp_grievance.nature_of_empl = '5' THEN
		'Internship'
	ELSE
		0
END AS nature_of_empl,
	
				grievance.tbl_emp_grievance.date_of_Incident, 
				grievance.tbl_emp_grievance.time_of_Incident, 
				grievance.tbl_emp_grievance.location_Incident, 
				grievance.tbl_emp_grievance.witnesses_name, 
				grievance.tbl_emp_grievance.describe_Incident, 
				grievance.tbl_emp_grievance.policies_violated, 
				grievance.tbl_emp_grievance.resolution_Req
				
			FROM
				grievance.tbl_emp_grievance
				
			WHERE
			grievance.tbl_emp_grievance.flag = '1'";



			 $result = $db->query($sqlmaster);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
		}
		
		
		
 
  function load_complains($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $actual_image_name = $_SESSION['actual_image_name'];
            $date = $this->getDate();
            extract($data);
			
			
             $sqlmaster = "SELECT
	grievance.assign_grievances_to_dept.id,
	grievance.assign_grievances_to_dept.emp_name,
	grievance.assign_grievances_to_dept.emp_number,
	CASE
WHEN grievance.assign_grievances_to_dept.nature_of_empl = 'Permanent Employment' THEN
	'Permanent Employment'
WHEN grievance.assign_grievances_to_dept.nature_of_empl = 'Temporary Employment' THEN
	'Temporary Employment'
WHEN grievance.assign_grievances_to_dept.nature_of_empl = 'Contract Employment' THEN
	'Contract Employment'
WHEN grievance.assign_grievances_to_dept.nature_of_empl = 'Part-Time Employment' THEN
	'Part-Time Employment'
WHEN grievance.assign_grievances_to_dept.nature_of_empl = 'Internship' THEN
	'Internship'
ELSE
	0
END AS nature_of_empl,
 DATE(
	grievance.assign_grievances_to_dept.date_of_Incident
) AS date_of_Incident,
 grievance.assign_grievances_to_dept.location_Incident,
 grievance.assign_grievances_to_dept.witnesses_name,
 grievance.assign_grievances_to_dept.describe_Incident,
 grievance.assign_grievances_to_dept.policies_violated,
 grievance.assign_grievances_to_dept.resolution_Req,
 CONCAT(
	department_master.location,
	' - ',
	department_master.department
) AS assign_dept,
 assign_grievances_to_dept.remark
FROM
	grievance.assign_grievances_to_dept
LEFT OUTER JOIN department_master ON grievance.assign_grievances_to_dept.assign_dept = department_master.id
WHERE
	grievance.assign_grievances_to_dept.flag = '2'
";


			 $result = $db->query($sqlmaster);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
		}
		
		
		
 
  function assign_this($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
		//$actual_image_name = $_SESSION['actual_image_name'];
		
        $date = $this->getDate();


         
		
	$sql3 = "INSERT INTO grievance.assign_grievances_to_dept (
	emp_name,
	emp_number,
	nature_of_empl,
	date_of_Incident,
	location_Incident,
	witnesses_name,
	describe_Incident,
	policies_violated,
	resolution_Req,
	assign_dept,
	remark,
	flag,
	insert_time 
)
VALUES
	(
		'" . $emp_name . "',
		'" . $emp_number . "',
		'" . $nature_of_empl . "',
		'" . $date_of_Incident . "',
		'" . $location_Incident . "',
		'" . $witnesses_name . "',
		'" . $describe_Incident . "',
		'" . $policies_violated . "',
		'" . $resolution_Req . "',
		'" . $assign_dept . "',
		'" . $remark . "',
	'2',
	NOW())";
		
		
        $result3 = $db->query($sql3);
		
		$resultmaster3 = $db->query($result3);
		
		
		 $sql = "UPDATE grievance.tbl_emp_grievance 
		SET grievance.tbl_emp_grievance.flag = '2' 
		WHERE
			grievance.tbl_emp_grievance.id = '".$id."'
		";
			 
        $result = $db->query($sql);
		
		$resultmaster4 = $db->query($result); 
		

		
		if($resultmaster4=true)
        {
			
			return 1;
			
			}
		
		
		else{
			
			return 0;
			
			}	
			
		
        
    }
	
	
	
	
	
	
	
	
	
	
	
	function this_is_last_insert($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
		//$actual_image_name = $_SESSION['actual_image_name'];
		
        $date = $this->getDate();


         
		
	$sql3 = "INSERT INTO grievance.tbl_dept_head_assigned_grievances (
	emp_name,
	emp_number,
	nature_of_empl,
	date_of_Incident,
	location_Incident,
	witnesses_name,
	describe_Incident,
	policies_violated,
	resolution_Req,
	assign_dept,
	remark,
	solution,
	backsssol,
	res_person,
	flag,
	insert_time 
)
VALUES
	(
		'" . $emp_name . "',
		'" . $emp_number . "',
		'" . $nature_of_empl . "',
		'" . $date_of_Incident . "',
		'" . $location_Incident . "',
		'" . $witnesses_name . "',
		'" . $describe_Incident . "',
		'" . $policies_violated . "',
		'" . $resolution_Req . "',
		'" . $assign_dept . "',
		'" . $remark . "',
		'" . $solution . "',
		'" . $backsssol . "',
		'" . $res_person . "',
		'3',
		NOW())";
		
		
        $result3 = $db->query($sql3);
		
		$resultmaster3 = $db->query($result3);
		
		
		 $sql = "UPDATE grievance.tbl_emp_grievance 
		SET grievance.tbl_emp_grievance.flag = '3' 
		WHERE
			grievance.tbl_emp_grievance.id = '".$id."'
		";
			 
        $result = $db->query($sql);
		
		$resultmaster4 = $db->query($result); 
		
		
		
		
		 $sql2 = "UPDATE grievance.assign_grievances_to_dept 
		SET grievance.assign_grievances_to_dept.flag = '3' 
		WHERE
			grievance.assign_grievances_to_dept.id = '".$id."'
		";
			 
        $result2 = $db->query($sql2);
		
		$resultmaster5 = $db->query($result2); 
		

		
		if($resultmaster5=true)
        {
			
			return 1;
			
			}
		
		
		else{
			
			return 0;
			
			}	
			
		
        
    }
 
 
 
 
 
 function remove_Question_askkkk($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $actual_image_name = $_SESSION['actual_image_name'];
            $date = $this->getDate();
            extract($data);
			
			
           $sqlmaster = "DELETE 
			FROM
				grievance.tbl_emp_grievance
			WHERE
				grievance.tbl_emp_grievance.id = '".$id."'";


			 $result = $db->query($sqlmaster);
        		return $rowcol;
		}
 

 
 
 
 
 
  function load_the_detailSSS($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $actual_image_name = $_SESSION['actual_image_name'];
            $date = $this->getDate();
            extract($data);
			
			
           $sqlmaster = "SELECT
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
	AND tbl_emp_grievance.id = '".$id."'";


			 
			 $result = $db->query($sqlmaster);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
		
		}
 
 
 
 
 
 
 
 
 
 
 
  function load_the_detailSSS($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $actual_image_name = $_SESSION['actual_image_name'];
            $date = $this->getDate();
            extract($data);
			
			
           $sqlmaster = "select
			hod_of_departments.name_of_hod
			
			from
			hod_of_departments
			
			LEFT OUTER JOIN
			assign_grievances_to_dept on hod_of_departments.id = assign_grievances_to_dept.assign_dept
			
			LEFT OUTER JOIN
			tbl_emp_grievance on assign_grievances_to_dept.id = tbl_emp_grievance.id
			
			where 
				tbl_emp_grievance.id = '".$id."'";


			 
			 $result = $db->query($sqlmaster);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
		
		}
 
 
 
 
 
 
 
 
 
 
 
  function get_ddetails($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $actual_image_name = $_SESSION['actual_image_name'];
            $date = $this->getDate();
            extract($data);
			
			
           $sqlmaster = "SELECT
	grievance.assign_grievances_to_dept.emp_name,
	grievance.assign_grievances_to_dept.emp_number,
	CASE
WHEN grievance.assign_grievances_to_dept.nature_of_empl = 'Permanent Employment' THEN
	'Permanent Employment'
WHEN grievance.assign_grievances_to_dept.nature_of_empl = 'Temporary Employment' THEN
	'Temporary Employment'
WHEN grievance.assign_grievances_to_dept.nature_of_empl = 'Contract Employment' THEN
	'Contract Employment'
WHEN grievance.assign_grievances_to_dept.nature_of_empl = 'Part-Time Employment' THEN
	'Part-Time Employment'
WHEN grievance.assign_grievances_to_dept.nature_of_empl = 'Internship' THEN
	'Internship'
ELSE
	0
END AS nature_of_empl,
 grievance.assign_grievances_to_dept.date_of_Incident,
 grievance.assign_grievances_to_dept.location_Incident,
 grievance.assign_grievances_to_dept.witnesses_name,
 grievance.assign_grievances_to_dept.describe_Incident,
 grievance.assign_grievances_to_dept.policies_violated,
 grievance.assign_grievances_to_dept.resolution_Req,
 CONCAT(
	department_master.location,
	' - ',
	department_master.department
) AS assign_dept,
 assign_grievances_to_dept.remark
FROM
	grievance.assign_grievances_to_dept
LEFT OUTER JOIN department_master ON grievance.assign_grievances_to_dept.assign_dept = department_master.id
WHERE
	grievance.assign_grievances_to_dept.flag = '2'
AND assign_grievances_to_dept.id = '".$id."'
";


			 
			 $result = $db->query($sqlmaster);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
		
		}
		
		
		
		
 
  function get_assign_departmentssssssss($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $actual_image_name = $_SESSION['actual_image_name'];
            $date = $this->getDate();
            extract($data);
			
			
            $sqlmaster = "SELECT

    CONCAT(
        CASE
            WHEN departments_data.loccation = '1' THEN 'DICKWELLA'
            WHEN departments_data.loccation = '2' THEN 'PITIGALA'
            WHEN departments_data.loccation = '3' THEN 'CENTRAL'
            ELSE '0'
        END,
        ' - ',
        departments_data.departments
    ) AS VAL,
	departments_data.id as ID
FROM departments_data
";


			 
			 $result = $db->query($sqlmaster);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
		
		}
 
 
 
 
 function get_search_depat_vise_assign_dept($data) {
		
		

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


           $sql = "SELECT
				department_master.id AS ID,
				CONCAT( department_master.location, ' - ', department_master.department ) AS VAL 
			FROM
				department_master";

        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
 
 
 
 
 
 
 
 
 
 
 
 
 	function gett_complaint_vise($dept_issue_goes) {
		
        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
 

    $sql = "SELECT
	
	`assign_grievances_to_dept`.`emp_name` AS `emp_name`,
	`assign_grievances_to_dept`.`emp_number` AS `emp_number`,
	`assign_grievances_to_dept`.`nature_of_empl` AS `nature_of_empl`,
	`assign_grievances_to_dept`.`date_of_Incident` AS `date_of_Incident`,
	`tbl_emp_grievance`.`time_of_Incident` AS `time_of_Incident`,
	`assign_grievances_to_dept`.`location_Incident` AS `location_Incident`,
	`assign_grievances_to_dept`.`witnesses_name` AS `witnesses_name`,
	`assign_grievances_to_dept`.`describe_Incident` AS `describe_Incident`,
	`assign_grievances_to_dept`.`policies_violated` AS `policies_violated`,
	`assign_grievances_to_dept`.`resolution_Req` AS `resolution_Req`,
	`assign_grievances_to_dept`.`assign_dept` AS `dept_issue_goes`,
	`assign_grievances_to_dept`.`remark` AS `remark` 
FROM
	(
		`assign_grievances_to_dept`
		LEFT JOIN `tbl_emp_grievance` ON ((
				`assign_grievances_to_dept`.`id` = `tbl_emp_grievance`.`id` 
			))) 
WHERE
	(
		`assign_grievances_to_dept`.`flag` = '2' 
	AND assign_grievances_to_dept.assign_dept = '".$dept_issue_goes."' 
	)";

        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
 
 
 
 

 

}






?>
