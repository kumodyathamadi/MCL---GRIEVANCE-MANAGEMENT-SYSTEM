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



 function get_next_barcode($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT
CONCAT(MAIN.origin,'-00',ifnull(MAIN.max_no,0)+1) as val
FROM
( 
SELECT

'MCL-D' AS origin,
max(tbl_smpl_old_lib.id) as max_no
FROM tbl_smpl_old_lib
)MAIN";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	
	function get_original_barcode($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT
CONCAT('MCL-D-',crm.sample_room_incentive_master.id) AS id,
crm.sample_room_incentive_master.design_reference AS val

FROM
	`crm`.`sample_room_incentive_master`
WHERE
	(
		`crm`.`sample_room_incentive_master`.design_reference = '".$select_design."'
	)
";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	
		function get_item_type($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "
		 SELECT

crm.sample_room_incentive_master.design_reference,
sample_room_incentive_master.item AS val

FROM
	`crm`.`sample_room_incentive_master`
WHERE
	(
		`crm`.`sample_room_incentive_master`.design_reference = '".$select_design."'
	)
	
	GROUP BY
sample_room_incentive_master.item
";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	function get_tna_style($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT
tbl_tna_style.style_id AS id,
tbl_tna_style.style AS val
FROM
tbl_tna_style
GROUP BY
tbl_tna_style.style_id";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	
	
	
	function get_dept_data($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT DISTINCT
crm.tblmasbuyerdepartment.intBuyerDepartmentId AS id,
crm.tblmasbuyerdepartment.strBuyerDepartmentName AS val,
crm.tblmasbuyerdepartment.intBuyerId,
crm.tblmasbuyer.strBuyerName
FROM
crm.tblmasbuyerdepartment
INNER JOIN crm.tblmasbuyer ON crm.tblmasbuyerdepartment.intBuyerId = crm.tblmasbuyer.intBuyerId
WHERE
crm.tblmasbuyer.strBuyerName ='".$buyer."'
GROUP BY
	crm.tblmasbuyerdepartment.intBuyerDepartmentId";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
		function get_dept_data_master($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT DISTINCT
crm.tblmasbuyerdepartment.intBuyerDepartmentId AS id,
crm.tblmasbuyerdepartment.strBuyerDepartmentName AS val,
crm.tblmasbuyerdepartment.intBuyerId
FROM
crm.tblmasbuyerdepartment
WHERE
crm.tblmasbuyerdepartment.intBuyerId ='".$buyer."'
GROUP BY
	crm.tblmasbuyerdepartment.intBuyerDepartmentId";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	function get_sesion_data($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


          $sql = "SELECT DISTINCT
crm.tblmasseason.intSeasonId AS id,
crm.tblmasseason.strSeasonName AS val,
crm.tblmasseason.intBuyerId,
crm.tblmasbuyer.strBuyerName
FROM
crm.tblmasseason
INNER JOIN crm.tblmasbuyer ON crm.tblmasseason.intBuyerId = crm.tblmasbuyer.intBuyerId
WHERE
crm.tblmasbuyer.strBuyerName = '".$buyer."'
GROUP BY
tblmasseason.intSeasonId";

        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	//----
		
	function get_search_category($data) {
		
		

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


           $sql = "SELECT
	sts.tbl_smpl_confirm_in_lib.design_referance as val,
	sts.tbl_smpl_confirm_in_lib.design_referance as val
FROM
	sts.tbl_smpl_confirm_in_lib
	GROUP BY
		sts.tbl_smpl_confirm_in_lib.design_referance";

        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	
	
	
	
	function get_style_wise_image($style) {
		
		
	
		

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


             $sql = "SELECT
	tbl_smpl_confirm_in_lib.order_id, 
	tbl_smpl_confirm_in_lib.design_referance, 
	tbl_smpl_confirm_in_lib.item, 
	tbl_smpl_confirm_in_lib.buyer, 
	tbl_smpl_confirm_in_lib.department, 
	tbl_smpl_confirm_in_lib.seasion, 
	tbl_smpl_confirm_in_lib.image, 
	tbl_smpl_confirm_in_lib.SAMPLE_LIBRARY_QTY
FROM
	tbl_smpl_confirm_in_lib
WHERE
	tbl_smpl_confirm_in_lib.design_referance = '".$style."'";

        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	
	
	function get_sesion_data_master($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


          $sql = "SELECT DISTINCT
crm.tblmasseason.intSeasonId AS id,
crm.tblmasseason.strSeasonName AS val,
crm.tblmasseason.intBuyerId
FROM
crm.tblmasseason

WHERE
crm.tblmasseason.intBuyerId = '".$buyer."'
GROUP BY
tblmasseason.intSeasonId";

        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	
	function get_next_mch_req_no($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT
CONCAT(MAIN.origin,ifnull(MAIN.max_no,0)+1) as val
FROM
( 
SELECT
'MCL-M-S-REQ-' AS origin,
max(tbl_mch_smpl_request.id) as max_no
FROM tbl_mch_smpl_request
)MAIN";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	
	function get_factory_of_logged_in_user($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


        $sql = "SELECT DISTINCT
user_master_log.Id,
user_master_log.Number,
user_master_log.KnownName,
CONCAT(user_master_log.Number,'-',user_master_log.KnownName) as idname
FROM
user_master_log
WHERE
user_master_log.Number = '$userID'
";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	function save_smpl_details($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
		$actual_image_name = $_SESSION['actual_image_name'];
		$actual_image_name_cad = $_SESSION['actual_image_name_cad'];
		                                
		
		
        $date = $this->getDate();


        $sql = "INSERT INTO sts.tbl_smpl_main (
				actual_image_name,
				smpl_cad_img,
				int_buyer,
				department,
				flag,
				Date,
	            remarks,
				barcode,
				location,
				seasion,
       		    sample_qty,
				style,
				price,
				dev_type
        )
                VALUES
                ( '".$actual_image_name."',
				 '".$actual_image_name_cad."',
				'".$buyer."',
				'".$dept."',
				 '1',
				'".$date."',
				'".$remarks."',
				'".$barcode."',
                '".$location."',
				'".$seasion."',
				'".$smpl_qty."',
				'".$style."',
				'".$price."',
				'".$dev_type."'
				)";
        $result = $db->query($sql);
		
		$resultmaster = $db->query($result);   
		
		if($resultmaster=true)
        {
			
			return 1;
			
			}
		
		
		else{
			
			return 0;
			
			}	
			
		
        
    }
	
	
		function get_lib_data($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT
 tbl_smpl_main.id,
 tbl_smpl_main.actual_image_name,
 tbl_smpl_main.int_buyer,
 tbl_smpl_main.department,
 tbl_smpl_main.flag,
 tbl_smpl_main.Date,
 tbl_smpl_main.remarks,
 tbl_smpl_main.barcode,
 tbl_smpl_main.location,
 tbl_smpl_main.seasion,
 tbl_smpl_main.sample_qty,
 tbl_smpl_main.style
FROM
	`tbl_smpl_main`";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	function get_all_smpl_img($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT
	tbl_smpl_confirm.order_id AS barcode,
	tbl_smpl_confirm.design_referance as style,
	tbl_smpl_confirm.buyer as int_buyer,
	tbl_smpl_confirm.department,
	tbl_smpl_confirm.seasion,
	SUM(tbl_smpl_confirm.SAMPLE_LIBRARY_QTY) AS LIB_QTY,
	costing_order_master.actual_image_name

FROM
	tbl_smpl_confirm
LEFT JOIN costing_order_master ON tbl_smpl_confirm.design_referance = costing_order_master.design_reference
GROUP BY
tbl_smpl_confirm.design_referance

UNION ALL
SELECT
sts.tbl_smpl_old_lib.barcode,
sts.tbl_smpl_old_lib.style,
crm.tblmasbuyer.strBuyerName AS int_buyer,
crm.tblmasbuyerdepartment.strBuyerDepartmentName AS department,
crm.tblmasseason.strSeasonName AS seasion,
Sum(sts.tbl_smpl_old_lib.sample_qty) AS LIB_QTY,
IFNULL(crm.costing_order_master.actual_image_name,sts.tbl_smpl_old_lib.actual_image_name)AS actual_image_name

FROM
sts.tbl_smpl_old_lib
INNER JOIN crm.tblmasbuyer ON sts.tbl_smpl_old_lib.int_buyer = crm.tblmasbuyer.intBuyerId
INNER JOIN crm.tblmasbuyerdepartment ON sts.tbl_smpl_old_lib.department = crm.tblmasbuyerdepartment.intBuyerDepartmentId
INNER JOIN crm.tblmasseason ON sts.tbl_smpl_old_lib.seasion = crm.tblmasseason.intSeasonId
LEFT JOIN  crm.costing_order_master ON sts.tbl_smpl_old_lib.style = crm.costing_order_master.design_reference
GROUP BY
sts.tbl_smpl_old_lib.style";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	
		function get_barcode_to_sticker($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT DISTINCT
tbl_smpl_confirm.order_id AS id,
tbl_smpl_confirm.order_id AS val
FROM
tbl_smpl_confirm
WHERE
tbl_smpl_confirm.flag = '1' 
GROUP BY
tbl_smpl_confirm.order_id

UNION ALL

SELECT DISTINCT
tbl_smpl_confirm_in_lib.order_id AS id,
tbl_smpl_confirm_in_lib.order_id AS val
FROM
tbl_smpl_confirm_in_lib
WHERE
tbl_smpl_confirm_in_lib.flag = '1' 
GROUP BY
tbl_smpl_confirm_in_lib.order_id
";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	function get_barcode_to_sticker_BUYING_ONLY($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT DISTINCT
tbl_buying_smpl_barcode.order_id AS id,
tbl_buying_smpl_barcode.order_id AS val
FROM
tbl_buying_smpl_barcode
WHERE
tbl_buying_smpl_barcode.flag = '1' 
GROUP BY
tbl_buying_smpl_barcode.order_id
";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	function get_barcode_to_sticker_tempory($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT DISTINCT
tbl_smpl_old_lib.id AS id,
tbl_smpl_old_lib.barcode as val
FROM
tbl_smpl_old_lib
WHERE
tbl_smpl_old_lib.flag = '1'
GROUP BY
tbl_smpl_old_lib.id
";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	function get_smpl_one_quantities($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT
	ROUND(SUM(sample_room_incentive_master.qty),0) AS last_day_smpl_qty,
Date(sample_room_incentive_master.date_mention) AS Date
FROM
	crm.`sample_room_incentive_master`
WHERE
				
			 DATE(
				sample_room_incentive_master.date_mention
			) = DATE(ADDDATE(NOW(), INTERVAL -1 DAY)
)";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
		function get_com_shop_smpl_qty($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT
				tbl_smpl_main_com_shop.id,
				COUNT(tbl_smpl_main_com_shop.id)AS total_smpl_qty_com_shop,
				'0' AS confirm_smpl,
				'0' AS drop_smpl,
				'0' AS reject_smpl
				FROM
				tbl_smpl_main_com_shop";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

function get_pro_type_new_dana($data) {

        $db = self::connect();
 
        $date = $this->getDate();
extract($data);

        $sql = "SELECT DISTINCT
	`mis`.`pl_product_types_crm`.`PROD_TYPE_NAME` AS `val`,
	`mis`.`pl_product_types_crm`.`PROD_TYPE_ID` AS `id`
FROM
	`mis`.`pl_product_types_crm`
WHERE
	(
		`mis`.`pl_product_types_crm`.`PROD_TYPE_NAME` <> ' ' AND
    `mis`.`pl_product_types_crm`.`PROD_TYPE_ID` = '".$pro_type."'
	)";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }





function add_orders_new_dana($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
		$actual_image_name = $_SESSION['actual_image_name'];
		$actual_image_name_cad = $_SESSION['actual_image_name_cad'];
		                                
		
		
        $date = $this->getDate();
		
		
		

if($design_reference!=''&& $actual_image_name !='' && $actual_image_name_cad !=''&& $buyer_id!='-1' && $department_id!='-1' && $season_id!='-1'&& $sample_type!='' && $garment_classification_id!='-1' && $tech_pack_received_date!='' &&  $art_work_received_date!=''&& $buying_sample_dispatch_date!=''  && $buying_sample_request_date!='' && $item!=''&& $main_fabric_type !='' && $pro_type!='-1' && $userID!='-1'&& $Dev_Submitted_Date!='' && $dev_type!='-1' && $Tech_pack_Rec_Date!=''&& $Hand_Over_Date !=''){


        $sql = "INSERT INTO `sts`.`costing_order_master` (
	`design_reference`,
	`buyer_id`,
     actual_image_name,
	`department_id`,
	`season_id`,
        `dev_type`,
	`costing`,
        `print`,
        `emb`,
        `digi_print`,
        `wash`,
	`garment_classification_id`,
	`tech_pack_received_date`,
	`art_work_received_date`,
	`buying_sample_dispatch_date`,
        `buying_sample_request_date`,
        `costing_request_date`,
         item,
	`color`,
	`fabric_quality`,
	`fabric_mill`,
	`fabric_moq`,
	`remarks`,
	`insert_user_id`,
	`insert_date`,
        `flag`,
        
        
        `air_way_bill_no`,
        `sketch`,
        `main_fabric_type`,
        `art_work`,
        `spec`,
        `pro_type`,
           `pkg_ho_main_fab`,`pkg_ho_other_fab`,
           `dev_merch`,dev_mail,sample_type,estimated_order_qty,print_type,Dev_Submitted_Date,Sample_QTY,int_dev_type,Tech_pack_Rec_Date,Hand_Over_Date,
		   based_on
        
        )
                VALUES
                ('".$design_reference."',
                '".$buyer_id."',
                '".$actual_image_name."',
                 '".$department_id."',
                 '".$season_id."',
                     
                 '".$dev_type."','".$costing."',
                     '".$print."',
                         '".$emb."','".$digi_print."',
                             '".$wash."',
                 '".$garment_classification_id."',
                 '".$tech_pack_received_date."', 
                 '".$art_work_received_date."', 
                 '".$buying_sample_dispatch_date."',
                 '".$buying_sample_request_date."',
                 '".$costing_request_date."',    
                '".$item."',
                '".$color."',
                '".$fabric_quality."',
                '".$fabric_mill."',
                '".$fabric_moq."',
                '".$remarks."',    
                '" .$userID."',
                '" .$date."',
                '1',
               
                 
                '" .$air_way_bill_no."','" .$actual_image_name_cad."','" .$main_fabric_type."','" .$art_work."','".$spec."','".$pro_type."','".$pkg_ho_main_fab."','".$pkg_ho_other_fab."','".$userID."','".$dev_mail."','".$sample_type."','".$estimated_order_qty."','".$print_type."','".$Dev_Submitted_Date."','".$Sample_QTY_d."','".$dev_type."','".$Tech_pack_Rec_Date."','".$Hand_Over_Date."','1')";
        $result = $db->query($sql);
		
		 
		
		$resultmaster = $db->query($result);  
		
		
		    $sql1 = "INSERT INTO `crm`.`costing_order_master` (
	`design_reference`,
	`buyer_id`,
     actual_image_name,
	`department_id`,
	`season_id`,
        `dev_type`,
	`costing`,
        `print`,
        `emb`,
        `digi_print`,
        `wash`,
	`garment_classification_id`,
	`tech_pack_received_date`,
	`art_work_received_date`,
	`buying_sample_dispatch_date`,
        `buying_sample_request_date`,
        `costing_request_date`,
         item,
	`color`,
	`fabric_quality`,
	`fabric_mill`,
	`fabric_moq`,
	`remarks`,
	`insert_user_id`,
	`insert_date`,
        `flag`,
        
        
        `air_way_bill_no`,
        `sketch`,
        `main_fabric_type`,
        `art_work`,
        `spec`,
        `pro_type`,
           `pkg_ho_main_fab`,`pkg_ho_other_fab`,
           `dev_merch`,dev_mail,sample_type,estimated_order_qty,print_type,Dev_Submitted_Date,Sample_QTY,int_dev_type,Tech_pack_Rec_Date,Hand_Over_Date,
		   based_on
        
        )
                VALUES
                ('".$design_reference."',
                '".$buyer_id."',
                '".$actual_image_name."',
                 '".$department_id."',
                 '".$season_id."',
                     
                 '".$dev_type."','".$costing."',
                     '".$print."',
                         '".$emb."','".$digi_print."',
                             '".$wash."',
                 '".$garment_classification_id."',
                 '".$tech_pack_received_date."', 
                 '".$art_work_received_date."', 
                 '".$buying_sample_dispatch_date."',
                 '".$buying_sample_request_date."',
                 '".$costing_request_date."',    
                '".$item."',
                '".$color."',
                '".$fabric_quality."',
                '".$fabric_mill."',
                '".$fabric_moq."',
                '".$remarks."',    
                '" .$userID."',
                '" .$date."',
                '1',
               
                 
                '" .$air_way_bill_no."','" .$actual_image_name_cad."','" .$main_fabric_type."','" .$art_work."','".$spec."','".$pro_type."','".$pkg_ho_main_fab."','".$pkg_ho_other_fab."','".$userID."','".$dev_mail."','".$sample_type."','".$estimated_order_qty."','".$print_type."','".$Dev_Submitted_Date."','".$Sample_QTY_d."','".$dev_type."','".$Tech_pack_Rec_Date."','".$Hand_Over_Date."','1')";
        $result1 = $db->query($sql1);
        $resultmaster1 = $db->query($result1);  
		
		
		
		 
		
			
		if($resultmaster=true)
        {
			

			return 1;
			}
		
		
		else{
			
			return 0;
			
			}	
		
		

}

}



	function add_target_new_dana($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
		$actual_image_name = $_SESSION['actual_image_name'];
		$actual_image_name_cad = $_SESSION['actual_image_name_cad'];
		                                
		
		
        $date = $this->getDate();


        $sql = "INSERT INTO sts.tbl_monthly_target (
				buyer,
				department,
				season,
				s_month,
				tgt_order_qty,
				tgt_cad_qty,
	            tgt_smpl_qty,
				tgt_costing_qty,
				insert_date,
				insert_user,
       		    flag
				
        )
                VALUES
                ( '".$buyer_id."',
				 '".$department_id."',
				'".$season_id."',
				'".$target_month."',
				'".$Order_target."',
				'".$cad_target."',
				'".$smpl_target."',
                '".$costing_target."',
				'".$date."',
				'".$userID."',
				'1')";
        $result = $db->query($sql);
		
		$resultmaster = $db->query($result);   
		
		if($resultmaster=true)
        {
			
			return 1;
			
			}
		
		
		else{
			
			return 0;
			
			}	
			
		
        
    }

function check_monthly_active_target($data) {

        $db = self::connect();
 
        $date = $this->getDate();
extract($data);

          $sql = "SELECT
tbl_monthly_target.buyer,
tbl_monthly_target.department,
tbl_monthly_target.season,
tbl_monthly_target.s_month,
tbl_monthly_target.flag
FROM `tbl_monthly_target`
WHERE
tbl_monthly_target.buyer = '".$buyer_id."'
AND tbl_monthly_target.department = '".$department_id."'
AND tbl_monthly_target.season = '".$season_id."'
AND YEAR(tbl_monthly_target.s_month) ='".$year."'
AND MONTH(tbl_monthly_target.s_month) ='".$month."'
GROUP BY
tbl_monthly_target.buyer,
tbl_monthly_target.department,
tbl_monthly_target.season";

  $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);



if(sizeof($rowcol)==0)
{
	
	return 0;  
	}
	
	
	
	else{
		return 1;
		
		}
	
	}






function add_smpl_tempory($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
		$actual_image_name = $_SESSION['actual_image_name'];
		$actual_image_name_cad = $_SESSION['actual_image_name_cad'];
        $date = $this->getDate();


           $sql = "INSERT INTO sts.tbl_smpl_confirm_in_lib (
	order_id,
	design_referance,
	buyer,
	department,
	seasion,
	smpl_qty,
	insert_date,
	insert_user,
	flag,
	item,
	type,
	SAMPLE_LIBRARY_QTY,
	SEND_FACTORY_QTY,
	SEND_WASHING_QTY,
	SEND_BUYER_QTY,
	SEND_BUYING_OFFICE_QTY,
	TOTAL_SEND_QTY,
	image
)
VALUES
	(
		'".$order_id."',
		'".$design_reference."', 
		'".$buyer."',
		'".$dept."',
		'".$seasion."',
		'".$Sample_QTY_d."',
		'".$date ."',
		'".$userID ."',
		'1',
		'".$item_type ."',
		'".$sample_type ."',
		'".$smpl_library ."',
		'".$send_factory ."',
		'".$wash_send_smpl ."',
		'".$send_buyer_qty ."',
		'".$send_bying_ofz_qty ."',
		'".$total_smpl ."',
		'".$actual_image_name ."')";
		
		
				
        $result3 = $db->query($sql);
		
		$resultmaster3 = $db->query($result3);
		
		
		
		
		 $sql4 = "INSERT INTO sts.max_barcode (Order_ID)
VALUES
	('1')

";
	
	
        $result4 = $db->query($sql4);
		
		$resultmaster4 = $db->query($result4); 
	
		
		
		
		if($resultmaster4=true)
        {
			
			return 1;
			
			}
		
		
		else{
			
			return 0;
			
			}	
			
		
        
    
		}




}






?>
