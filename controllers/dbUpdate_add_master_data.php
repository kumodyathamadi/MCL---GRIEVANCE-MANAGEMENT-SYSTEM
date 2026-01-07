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



function add_departments_to_master_data($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        extract($data);
		
				
      $sqlmaster = "INSERT INTO grievance.departments_data(
		loccation,
		departments

		)
		VALUES
		( '" . $loccation . "',
			'" . $departments . "')
	
		";
		
	$resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;     

 }
 
 
 
 
 
 
 
 function assign_dept_hods($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        extract($data);
		
				
      $sqlmaster2 = "INSERT INTO grievance.hod_of_departments (
	department,
	locationn,
	name_of_hod,
	email_of_hod
)
VALUES
	(
		'" . $department . "',
		'" . $locationn . "',
		'" . $name_of_hod . "',
		'" . $email_of_hod . "'
	)";
			
			
		
	$resultmaster = $db->query($sqlmaster2);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;     

 }
 
 
 
 
 
 
 

 
  function load_depts($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        extract($data);
		
				
      $sqlmaster = "SELECT distinct
   
        departments_data.departments AS VAL
FROM
    departments_data";
		
	
			 $result = $db->query($sqlmaster);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
   

 }
 

	
 
 
 
 

 

}






?>
