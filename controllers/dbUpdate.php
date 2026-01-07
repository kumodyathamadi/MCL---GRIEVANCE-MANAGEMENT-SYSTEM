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

    function connect2() {
        require_once("ConnectionManager.php");
        $newDb = new ConManagerMain();
        $newDb->mytb = 'gate_pass';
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
        $_SESSION['Location']=$factory;
        return 1;
    }
    
    function save_buddhija($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
       //$dfid=NULL;
        extract($data);
            if(strlen($user_number)>5){
        $sqlmaster = "INSERT INTO `home`.`temporty_ed` (
 style,
 dfid,
 add_date,
 `user`,
 type,
 empid)
         VALUES
                ('" . $style . "',
                 '" . $dfid . "',   
                NOW(),
                '" . $user_number . "',
                '" . $type . "',
                '" . $emp . "')";
        
            }
// $sp = shell_exec("php send_crm_mail.php");
        $resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    }
    
    
    function save_aql_dam($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        
        $sqlmaster = "INSERT INTO `home`.`aql_screen` (
 style,
 dfid,
 add_date,
 `user`,
 type,
 empid,
 line,
 factory,
 bulk_quantity,
 dt,
 flag)
         VALUES
                ('" . $style . "',
                 '" . $dfid . "',   
                NOW(),
                '" . $user_number . "',
                '" . $type . "',
                '" . $emp . "',
                '".$line."',
                '".$factory."',
                '".$quan."',  
                '".$dt."',    
                1)";
// $sp = shell_exec("php send_crm_mail.php");
        
        $resultmaster = $db->query($sqlmaster);
         
        
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    }
    
    
    
    function save_aql($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        
        $sqlmaster = "INSERT INTO `home`.`aql_screen` (
 style,
 dfid,
 add_date,
 `user`,
 type,
 empid,
 line,
 factory,
 bulk_quantity,
 dt,
 flag)
         VALUES
                ('" . $style . "',
                 '" . $dfid . "',   
                NOW(),
                '" . $user_number . "',
                '" . $type . "',
                '" . $emp . "',
                '".$line."',
                '".$factory."',
                '".$quan."',  
                '".$dt."',    
                1)";
// $sp = shell_exec("php send_crm_mail.php");
        $i=1;
         while ($i<=$cnt)
         {
        $resultmaster = $db->query($sqlmaster);
        
        $sqlmaster = "INSERT INTO `home`.`aql_screen` (
 style,
 dfid,
 add_date,
 `user`,
 type,
 empid,
 line,
 factory,
 bulk_quantity,
 dt,
 flag)
         VALUES
                ('" . $style . "',
                 '" . $dfid . "',   
                NOW(),
                '" . $user_number . "',
                '" . $type . "',
                '" . $emp . "',
                '".$line."',
                '".$factory."',
                0,  
                '".$dt."',    
                1)";

        
        $i=$i+1;
         }
         
        
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    }
    
    
    
    function get_flag($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
(
        CASE
        WHEN (
            COUNT(aql_screen.id)>0
        ) THEN
            '1'
        ELSE
            0
        END
    ) AS id
FROM
aql_screen
WHERE
aql_screen.flag = 1 AND
aql_screen.bulk_quantity IS NOT NULL AND
aql_screen.style = '".$style."' AND
aql_screen.factory = ".$factory." AND
aql_screen.line = '".$line."'";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}
    
 
function done_empd($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
       
        //$dfid=NULL;
        extract($data);
        
        $sqltest = "SELECT
(MAX(IFNULL(t2.day_insp,0)))+1 as insp
FROM
temporty_ed_in t2
where t2.empid='".$emp."'
and date(t2.add_date)=date(now())";
        
        $result_test = $db->query($sqltest);
        $rowtest = $bodb->fall($result_test);
        $insp=$rowtest[0]['insp'];
        $sqlmaster = "update temporty_ed_in SET
           temporty_ed_in.day_insp='".$insp."' where temporty_ed_in.empid='".$emp."'
           and date(temporty_ed_in.add_date)=date(now())";
        $resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    }
   
 function get_line_aql($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = " SELECT
ef.works_station_master.line,
TTC.cnt 
FROM
ef.works_station_master
LEFT OUTER JOIN mis.pl_products ON mis.pl_products.PRODUCT_NAME=ef.works_station_master.style_code
INNER JOIN (
SELECT
'1' as lol,
COUNT(ef.works_station_master.line) as cnt
FROM
ef.works_station_master
LEFT OUTER JOIN mis.pl_products ON mis.pl_products.PRODUCT_NAME=ef.works_station_master.style_code
where mis.pl_products.PRODUCT_ID='".$style."'
AND ef.works_station_master.factory_id='".$factory."'
)TTC ON TTC.lol = 1
where mis.pl_products.PRODUCT_ID='".$style."'
AND ef.works_station_master.factory_id='".$factory."'
GROUP BY
ef.works_station_master.line";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}




    
    
    function save_buddhija_inline($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        $sqlmaster = "INSERT INTO `home`.`temporty_ed_in` (
 style,
 dfid,
 add_date,
 `user`,
 type,
 empid)
         VALUES
                ('" . $style . "',
                 '" . $dfid . "',   
                NOW(),
                '" . $user_number . "',
                '" . $type . "',
                '" . $emp . "')";
// $sp = shell_exec("php send_crm_mail.php");
        $resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    }
    
    
    //buddhija - start
    function update_hour($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        $sqlmaster = "UPDATE home.hourly_target_master
SET hour='".$hr."'
WHERE hour IS NULL
AND serial = '".$style."'
";
// $sp = shell_exec("php send_crm_mail.php");
        $resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    }
    //buddhija - end
    
    
    
    function update_aql_quan($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        $sqlmaster = "UPDATE home.aql_screen
SET flag='0', aql_status = '".$ts."', recheck = '".$recheck."'
WHERE flag = '1'
AND style='".$style."'
AND line='".$line."'
AND factory = '".$factory."'
AND aql_status IS NULL
";
// $sp = shell_exec("php send_crm_mail.php");
        $resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    }
    
    
    
        function delete_aql_quan($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        $sqlmaster = "DELETE from home.aql_screen
WHERE flag = '1'
AND style='".$style."'
AND line='".$line."'
AND factory = '".$factory."'
AND aql_status IS NULL";
// $sp = shell_exec("php send_crm_mail.php");
        $resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    }
    
    

    function get_test($data) {
        $db = self::connect();
        extract($data);

        if ($label == "Styles") {


            //select serial numbers 
            // select from  
            $sQuery = "SELECT
            
            tbl_obsmv_details.machine AS machine,
            tbl_obsmv_details.partname AS partname,
            tbl_obsmv_details.operations AS operations,
            tbl_obsmv_details.position AS position,
            tbl_obsmv_details.smv AS smv,
            tbl_obsmv_details.target AS target,
            tbl_obsmv_details.remarks AS remarks
            FROM
            tbl_obsmv_details
            INNER JOIN tbl_operationbreakdown ON tbl_operationbreakdown.serial = tbl_obsmv_details.serial
            where
            tbl_operationbreakdown.style_code ='" . $template . "'
            GROUP BY tbl_operationbreakdown.style_code";
        } elseif ($label == "Templates") {


            // select from template
            $sQuery = "SELECT
               tbl_smv_template.machine,
               tbl_smv_template.partname,
               tbl_smv_template.operations,
               tbl_smv_template.position,
               tbl_smv_template.smv,
               tbl_smv_template.target,
               tbl_smv_template.remarks
               FROM
               tbl_smv_template
               where tbl_smv_template.template_name = '" . $template . "'";
        } else {
            // select from excel

            $sQuery = "SELECT
                    tbl_smvdetails.machine,
                    tbl_smvdetails.partname,
                    tbl_smvdetails.operations,
                    tbl_smvdetails.smv,
                    tbl_smvdetails.target,
                    tbl_smvdetails.remarks
                    FROM
                    tbl_smvdetails
                    WHERE
                    tbl_smvdetails.Buyer = '" . $buyer . "' AND
                    tbl_smvdetails.dept = '" . $department . "'  AND
                    tbl_smvdetails.jersey_woven = '" . $garment_category . "'  AND
                    tbl_smvdetails.type='" . $product_type . "' 
                    ";
        }

        $result = $db->query($sQuery);


        $i = 0;
        $smvdata['serial'] = $serial;

        while ($row = $result->fetch_assoc()) {
            if ($row['position']) {
                $smvdata['position'] = $row['position'];
            } else {
                $smvdata['position'] = $i;

                $i++;
            }

            $smvdata['machine'] = $row['machine'];
            $smvdata['partname'] = $row['partname'];
            $smvdata['operations'] = $row['operations'];
            $smvdata['smv'] = $row['smv'];
            $smvdata['target'] = $row['target'];
            $smvdata['remarks'] = $row['remarks'];



            $resultsmv = $this->insert_smv_temepory($smvdata);
            return $resultsmv;

//   }
        }
    }

    function insert_smv_temepory($data) {
        $db = self::connect();
        $bodb = self::bo();
        $userID = $_SESSION['userid'];
        $date = $this->getDate();
        extract($data);

        $sqlmaster = "INSERT INTO tbl_obsmv_details(
                serial,
                position,
                machine,
                partname,
                operations,
                smv,
                target,    
                remarks,
                create_date,
                userid,
                flag)
                
                VALUES
                ('" . $serial . "',
                '" . $position . "',
                '" . $machine . "',    
                '" . $partname . "',
                '" . $operations . "',    
                '" . $smv . "',
                '" . $target . "',    
                '" . $remarks . "',
                '" . $date . "',
                '" . $userID . "',    
                '1')";

        $resultmaster = $db->query($sqlmaster);

        return $resultmaster;
    }

    function insert_operation_breakdown($id) {
        $db = self::connect();
        $bodb = self::bo();
        $userID = $_SESSION['userid'];
        $date = $this->getDate();
        $serial = uniqid("OB-");
        $serial_number = strtoupper($serial);

        $sql_styledtls = "SELECT `production_plan`.`style_code` AS `style_code`,
	`production_plan`.`merch` AS `merch`,
	`production_plan`.`dept` AS `dept`,
	`production_plan`.`jersey_woven` AS `jersey_woven`,
	`production_plan`.`buyer` AS `buyer`,
	`production_plan`.`type` AS `type`
FROM `production_plan` where id='" . $id . "'";

        $result_styledtls = $db->query($sql_styledtls);


        $rowcol = $bodb->fall($result_styledtls);

        $sqltest = "SELECT
operation_breakdown_master.style_code,
operation_breakdown_master.serial
FROM
operation_breakdown_master where style_code='" . $rowcol[0]['style_code'] . "'";
        $result_test = $db->query($sqltest);
        $rowtest = $bodb->fall($result_test);
        if ($rowtest[0]['style_code'] == $rowcol[0]['style_code']) {
            $serial_number = $rowtest[0]['serial'];
        } else {

            $sqlmaster = "INSERT INTO operation_breakdown_master
    (
serial,
style_code,
buyer,
dept,
jersey_woven,
type,
create_date,
create_by,
flag)

VALUES
('" . $serial_number . "',
 '" . $rowcol[0]['style_code'] . "',
 '" . $rowcol[0]['buyer'] . "',    
 '" . $rowcol[0]['dept'] . "',
 '" . $rowcol[0]['jersey_woven'] . "',    
 '" . $rowcol[0]['type'] . "',
 '" . $date . "',
 '" . $userID . "',    
 '0')";


            $resultmaster = $db->query($sqlmaster);
        }
        return $serial_number;
    }
    
    
    function get_good_count_aql($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
COUNT(aql_screen.id) as cnt
FROM
aql_screen
where aql_screen.style='".$style."' AND aql_screen.type='good' AND line='".$line."'
AND aql_screen.flag = 1    
AND date(aql_screen.add_date) =date(NOW())";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}


function get_inline($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
ef.works_station_master.style_code,
ef.works_station_master.line,
home.temporty_ed_in.add_date,
home.temporty_ed_in.`user`,
home.temporty_ed_in.type,
home.temporty_ed_in.empid,
ef.emplyee_details.`Known Name` as known_name,
cms.deffect_master_inline_endline.DeffectName,
cms.deffect_master_inline_endline.DeffectType,
cms.deffect_master_inline_endline.DeffectCode
FROM
home.temporty_ed_in
INNER JOIN cms.deffect_master_inline_endline ON home.temporty_ed_in.dfid = cms.deffect_master_inline_endline.DeffectId
INNER JOIN ef.emplyee_details ON home.temporty_ed_in.`user` = ef.emplyee_details.Number
INNER JOIN ef.works_station_master ON home.temporty_ed_in.style = ef.works_station_master.works_station_serial
where ef.works_station_master.works_station_serial='".$style."' and date(home.temporty_ed_in.add_date)='".$date."'";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}


function get_totcount($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
COUNT(aql_screen.id) as cnt
FROM
aql_screen
where aql_screen.style='".$style."' 
AND line = '".$line."'
AND flag = 1    
AND date(aql_screen.add_date) =date(NOW())";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}    

    
    function get_good_count($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            $factory = $_SESSION['Location'];
            extract($data);
           
$sqlmaster = "SELECT
ef.works_station_master.works_station_serial,
COUNT(DISTINCT ef.works_station_machine_allocation.employee_no) AS emps,
TD.dif,
ROUND((((COUNT(DISTINCT ef.works_station_machine_allocation.employee_no)*TD.dif)/60)),0) as wh,
ROUND((((COUNT(DISTINCT ef.works_station_machine_allocation.employee_no)*TD.dif)/ef.sp_get_total_smv.smv)),0) as target,
ITMS.itms as cnt,
ROUND(((ITMS.itms * ef.sp_get_total_smv.smv)/60),2) as sah,
ROUND(((((ITMS.itms * ef.sp_get_total_smv.smv)/60)/((COUNT(DISTINCT ef.works_station_machine_allocation.employee_no)*TD.dif)/60))*100),2) as eff
FROM
ef.works_station_master
INNER JOIN ef.works_station_machine_allocation ON ef.works_station_master.works_station_serial = ef.works_station_machine_allocation.works_station_serial
INNER JOIN (SELECT
CASE 
WHEN  TD.tdiff < 15  
THEN
0
WHEN  TD.tdiff > 15 AND TD.tdiff < 240  
THEN
 TD.tdiff-15
WHEN  TD.tdiff > 240 AND TD.tdiff < 420
THEN
TD.tdiff-45
WHEN  TD.tdiff > 420
THEN
TD.tdiff-60
END
as dif
FROM
(
SELECT
TIMESTAMPDIFF(MINUTE,(concat(date(NOW()),' ',ef.time_table.start_time)),NOW()) as tdiff
FROM
ef.time_table
where 
ef.time_table.factory='$factory') TD) TD ON TD.dif >-1

INNER JOIN ef.sp_get_total_smv ON ef.sp_get_total_smv.serial=ef.works_station_master.operation_breakdown_serial
LEFT OUTER JOIN (SELECT
COUNT(temporty_ed.id) as itms
FROM
temporty_ed
where temporty_ed.style='".$style."'
AND temporty_ed.type='good'
AND date(temporty_ed.add_date) =date(NOW())) ITMS ON ITMS.itms >0
WHERE ef.works_station_master.works_station_serial='".$style."'";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}


function get_order_facts($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            $factory = $_SESSION['Location'];
            extract($data);
           
$sqlmaster = "SELECT 
pl_orders.ORDER_ID,
pl_orders.ORDER_NAME,
IFNULL(AQL.qty,0) as aql_qty,
AQL.line,
IFNULL(plan_data.plan_quantity,0) as order_wise_qty,
IFNULL(style_data.plan_quantity,0) as style_wise_qty,
pl_order_user_defined_values.order_qty
 FROM 
mis.pl_orders
LEFT OUTER JOIN mis.pl_order_user_defined_values ON pl_orders.ORDER_ID=pl_order_user_defined_values.ORDER_ID
LEFT OUTER JOIN mis.pl_products ON pl_orders.PRODUCT_ID = pl_products.PRODUCT_ID
LEFT OUTER JOIN
(SELECT
ef.factory_master.factory_name,
SUM(aql_screen.bulk_quantity) as qty,
aql_screen.line,
mis.pl_products.PRODUCT_NAME
FROM
home.aql_screen
INNER JOIN ef.factory_master ON ef.factory_master.id=aql_screen.factory
INNER JOIN mis.pl_products ON mis.pl_products.PRODUCT_ID=aql_screen.style
where aql_screen.recheck=0 
and aql_screen.aql_status='pass'
AND aql_screen.flag=0
AND aql_screen.bulk_quantity>0
GROUP BY 
aql_screen.style,
aql_screen.line,
aql_screen.factory) AQL ON AQL.PRODUCT_NAME=pl_products.PRODUCT_NAME
LEFT OUTER JOIN(
SELECT
home.order_wise.order_id,
home.order_wise.line_no,
home.order_wise.`event`,
sum(home.order_wise.plan_quantity) as plan_quantity
FROM
home.order_wise
WHERE
home.order_wise.`event`='0'
GROUP BY
home.order_wise.order_id,
home.order_wise.line_no) plan_data ON plan_data.line_no=AQL.line AND plan_data.order_id=pl_orders.ORDER_ID
LEFT OUTER JOIN(
SELECT
pl_products.PRODUCT_NAME,
home.order_wise.line_no,
home.order_wise.`event`,
sum(home.order_wise.plan_quantity) as plan_quantity
FROM
home.order_wise
LEFT OUTER JOIN mis.pl_orders ON pl_orders.ORDER_ID=home.order_wise.order_id
LEFT OUTER JOIN mis.pl_products ON pl_orders.PRODUCT_ID=pl_products.PRODUCT_ID
WHERE
home.order_wise.`event`='0'
GROUP BY
home.order_wise.line_no,
pl_products.PRODUCT_NAME) style_data ON style_data.line_no=AQL.line AND style_data.PRODUCT_NAME=AQL.PRODUCT_NAME
WHERE pl_orders.ORDER_ID='".$order."'
AND AQL.line='".$line."'";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}



function get_bulk($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
bulk_quantity as bq
FROM
aql_screen
where aql_screen.style='".$style."'
AND line = '".$line."'
AND factory = '".$factory."'
AND bulk_quantity > 0
AND flag = 1";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}


function get_bad_count($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
count(temporty_ed.id) as cnt
FROM 
temporty_ed
WHERE
temporty_ed.style ='".$style."' 
AND
temporty_ed.type ='bad'
AND
date(temporty_ed.add_date) >= date(now())";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}


function get_wip($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $factory = $_SESSION['Location'];
           
$sqlmaster = "SELECT
LINESS.Line,
PRODUCTION.style_code,
IFNULL(PRODUCTION.sew,0) as sew,
IFNULL(WP.sew,0) as sew_td,
IFNULL(LINE_IN.line_in,0)-IFNULL(WP.sew,0) as wip,
IFNULL(CUT.cut,0)- IFNULL(LINE_IN.line_in,0) as redy_to_in,
IFNULL(CUT.cut,0) as cut,
IFNULL(LINE_IN.line_in,0) as line_in
FROM
(SELECT
emplyee_details.Line
FROM
ef.emplyee_details
WHERE
emplyee_details.flag = 1 AND
emplyee_details.Location = '$factory' AND
emplyee_details.d_i = 'Direct'
AND emplyee_details.Department='Production'
GROUP BY Line
) LINESS
LEFT OUTER JOIN (SELECT
COUNT(temporty_ed.id) as sew,
works_station_master.works_station_serial,
MAX(temporty_ed.add_date) as last_update,
ef.works_station_master.style_code,
ef.works_station_master.line
FROM
home.temporty_ed
inner JOIN ef.works_station_master ON ef.works_station_master.works_station_serial=temporty_ed.style
INNER JOIN ef.factory_master ON ef.factory_master.id=ef.works_station_master.factory_id
where temporty_ed.type='good'
AND date(temporty_ed.add_date) = date(now())
AND ef.factory_master.factory_name='$factory'
GROUP BY  ef.works_station_master.style_code,
ef.works_station_master.line) PRODUCTION ON PRODUCTION.line=LINESS.Line



LEFT OUTER JOIN (SELECT
SUM(cut_quantity.plan_quantity) as cut,
mis.pl_products.PRODUCT_NAME as style_code,
home.cut_quantity.line_no as line
FROM
home.cut_quantity
inner JOIN mis.pl_products ON mis.pl_products.Product_id=home.cut_quantity.style
INNER JOIN ef.factory_master ON ef.factory_master.id=home.cut_quantity.factory
where ef.factory_master.factory_name='$factory'
GROUP BY  mis.pl_products.PRODUCT_NAME,
home.cut_quantity.line_no) CUT ON CUT.line=LINESS.Line AND CUT.style_code=PRODUCTION.style_code

  

LEFT OUTER JOIN (SELECT
SUM(line_in_quantity.plan_quantity) as line_in,
works_station_master.works_station_serial,
ef.works_station_master.style_code,
ef.works_station_master.line
FROM
home.line_in_quantity
inner JOIN ef.works_station_master ON ef.works_station_master.works_station_serial=home.line_in_quantity.style
INNER JOIN ef.factory_master ON ef.factory_master.id=ef.works_station_master.factory_id
where ef.factory_master.factory_name='$factory'
GROUP BY  ef.works_station_master.style_code,
ef.works_station_master.line) LINE_IN ON LINE_IN.line=LINESS.Line AND LINE_IN.works_station_serial=PRODUCTION.works_station_serial
LEFT OUTER JOIN (SELECT
COUNT(temporty_ed.id) as sew,
works_station_master.works_station_serial,
MAX(temporty_ed.add_date) as last_update,
ef.works_station_master.style_code,
ef.works_station_master.line
FROM
home.temporty_ed
inner JOIN ef.works_station_master ON ef.works_station_master.works_station_serial=temporty_ed.style
INNER JOIN ef.factory_master ON ef.factory_master.id=ef.works_station_master.factory_id
where temporty_ed.type='good'
AND ef.factory_master.factory_name='$factory'
GROUP BY  ef.works_station_master.style_code,
ef.works_station_master.line) WP ON WP.line=LINESS.Line AND WP.works_station_serial=PRODUCTION.works_station_serial
LEFT OUTER JOIN (SELECT
CASE 
WHEN  TD.tdiff < 15  
THEN
0
WHEN  TD.tdiff > 15 AND TD.tdiff < 240  
THEN
 TD.tdiff-15
WHEN  TD.tdiff > 240 AND TD.tdiff < 420
THEN
TD.tdiff-45
WHEN  TD.tdiff > 420     
THEN
TD.tdiff-60
END
as dif
FROM
(
SELECT
TIMESTAMPDIFF(MINUTE,(concat(date(now()),' ',ef.time_table.start_time)),now()) as tdiff
FROM
ef.time_table
where 
ef.time_table.factory='$factory') TD   ) TIMENOW ON TIMENOW.dif >0";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}   
 
function get_bad_count_aql($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
count(aql_screen.id) as cnt
FROM 
aql_screen
WHERE
aql_screen.style ='".$style."' 
AND
aql_screen.type ='bad'
AND
aql_screen.flag = 1
AND
line='".$line."'
AND
date(aql_screen.add_date) >= date(now())";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}


    
//buddhija - start
function hourly_target_master($data) {
        $db = self::connect();
        $bodb = self::bo();
        $userID = $_SESSION['userid'];
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        $sqlmaster = "INSERT INTO `home`.`hourly_target_master` (
 employee_no,
 serial,
 datetime,
 operation_id,
 pieces,
 smv,
 flag,
 inserted_by)
         VALUES
                ('" . $empid . "',
                 '" . $styleid . "',   
                NOW(),
                '" . $operation_id . "',
                '" . $pieces . "',
                '" . $smv . "',    
                1,
                '" . $user_number . "')";
// $sp = shell_exec("php send_crm_mail.php");
        $resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    }
//buddhija- end

    
    
   function plan_quantity_save($data) {
        $db = self::connect();
        $bodb = self::bo();
        $userID = $_SESSION['userid'];
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        $sqlmaster = "INSERT INTO `home`.`plan_quantity` (
 factory,
 line_no,
 style,
 plan_quantity,
 capacity,
 datetime,
 inserted_user,inserted_date)
         VALUES
                ('" . $factory . "',
                 '".$line."',
                '" . $style . "',
                '" . $plan_quan . "',
                '" . $capacity . "',    
                '" . $dt . "',
                '" . $user_number . "',NOW())";

        $updatedw="INSERT INTO `home`.`product_wise` (`PRODUCT_NAME`, `ROW_NAME`, `UPDATE_DATE`, `GROUP_NAME`, `Pro_day`, `qty`) 
        VALUES ('".$product."','".$line."','".$dt."','".$factory_name."','".$day."',0)";
        
        $resultmaster = $db->query($updatedw);
        
        $resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $sqlmaster;
    } 
    
    
    
function save_marker_pm($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlmaster = "UPDATE fab_cut_master SET fab_cut_master.pm = '".$value."' WHERE fab_cut_master.cut_id = '".$cut_id."' ";
            $resultmaster = $db->query($sqlmaster);
            return $resultmaster;
}





function save_marker_layers($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();

            extract($data);
             
              
              $sqlmaster = "UPDATE fab_cut_master SET fab_cut_master.fly_no = '".$value."' WHERE fab_cut_master.cut_id = '".$cut_id."' ";
            
            
            
            
           $resultmaster = $db->query($sqlmaster);
            return $resultmaster;
}
   
    
    function order_wise_quantity_save($data) {
        $db = self::connect();
        $bodb = self::bo();
        $userID = $_SESSION['userid'];
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        $sqlmaster = "INSERT INTO `home`.`order_wise` (
 factory,
 line_no,
 order_id,
 event,
 plan_quantity,
 datetime,
 datetx,
 inserted_user)
         VALUES
                ('" . $factory . "',
                 '" . $line . "',
                '" . $order . "',
                '" . $event . "',
                '" . $plan_quan . "',
                NOW(),
                '".$date."',
                '" . $user_number . "')";
        $resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    } 
   
    
    
    
   function cut_quantity_save($data) {
        $db = self::connect();
        $bodb = self::bo();
        $userID = $_SESSION['userid'];
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        $sqlmaster = "INSERT INTO `home`.`cut_quantity` (
 factory,
 line_no,
 style,
 plan_quantity,
 datetime,
 inserted_user)
         VALUES
                ('" . $factory . "',
                 '" . $line . "',
                '" . $style . "',
                '" . $plan_quan . "',
                NOW(),
                '" . $user_number . "')";
        $resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster;
    } 
    

    
   function line_in_quantity_save($data) {
        $db = self::connect();
        $bodb = self::bo();
        $userID = $_SESSION['userid'];
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        $sqlmaster = "INSERT INTO `home`.`line_in_quantity` (
 factory,
 line_no,
 style,
 plan_quantity,
 datetime,
 inserted_user)
         VALUES
                ('" . $factory . "',
                 '" . $line . "',
                '" . $style . "',
                '" . $plan_quan . "',
                NOW(),
                '" . $user_number . "')";
// $sp = shell_exec("php send_crm_mail.php");
        $resultmaster = $db->query($sqlmaster);
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    } 
    



//buddhija - start
function get_machine_operators($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
'No Name' as val,
'No Number' as id
UNION ALL
SELECT
CONCAT(ef.efficiency_daily_master.number,'-',ef.efficiency_daily_master.known_name) as val,
efficiency_daily_master.number as id
FROM
ef.efficiency_daily_master
where
efficiency_daily_master.works_station_serial='".$style."'
AND efficiency_daily_master.sew_date=date(NOW())
AND efficiency_daily_master.number !='HIDE'
AND efficiency_daily_master.number != ''";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}
//buddhija - end


//buddhija - start
function get_operator_list($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
efficiency_daily_master.number as id,
efficiency_daily_master.known_name as val,
efficiency_daily_master.operation_name,
efficiency_daily_master.operations_id as operation_id,
efficiency_daily_master.smv,
TGT.pieces,
IFNULL(EFF.ef,0) as ef,
IFNULL(TDEF.eff,0) as eff,
EFF.wh,
HR.hr
FROM
ef.efficiency_daily_master
LEFT OUTER JOIN (SELECT
hourly_target_master.employee_no,
hourly_target_master.serial,
date(hourly_target_master.datetime) as sew_date,
hourly_target_master.operation_id,
(COUNT(DISTINCT hourly_target_master.`hour`))*60 as mint,
SUM(hourly_target_master.pieces) as pieces
FROM
hourly_target_master
where date(hourly_target_master.datetime) =date(NOW())
GROUP BY hourly_target_master.employee_no,
hourly_target_master.serial,
hourly_target_master.operation_id
) TGT ON TGT.employee_no=efficiency_daily_master.number
AND TGT.serial=efficiency_daily_master.works_station_serial
AND TGT.operation_id=efficiency_daily_master.operations_id

LEFT OUTER JOIN (SELECT
hourly_target_master.employee_no,
hourly_target_master.serial,
date(hourly_target_master.datetime) as sew_date,
(COUNT(DISTINCT hourly_target_master.`hour`)) as wh,
ROUND(SUM(hourly_target_master.pieces*hourly_target_master.smv)/60) as sah,
ROUND((SUM(hourly_target_master.pieces*hourly_target_master.smv)/60)/(COUNT(DISTINCT hourly_target_master.`hour`))*100) as ef
FROM
hourly_target_master
where date(hourly_target_master.datetime) =date(NOW())
GROUP BY hourly_target_master.employee_no,
hourly_target_master.serial) EFF ON 
EFF.employee_no=efficiency_daily_master.number
AND EFF.serial=efficiency_daily_master.works_station_serial


LEFT OUTER JOIN (SELECT
ef.emp_eff_daily.emp_number,
ef.emp_eff_daily.Location,
ROUND((IFNULL(SUM(ef.emp_eff_daily.sah)/SUM(ef.emp_eff_daily.wh),0))*100,2) as eff
FROM
ef.emp_eff_daily
WHERE date(ef.emp_eff_daily.date) >=CAST(DATE_FORMAT(NOW() ,'%Y-%m-01') as DATE)
AND date(ef.emp_eff_daily.date) <= date(NOW())
GROUP BY 
ef.emp_eff_daily.emp_number,
ef.emp_eff_daily.Location
) TDEF ON TDEF.emp_number=efficiency_daily_master.number

LEFT OUTER JOIN (SELECT
(MAX(IFNULL(hourly_target_master.`hour`,0))+1) as hr
FROM
hourly_target_master
where date(hourly_target_master.datetime) =date(NOW())
AND hourly_target_master.serial='".$style."') HR ON HR.hr>0
where
efficiency_daily_master.works_station_serial='".$style."'
AND efficiency_daily_master.sew_date=date(NOW())
AND efficiency_daily_master.number !='HIDE'";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}  
//buddhija - end


//buddhija - start
function get_line_report_details($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT TD.factory_name,
TD.line,
ROUND((IFNULL(TD.SAH,0)),0) as TD_SAH,
ROUND((IFNULL(TD.WH,0)),0) as TD_WH,
ROUND((IFNULL(TD.Efficiency,0)*100),2) as TD_Efficiency,
ROUND((IFNULL(D.SAH,0)),0) as SAH,
ROUND((IFNULL(D.WH,0)),0) as WH,
ROUND((IFNULL(D.Efficiency,0)*100),2) as Efficiency

FROM
(
SELECT
ef.factory_master.factory_name,
date(ef.ws_wise_daily_efficiency.sew_date) as sew_date,
ef.ws_wise_daily_efficiency.line,
SUM(ef.ws_wise_daily_efficiency.sah) as SAH,
SUM(ef.ws_wise_daily_efficiency.wh) as WH,
SUM(ef.ws_wise_daily_efficiency.sah)/SUM(ef.ws_wise_daily_efficiency.wh) as Efficiency
FROM
ef.ws_wise_daily_efficiency
LEFT OUTER JOIN ef.factory_master ON ef.factory_master.id=ef.ws_wise_daily_efficiency.factory_id
LEFT OUTER JOIN ef.works_station_master ON ef.works_station_master.works_station_serial=ef.ws_wise_daily_efficiency.works_station_serial
WHERE date(ef.ws_wise_daily_efficiency.sew_date)>=date('".$from_date."')
AND  date(ef.ws_wise_daily_efficiency.sew_date)<=date('".$to_date."')
AND ef.factory_master.id='".$factory."'
GROUP BY
ef.factory_master.factory_name,
ef.ws_wise_daily_efficiency.line
) TD 
LEFT OUTER JOIN 
(SELECT
ef.factory_master.factory_name,
date(ef.ws_wise_daily_efficiency.sew_date) as sew_date,
ef.ws_wise_daily_efficiency.line,
SUM(ef.ws_wise_daily_efficiency.sah) as SAH,
SUM(ef.ws_wise_daily_efficiency.wh) as WH,
SUM(ef.ws_wise_daily_efficiency.sah)/SUM(ef.ws_wise_daily_efficiency.wh) as Efficiency
FROM
ef.ws_wise_daily_efficiency
LEFT OUTER JOIN ef.factory_master ON ef.factory_master.id=ef.ws_wise_daily_efficiency.factory_id
LEFT OUTER JOIN ef.works_station_master ON ef.works_station_master.works_station_serial=ef.ws_wise_daily_efficiency.works_station_serial
WHERE date(ef.ws_wise_daily_efficiency.sew_date)=date('".$to_date."')
AND ef.factory_master.id='".$factory."'
GROUP BY
ef.factory_master.factory_name,
ef.ws_wise_daily_efficiency.line) D ON D.factory_name=TD.factory_name
AND D.line=TD.line
";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}  
//buddhija - end


//buddhija - start
function emp_wise_hourly_rpt($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
hourly_target_master.employee_no as emp,
ef.emplyee_details.`Known Name` as kname,

SUM(CASE WHEN hourly_target_master.`hour`='0'
THEN 
hourly_target_master.pieces
ELSE
'0'
END )
AS hour_1,

SUM(CASE WHEN hourly_target_master.`hour`='1'
THEN 
hourly_target_master.pieces
ELSE
'0'
END )
AS hour_2,


SUM(CASE WHEN hourly_target_master.`hour`='2'
THEN 
hourly_target_master.pieces
ELSE
'0'
END )
AS hour_3,


SUM(CASE WHEN hourly_target_master.`hour`='3'
THEN 
hourly_target_master.pieces
ELSE
'0'
END )
AS hour_4,

SUM(CASE WHEN hourly_target_master.`hour`='4'
THEN 
hourly_target_master.pieces
ELSE
'0'
END )
AS hour_5,

SUM(CASE WHEN hourly_target_master.`hour`='5'
THEN 
hourly_target_master.pieces
ELSE
'0'
END )
AS hour_6,

SUM(CASE WHEN hourly_target_master.`hour`='6'
THEN 
hourly_target_master.pieces
ELSE
'0'
END )
AS hour_7,

SUM(CASE WHEN hourly_target_master.`hour`='7'
THEN 
hourly_target_master.pieces
ELSE
'0'
END )
AS hour_8,

SUM(CASE WHEN hourly_target_master.`hour`='8'
THEN 
hourly_target_master.pieces
ELSE
'0'
END )
AS hour_9,

SUM(CASE WHEN hourly_target_master.`hour`='9'
THEN 
hourly_target_master.pieces
ELSE
'0'
END )
AS hour_10
FROM
hourly_target_master

INNER JOIN ef.emplyee_details ON ef.emplyee_details.Number = hourly_target_master.employee_no

WHERE	
hourly_target_master.serial = '".$style."'
AND DATE(hourly_target_master.datetime) = date('".$date."')
AND hourly_target_master.employee_no !=' '

GROUP BY hourly_target_master.operation_id,
hourly_target_master.employee_no
";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}  
//buddhija - end
 



function get_line_ind_ef($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
ef.works_station_master.style_code,
ef.works_station_master.line,
hourly_target_master.datetime,
SUM(hourly_target_master.smv * hourly_target_master.pieces) as sam,
COUNT(DISTINCT hourly_target_master.`hour`) as hours,
ROUND((COUNT(DISTINCT hourly_target_master.`hour`)*55*emps.emps),2) as wm,
(ROUND(IFNULL((SUM(hourly_target_master.smv * hourly_target_master.pieces)/(COUNT(DISTINCT hourly_target_master.`hour`)*55*emps.emps)),0),2))*100 as eff

FROM
hourly_target_master
INNER JOIN ef.works_station_master ON ef.works_station_master.works_station_serial=hourly_target_master.serial
INNER JOIN ef.emplyee_details ON ef.emplyee_details.Number=hourly_target_master.employee_no
INNER JOIN (SELECT
hourly_target_master.serial,
COUNT(DISTINCT hourly_target_master.employee_no)  emps
FROM
hourly_target_master
where date(hourly_target_master.datetime) = date('".$date."')
GROUP BY hourly_target_master.serial) as emps ON emps.serial=hourly_target_master.serial
where date(hourly_target_master.datetime) = date('".$date."')
AND ef.works_station_master.factory_id='".$factory."'
GROUP BY ef.works_station_master.style_code,
ef.works_station_master.line
";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}


function cutting_in_rpt($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
cut_quantity.line_no,
ef.works_station_master.style_code AS style,
SUM(cut_quantity.plan_quantity) AS plan_quan,
cut_quantity.inserted_user,
ef.emplyee_details.`Known Name` AS kname
FROM
cut_quantity

INNER JOIN ef.emplyee_details ON ef.emplyee_details.Number = cut_quantity.inserted_user
INNER JOIN ef.works_station_master ON ef.works_station_master.works_station_serial = cut_quantity.style

WHERE
DATE(cut_quantity.datetime) = DATE('".$date."')
AND factory = '".$factory."'
GROUP BY
cut_quantity.line_no
";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}



function get_hourly_eff($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
DISTINCT hourly_target_master.`hour`,
ef.works_station_master.style_code,
ef.works_station_master.line,
hourly_target_master.datetime,
SUM(hourly_target_master.smv * hourly_target_master.pieces) as sam,
ROUND((COUNT(DISTINCT hourly_target_master.`hour`)*55*emps.emps),2) as wm,
(ROUND(IFNULL((SUM(hourly_target_master.smv * hourly_target_master.pieces)/(COUNT(DISTINCT hourly_target_master.`hour`)*55*emps.emps)),0),2))*100 as eff

FROM
hourly_target_master
INNER JOIN ef.works_station_master ON ef.works_station_master.works_station_serial=hourly_target_master.serial
INNER JOIN ef.emplyee_details ON ef.emplyee_details.Number=hourly_target_master.employee_no
INNER JOIN (SELECT
hourly_target_master.serial,
COUNT(DISTINCT hourly_target_master.employee_no)  emps
FROM
hourly_target_master
where date(hourly_target_master.datetime) = date('".$date."')
GROUP BY hourly_target_master.serial) as emps ON emps.serial=hourly_target_master.serial
where date(hourly_target_master.datetime) = date('".$date."')
AND ef.works_station_master.factory_id='".$factory."'
AND ef.works_station_master.line = '".$line."'
GROUP BY hourly_target_master.`hour`";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}

function save_p_w_list($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlselect="SELECT
packing_weight_list_master.id
FROM `packing_weight_list_master`
WHERE
(packing_weight_list_master.id='".$id."')";

            
$resultselect = $db->query($sqlselect);
$dtselect=$bodb->fall($resultselect);
     if(sizeof($dtselect)==0)
{
//            if($roll_no!='-1')
                            if($style!='-1' && $supplier!=' ' && $supplier!='-1' && $fabric_type!='-1' && $roll_no!='-1')
            {
             $sqlmaster = "INSERT INTO home.packing_weight_list_master (
	`supplier`,
	`fabric_type`,
        `roll_no`,
        `tag_width`,
        `tag_length`,
        `tag_weight`,
        `act_weight`,
        `tag_gsm`,
        `grn_date`,
        `comments`,
        `lot_no`,
        `style`,

        
	`flag`,
	`created_by`,
        `created_date`
        
        )
                VALUES
        ('".$supplier."',
        '".$fabric_type."',
        '".$roll_no."', 
        '".$tag_width."','".$tag_length."','".$tag_weight."','".$act_weight."','".$tag_gsm."','".$grn_date."','".$comments."','".$lot_no."','".$style."',

                    
        '1',
        '" .$user_id."',
        NOW())";
// $sp = shell_exec("php send_crm_mail.php");
$resultmaster = $db->query($sqlmaster);   

            }
 else {
     $resultmaster=0;
 }

}
else
{
 $resultmaster = -1;
}
       return $resultmaster;
}


function save_shade_dtls($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlselect="SELECT
shade_dtls_master.id
FROM `shade_dtls_master`
WHERE
(shade_dtls_master.id='".$id."')";

            
$resultselect = $db->query($sqlselect);
$dtselect=$bodb->fall($resultselect);
     if(sizeof($dtselect)==0)
{
//            if($roll_no!='-1')
                            if($style!='-1' && $fabric_type!='-1' && $shade_status!='-1')
            {
             $sqlmaster = "INSERT INTO home.shade_dtls_master (
	`style`,
	`fabric_type`,
        `shade_status`,
        `comments`,
       

        
	`flag`,
	`created_by`,
        `created_date`
        
        )
                VALUES
        ('".$style."',
        '".$fabric_type."',
        '".$shade_status."',
            '".$comments."',
                    
        '1',
        '" .$user_id."',
        NOW())";
// $sp = shell_exec("php send_crm_mail.php");
$resultmaster = $db->query($sqlmaster);   

            }
 else {
     $resultmaster=0;
 }

}
else
{
 $resultmaster = -1;
}
       return $resultmaster;
}


function save_part_master($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlselect="SELECT
part_dtls_master.id
FROM `part_dtls_master`
WHERE
(part_dtls_master.style='".$style."' and part_dtls_master.fabric_type='".$fabric_type."' and part_dtls_master.part='".$part."')";

            
$resultselect = $db->query($sqlselect);
$dtselect=$bodb->fall($resultselect);
     if(sizeof($dtselect)==0)
{
//            if($roll_no!='-1')
                            if($style!='-1' && $fabric_type!='-1' && $part!='-1' && $specification!=' ')
            {
             $sqlmaster = "INSERT INTO home.part_dtls_master (
	`style`,
	`fabric_type`,
        `part`,
`specification`,
	`flag`,
	`created_by`,
        `created_date`
        
        )
                VALUES
        ('".$style."',
        '".$fabric_type."',
        '".$part."','".$specification."',        
        '1',
        '" .$user_id."',
        NOW())";
// $sp = shell_exec("php send_crm_mail.php");
$resultmaster = $db->query($sqlmaster);   

            }
 else {
     $resultmaster=0;
 }

}
else
{
 $resultmaster = -1;
}
       return $resultmaster;
}



function update_tag_details_master($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
if($part_name!='-1' && $size!='-1' && $style !='-1')
            {
   $sqlupdate="UPDATE tag_master
SET cutter = '".$cutter."',
 checker = '".$checker."',
cut_no = '".$cut_no."',
bundle_no = '".$bundle_no."',
qty = '".$qty."',
comments = '".$comments."',

 update_by_id = '" .$userid."',
 updated_date = NOW()
WHERE
	(part_name = '".$part_name."' AND
size = '".$size."' AND
style = '".$style."')";
      
 $resultmaster = $db->query($sqlupdate);
            }
            else {
     $resultmaster=0;
 }
 return $resultmaster;
                
}

function save_tag_master($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlselect="SELECT
tag_master.id
FROM `tag_master`
WHERE
(tag_master.part_name='".$part_name."' AND tag_master.size='".$size."' AND tag_master.style='".$style."')";

            
$resultselect = $db->query($sqlselect);
$dtselect=$bodb->fall($resultselect);
     if(sizeof($dtselect)==0)
{

                            if($part_name!='-1' && $size!='-1' && $style!='-1')
            {
             $sqlmaster = "INSERT INTO home.tag_master (
	`part_name`,
	`size`,
        `cutter`,
        `checker`,
        `style`,
        `cut_no`,
        `bundle_no`,
        `qty`,
        `comments`,
       

        
	`flag`,
	`created_by`,
        `created_date`
        
        )
                VALUES
        ('".$part_name."',
        '".$size."',
        '".$cutter."', 
        '".$checker."','".$style."','".$cut_no."','".$bundle_no."','".$qty."','".$comments."',

                    
        '1',
        '" .$user_id."',
        NOW())";
// $sp = shell_exec("php send_crm_mail.php");
$resultmaster = $db->query($sqlmaster);   

            }
 else {
     $resultmaster=0;
 }

}
else
{
 $resultmaster = -1;
}
       return $resultmaster;
}


function save_size_range_master($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlselect="SELECT
size_range_master.id
FROM `size_range_master`
WHERE
(size_range_master.id='".$id."')";

            
$resultselect = $db->query($sqlselect);
$dtselect=$bodb->fall($resultselect);
     if(sizeof($dtselect)==0)
{

                            if($cutid!='0' && $style!='-1')
            {
             $sqlmaster = "INSERT INTO home.size_range_master (
	`size`,
	`ratio_no`,
        `cutid`,
       `size_order`,
       

        
	`flag`,
	`created_by`,
        `created_date`
        
        )
                VALUES
        ('".$size."',
        '".$ratio_no."',
        '".$cutid."','".$size_order."',
            
   

                    
        '1',
        '" .$user_id."',
        NOW())";
// $sp = shell_exec("php send_crm_mail.php");
$resultmaster = $db->query($sqlmaster);   

            }
 else {
     $resultmaster=0;
 }

}
else
{
 $resultmaster = -1;
}
       return $resultmaster;
}


function save_bundle_master($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);  
            $sqlselect="SELECT
cutting_style_master.style,
cutting_style_master.fabric_type,
size_range_master.size,
size_range_master.ratio_no,
size_range_master.size_order
FROM
cutting_style_master
INNER JOIN size_range_master ON cutting_style_master.id = size_range_master.cutid

WHERE
size_range_master.cutid='".$cutid."'
ORDER BY
size_range_master.size_order";


$sqlselectpt="SELECT
DISTINCT pattern_category.category as part
FROM
cutting_style_master
INNER JOIN size_range_master ON cutting_style_master.id = size_range_master.cutid
INNER JOIN part_dtls_master ON cutting_style_master.style = part_dtls_master.style AND cutting_style_master.fabric_type = part_dtls_master.fabric_type
INNER JOIN pattern_category ON part_dtls_master.part = pattern_category.id
WHERE
size_range_master.cutid='".$cutid."'
ORDER BY
size_range_master.size_order";
                        
$last="SELECT 
MAX(final_tag_master.bundle_no) as bundle_no,
MAX(final_tag_master.end_no)+1 as end_no
FROM
(SELECT cs.id FROM
cutting_style_master
LEFT OUTER JOIN cutting_style_master cs ON 
cs.fabric_type=cutting_style_master.fabric_type
AND
cs.style=cutting_style_master.style
WHERE cutting_style_master.id='".$cutid."'
) CID
LEFT OUTER JOIN final_tag_master ON final_tag_master.cut_no=CID.id";                
            
            
$resultselect = $db->query($sqlselect);
$dtselect=$bodb->fall($resultselect);


$resultselectpt = $db->query($sqlselectpt);
$dtselectpt=$bodb->fall($resultselectpt);

$resultlast = $db->query($last);
$dtlast=$bodb->fall($resultlast);

     if(sizeof($dtselect)==0)
{

}
else
{
    
    
    
          $bns=0;  
          $bq=array();
          
            IF($bundle_01>0)
            {
              $bns=$bns+1;  
              $bq[0]=$bundle_01;
            }
            IF($bundle_02>0)
            {
              $bns=$bns+1;
              $bq[1]=$bundle_02;
            }
            IF($bundle_03>0)
            {
              $bns=$bns+1;
              $bq[2]=$bundle_03;
            }
              
            IF($bundle_04>0)
            {
              $bns=$bns+1;
              $bq[3]=$bundle_04;
            }
              
        
            
            
            
                        foreach ($dtselectpt as $valuept) 
            
            {
                            $bno=$dtlast[0][bundle_no];
                            if ($bno==NULL)
                            {
                             $bno=0;   
                            }
                            $nm=$dtlast[0][end_no];
                             if ($nm==NULL)
                            {
                             $nm=1;   
                            }
            foreach ($dtselect as $value) {
                
              
                $r=0;
                
                while ( $r< $value[ratio_no])
                {
                $r=$r+1; 
                $b=0;
                while ($b < $bns ) {
                $qty=$bq[$b];    
                $b=$b+1;     
                $bno=$bno+1;
                $nm1=$nm;
                $nm=$nm+$qty;
                $nm2=$nm-1;
                
         $qr="INSERT INTO home.final_tag_master (
	`part`,
	`size`,
        `style`,
        `cut_no`,
        `qty`,
        `shade`,
        `bundle_no`,
        `start_no`,
        `end_no`,
        `flag`,
	`created_by`,
        `created_date`
        )
                VALUES
        ('".$valuept[part]."',
        '".$value[size]."',
        '".$value[style]."', 
        '".$cutid."',
        '" .$qty."',
        '-',
        '".$bno."',
        '".$nm1."',
        '".$nm2."',
        '1',
        '" .$user_id."',
        NOW())";
                
        $db->query($qr);        
                }
                
                }
                
               
                
            
                
            }    
            
            
                
                
            }
    
    
       
       

}
       return $last;
}
function save_part_category_master($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlselect="SELECT
pattern_category.id
FROM `pattern_category`
WHERE
(pattern_category.category='".$category."')";

            
$resultselect = $db->query($sqlselect);
$dtselect=$bodb->fall($resultselect);
     if(sizeof($dtselect)==0)
{
//            if($roll_no!='-1')
                            if($category!='-1')
            {
             $sqlmaster = "INSERT INTO home.pattern_category (
	`category`,


	
        `created_by`,
        `create_date`
        
        )
                VALUES
        ('".$category."',
             
       
        '" .$user_id."',
        NOW())";
// $sp = shell_exec("php send_crm_mail.php");
$resultmaster = $db->query($sqlmaster);   

            }
 else {
     $resultmaster=0;
 }

}
else
{
 $resultmaster = -1;
}
       return $resultmaster;
}
function save_style_master($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $factory = $_SESSION['Location'];
            $date = $this->getDate();
            extract($data);
            $sqlselect="SELECT
COUNT(cutting_style_master.id)+1 AS id
FROM `cutting_style_master`
WHERE
(cutting_style_master.style='".$style."' and cutting_style_master.fabric_type='".$fabric_type."')";

            
$resultselect = $db->query($sqlselect);
$dtselect=$bodb->fall($resultselect);

                            if($fabric_type!='-1' && $style!='-1')
            {
             $sqlmaster = "INSERT INTO home.cutting_style_master (
	`style`,
	`fabric_type`,
        `cut_id`,
        `factory_id`,
	`flag`,
	`created_by`,
        `created_date`
        
        )
                VALUES
        ('".$style."',
        '".$fabric_type."',
        '".$dtselect[0]['id']."','".$factory."',
        '1',
        '" .$userid."',
        NOW())";
// $sp = shell_exec("php send_crm_mail.php");
$resultmaster = $db->query($sqlmaster);   

            }
            
       return $db->insert_id;
}
function save_fabric_request_master($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlselect="SELECT
fabric_request_master.id
FROM `fabric_request_master`
WHERE
(fabric_request_master.id='".$id."')";

            
$resultselect = $db->query($sqlselect);
$dtselect=$bodb->fall($resultselect);
     if(sizeof($dtselect)==0)
{
            if($style!='0')
//                            if($style!='-1' && $item!='-1' && $fabric_type!='-1' && $color!='-1' && $role_no!='-1' && $plan_request_date!=' ')
            {
             $sqlmaster = "INSERT INTO home.fabric_request_master (
	`style`,
	`item`,
        `fabric_type`,
        `color`,
        `role_no`,
        `yy`,
        `qty`,
        `cut_qty`,
        `ac_qty`,
        `issue_qty`,`plan_request_date`,`comments`,

        
	`flag`,
	`created_by`,
        `created_date`
        
        )
                VALUES
        ('".$style."',
        '".$item."',
        '".$fabric_type."', 
        '".$color."','".$role_no."','".$yy."','".$qty."','".$cut_qty."','".$ac_qty."','".$issue_qty."','".$plan_request_date."','".$comments."',

                    
        '1',
        '" .$user_id."',
        NOW())";
// $sp = shell_exec("php send_crm_mail.php");
$resultmaster = $db->query($sqlmaster);   

            }
 else {
     $resultmaster=0;
 }

}
else
{
 $resultmaster = -1;
}
       return $resultmaster;
}

function get_endline_dam($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
COUNT(home.temporty_ed.id) as dmgs,
cms.deffect_master_inline_endline.DeffectName,
cms.deffect_master_inline_endline.DeffectType,
ef.works_station_master.line
FROM
home.temporty_ed
INNER JOIN cms.deffect_master_inline_endline ON cms.deffect_master_inline_endline.DeffectId = home.temporty_ed.dfid
INNER JOIN ef.works_station_master ON ef.works_station_master.works_station_serial=home.temporty_ed.style
where date(home.temporty_ed.add_date) = date('".$date."')
AND home.temporty_ed.dfid !=0
AND ef.works_station_master.factory_id = '".$factory."'
GROUP BY 
ef.works_station_master.line,
cms.deffect_master_inline_endline.DeffectName,
cms.deffect_master_inline_endline.DeffectType
";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}


function get_inline_dam($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
COUNT(home.temporty_ed_in.id) as dmgs,
cms.deffect_master_inline_endline.DeffectName,
cms.deffect_master_inline_endline.DeffectType,
ef.works_station_master.line
FROM
home.temporty_ed_in
INNER JOIN cms.deffect_master_inline_endline ON cms.deffect_master_inline_endline.DeffectId = home.temporty_ed_in.dfid
INNER JOIN ef.works_station_master ON ef.works_station_master.works_station_serial=home.temporty_ed_in.style
where date(home.temporty_ed_in.add_date) = date('".$date."')
AND home.temporty_ed_in.dfid !=0
GROUP BY 
ef.works_station_master.line,
cms.deffect_master_inline_endline.DeffectName,
cms.deffect_master_inline_endline.DeffectType
";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}



//buddhija - start
function get_operator_list_inline($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
           
$sqlmaster = "SELECT
efficiency_daily_master.number as id,
efficiency_daily_master.known_name as val
FROM
ef.efficiency_daily_master
where
efficiency_daily_master.works_station_serial='".$style."'
AND efficiency_daily_master.sew_date=date(NOW())
AND efficiency_daily_master.number !='HIDE'
GROUP BY efficiency_daily_master.number
";
$resultmaster = $db->query($sqlmaster);
$sqlget_result =$bodb->fall($resultmaster);
return $sqlget_result;
}  
//buddhija - end


    function select_operation($style_code) {
        $db = self::connect();
        $bodb = self::bo();
        $userID = $_SESSION['userid'];
        $date = $this->getDate();
        $serial = uniqid("OB-");
        $serial_number = strtoupper($serial);

        $sQuery = "SELECT 
                          distinct `tbl_skills`.`id` AS `id`
                        ,`tbl_operations`.`operations` AS `operations` 
                        from (`tbl_skills` join `tbl_operations` 
                        on((`tbl_operations`.`id` = `tbl_skills`.`operation_id`)))
            where
      
                    tbl_skills.Number = '" . $employnumber . "'  AND
                       tbl_skills.category_id = '" . $gcategory . "'  AND
                    tbl_skills.annex_id='" . $annex . "'";

        $result = $db->query($sQuery);
    }

     function update_day($data) {
        $db = self::connect();
        $bodb = self::bo();
        $userID = $_SESSION['userid'];
        $date = $this->getDate();
        extract($data);
        $sQuery = "SELECT
0 AS Pro_day,
product_wise.PRODUCT_NAME,
product_wise.ROW_NAME,
product_wise.UPDATE_DATE,
product_wise.GROUP_NAME,
product_wise.Pro_day,
product_wise.qty
FROM
product_wise
WHERE
product_wise.PRODUCT_NAME ='".$PRODUCT_NAME."' AND
product_wise.ROW_NAME ='".$ROW_NAME."' AND
product_wise.UPDATE_DATE ='".$UPDATE_DATE."' AND
product_wise.GROUP_NAME='".$GROUP_NAME."'";
        
$result_test = $db->query($sQuery);
$rowtest = $bodb->fall($result_test);        

if(sizeof($rowtest) > 0)   
{
$sQuery="UPDATE `home`.`product_wise`
SET 
product_wise.`Pro_day`='".$value."',
product_wise.`qty`='".$qty."'
WHERE
product_wise.PRODUCT_NAME ='".$PRODUCT_NAME."' AND
product_wise.ROW_NAME ='".$ROW_NAME."' AND
product_wise.UPDATE_DATE ='".$UPDATE_DATE."' AND
product_wise.GROUP_NAME='".$GROUP_NAME."'";
}
 else {

$sQuery="INSERT INTO `home`.`product_wise` (`PRODUCT_NAME`, `ROW_NAME`, `UPDATE_DATE`, `GROUP_NAME`, `Pro_day`, `qty`)
VALUES ('".$PRODUCT_NAME."', '".$ROW_NAME."','".$UPDATE_DATE."','".$GROUP_NAME."','".$value."','".$qty."')";
        
}
        $result = $db->query($sQuery);
        
return 'Done';
        
 }

       function update_emp_groups($data) {
        $db = self::connect();
        $bodb = self::bo();
        $userID = $_SESSION['userid'];
        $date = $this->getDate();
        extract($data);
        $date=$sdate;
        
$sQuery = "SELECT
emp_groups.emp_number,
emp_groups.date,
emp_groups.system_name,
emp_groups.group_name
FROM
emp_groups
WHERE
MONTH(emp_groups.date) = MONTH('".$date."') AND
YEAR(emp_groups.date) = YEAR('".$date."') AND
emp_groups.emp_number = '".$Number."'";
        
$result_test = $db->query($sQuery);
$rowtest = $bodb->fall($result_test);        

if(sizeof($rowtest) > 0)   
{      
  
$sQuery="UPDATE `home`.`emp_groups` SET `group_name` = '".$value."' WHERE
MONTH(emp_groups.date) = MONTH('".$date."') AND
YEAR(emp_groups.date) = YEAR('".$date."') AND
emp_groups.emp_number = '".$Number."'";
    
}
else
{
        
$sQuery="INSERT INTO `home`.`emp_groups` (`emp_number`, `date`,`system_name`,`group_name`)
VALUES ('".$Number."','".$date."','cutting','".$value."')";
       
}

$result = $db->query($sQuery);
        
return 'Done';
        
 }

function get_product_name($search) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            
$query="SELECT mis.pl_products.PRODUCT_NAME,mis.pl_products.PRODUCT_ID FROM mis.pl_products WHERE mis.pl_products.PRODUCT_NAME LIKE '%".$search."%'";

$result=$db->query($query);

$list = array();
     while($row = $result->fetch_assoc())
     {
    $list[] = $row;
    
     }
     
if(count($list) > 0){
   foreach ($list as $key => $value) {
	$data[] = array('id' => $value['PRODUCT_ID'], 'text' => $value['PRODUCT_NAME']);			 	
   } 
} else {
   $data[] = array('id' => '0', 'text' => 'No Product Found');
}

                        
            
return $data;
}  





function save_pw_tags($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);   
$sQuery="SELECT CUTVALS.style_id,CUTVALS.pwo_id,CUTVALS.cut_number,CUTVALS.cut_id,CUTVALS.size_id,CUTVALS.buyer_size_range_size as size,CUTVALS.bundle_qty,
FLOOR(CUTVALS.to_cut/CUTVALS.bundle_qty) as comp_buns,
CUTVALS.to_cut-(FLOOR(CUTVALS.to_cut/CUTVALS.bundle_qty)*CUTVALS.bundle_qty) as pw_cut_qty
FROM
(SELECT
PWCT.style_id,CTP.cut_number,PWCT.buyer_size_range_size,PWCT.pwo_id,CTP.cut_id,PWCT.size_id,CTP.bundle_qty,
CASE WHEN  (CTP.to_cut-PWCT.pw_to_cut) <= 0 THEN
CTP.to_cut
ELSE
PWCT.pw_to_cut
END 
as to_cut
FROM
(
SELECT
PW.style_id,
PW.buyer_size_range_size,
PW.pwo_id,
PW.size_id,
PW.pwo_qty,
IFNULL(TAG.qty,0) as qty,
(PW.pwo_qty-IFNULL(TAG.qty,0)) as pw_to_cut
FROM
(SELECT
ef.production_buyer_size_master.buyer_size_range_size,
home.sd_pwo_master.style_id,
home.sd_pwo_data.pwo_id,
home.sd_pwo_data.size_id,
ifnull((sd_pwo_data.cut_qty),0) AS pwo_qty
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
INNER JOIN ef.production_buyer_size_master ON ef.production_buyer_size_master.id = home.sd_pwo_data.size_id
WHERE
sd_pwo_data.size_id IS NOT NULL
AND sd_pwo_master.style_id = '$style' AND
home.sd_pwo_master.pwo_id='$pw'
AND ifnull((sd_pwo_data.cut_qty),0) >0
) PW
LEFT OUTER JOIN (SELECT
DISTINCT
home.final_tag_master.size_id AS size_id,
Sum(home.final_tag_master.qty) AS qty
FROM
home.final_tag_master
WHERE home.final_tag_master.style='$style'
GROUP BY
home.final_tag_master.size_id,
home.final_tag_master.pwo_id,
home.final_tag_master.part
) TAG ON TAG.size_id=PW.size_id

) PWCT 

LEFT OUTER JOIN (

 
SELECT T_CUT.cut_id,T_CUT.cut_number,T_CUT.size_id,(T_CUT.cut_qty-IFNULL(CUT_TD.qty,0)) as to_cut,T_CUT.bundle_qty
 FROM
(SELECT
home.fab_cut_master.cut_number,
home.fab_cut_master.cut_id,
home.fab_size_ratio_cut_master.size_id,
IFNULL(home.fab_cut_master.actual_fly_no,0)*home.fab_size_ratio_cut_master.ratio as cut_qty,
home.fab_cut_master.bundle_qty
FROM
home.fab_cut_master
INNER JOIN home.fab_size_ratio_cut_master ON home.fab_cut_master.cut_id = home.fab_size_ratio_cut_master.cut_id
where home.fab_cut_master.cut_id='$cut'
AND IFNULL(home.fab_size_ratio_cut_master.ratio,0) >0) T_CUT
LEFT OUTER JOIN
(
SELECT
DISTINCT
home.final_tag_master.size_id AS size_id,
Sum(home.final_tag_master.qty) AS qty
FROM
home.final_tag_master
WHERE home.final_tag_master.cut_id='$cut'
GROUP BY
home.final_tag_master.size_id,
home.final_tag_master.part
) CUT_TD ON CUT_TD.size_id=T_CUT.size_id
) CTP ON CTP.size_id=PWCT.size_id) CUTVALS  WHERE CUTVALS.cut_number IS NOT NULL";            
               
$result_test = $db->query($sQuery);
$rowtest = $bodb->fall($result_test);        

$tp= "INSERT INTO `home`.`cutting_style_master` (
	`style`,
	`fabric_type`,
	`cut_id`,
	`factory_id`,
	`flag`
)
VALUES
	(
		'$style',
		'Shell',
		'".$rowtest[0]['cut_number']."',
		'Buttala',
		'1'
	)";

$result_tp = $db->query($tp);
$cid = $db->insert_id; 

$lastpts="SELECT
fab_aut_application_master.application
FROM
fabric_aut_master
INNER JOIN fab_aut_application_master ON fab_aut_application_master.fab_aut_id = fabric_aut_master.id
where fabric_aut_master.style ='$style'";


$resultlastpts = $db->query($lastpts);
$dtlastpts=$bodb->fall($resultlastpts);






$last="SELECT 
MAX(final_tag_master.bundle_no) as bundle_no,
MAX(final_tag_master.end_no)+1 as end_no
FROM
(SELECT cs.cut_id as id FROM
fab_cut_master
LEFT OUTER JOIN fab_cut_master cs ON 
cs.item_name=fab_cut_master.item_name
AND
cs.style_id=fab_cut_master.style_id
WHERE fab_cut_master.cut_id='$cut') CID
LEFT OUTER JOIN final_tag_master ON final_tag_master.cut_id=CID.id";

        
$resultlast = $db->query($last);
$dtlast=$bodb->fall($resultlast);

 $bno=$dtlast[0][bundle_no];
 if ($bno==NULL)
  {
  $bno=0;   
  }
  $nm=$dtlast[0][end_no];
 if ($nm==NULL)
  {
  $nm=1;   
  }

if(sizeof($rowtest) > 0)   
{   
      foreach ($rowtest as $row) {
     
        $i=0;
        $buns= intval($row['comp_buns']);     
        
        while($i < $buns)
        {
        $nm1=$nm;
        $nm=$nm+$row['bundle_qty'];
        $nm2=$nm-1;
        $bno=$bno+1;
        
        
        foreach ($dtlastpts as $pt) {
        
        $qr="INSERT INTO home.final_tag_master (
	`part`,
         cut_no,
        `size`,
	`size_id`,
        `style`,
        `cut_id`,
        `qty`,
        `shade`,
        `bundle_no`,
        `pwo_id`,
        `start_no`,
        `end_no`,
        `flag`,
	`created_by`,
        `created_date`
        )
                VALUES
        ('".$pt['application']."',
        '".$cid."',    
        '".$row['size']."',    
        '".$row['size_id']."',
        '".$row['style_id']."', 
        '$cut',
        '" .$row['bundle_qty']."',
        '-',
        '".$bno."',
        '" .$row['pwo_id']."',   
        '".$nm1."',
        '".$nm2."',
        '1',
        '" .$user_id."',
        NOW())";
                
        $db->query($qr);      
        
        }
        
        $i=$i+1;
        
        }
        
        if($row['pw_cut_qty'] >0)
        {
        $bno=$bno+1;
        $nm1=$nm;
        $nm=$nm+$row['pw_cut_qty'];
        $nm2=$nm-1;
        
         foreach ($dtlastpts as $pt) {
        
        $qr="INSERT INTO home.final_tag_master (
	`part`,
         cut_no,
        `size`,
	`size_id`,
        `style`,
        `cut_id`,
        `qty`,
        `shade`,
        `bundle_no`,
        `pwo_id`,
        `start_no`,
        `end_no`,
        `flag`,
	`created_by`,
        `created_date`
        )
                VALUES
        ('".$pt['application']."',
        '".$cid."',      
        '".$row['size']."',    
        '".$row['size_id']."',
        '".$row['style_id']."', 
        '$cut',
        '" .$row['pw_cut_qty']."',
        '-',
        '".$bno."',
        '" .$row['pwo_id']."',    
        '".$nm1."',
        '".$nm2."',
        '1',
        '" .$user_id."',
        NOW())";
                
        $db->query($qr);   
         }
       }
    
   } 
    
    
                        
                
               
}
       return 1;
}

 function get_size_ranges_grid_pw_id($style_no,$pw,$fab) {  

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

$sql = "SELECT
home.sd_pwo_data.id,
home.sd_pwo_data.pwo_id,
SIZE.size_id,
sd_pwo_data.order_qty,
sd_pwo_data.cut_qty,
sd_pwo_data.vcp,
(ROUND((sd_pwo_data.cut_qty/sd_pwo_data.vcp))*sd_pwo_data.vcp) as vcq,
ef.production_buyer_size_master.buyer_size_range_size,
IFNULL(CTTL.cut_qty,0)-IFNULL(ACT.pcs,0) as to_cut,
GREATEST(LEAST((ACT.pcs-(CTTL.cut_qty-sd_pwo_data.cut_qty)),sd_pwo_data.cut_qty),0) as act_pcs,
GREATEST(LEAST((PLAN.dp-(CTTL.cut_qty-sd_pwo_data.cut_qty)),sd_pwo_data.cut_qty),0) as plan_pcs,
sd_pwo_data.cut_qty - GREATEST(LEAST((PLAN.dp-(CTTL.cut_qty-sd_pwo_data.cut_qty)),sd_pwo_data.cut_qty),0) as tbp,
CASE WHEN (sd_pwo_data.cut_qty - GREATEST(LEAST((PLAN.dp-(CTTL.cut_qty-sd_pwo_data.cut_qty)),sd_pwo_data.cut_qty),0)) <=0
THEN
'Orange'
ELSE
'NavajoWhite'
END
as stt
FROM
home.sd_pwo_master
INNER JOIN (SELECT
home.sd_pwo_data.size_id,
home.sd_pwo_master.style_id
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
sd_pwo_master.active_flag=1 
group by home.sd_pwo_data.size_id 
HAVING SUM(home.sd_pwo_data.cut_qty)>0) SIZE ON SIZE.style_id=home.sd_pwo_master.style_id
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id AND home.sd_pwo_data.size_id=SIZE.size_id
INNER JOIN ef.production_buyer_size_master ON SIZE.size_id = ef.production_buyer_size_master.id
LEFT OUTER JOIN (SELECT
SUM(fab_cut_master.actual_fly_no * fab_size_ratio_cut_master.ratio) as pcs,
fab_size_ratio_cut_master.size_master_id as size_id
FROM
fab_cut_master
INNER JOIN fab_size_ratio_cut_master ON fab_cut_master.cut_id = fab_size_ratio_cut_master.cut_id
where fab_cut_master.style_id ='$style_no'
AND fab_cut_master.actual_fly_no >0
AND fab_cut_master.item_name='$fab'
AND fab_cut_master.recut =0
GROUP BY fab_size_ratio_cut_master.size_master_id
) ACT ON ACT.size_id=ef.production_buyer_size_master.size_id
LEFT OUTER JOIN (SELECT
fab_size_ratio_cut_master.size_master_id as size_id,
SUM(bg_cutting_plan_master.layers*fab_size_ratio_cut_master.ratio) as dp
FROM
bg_cutting_plan_master
INNER JOIN fab_size_ratio_cut_master ON bg_cutting_plan_master.cut_no = fab_size_ratio_cut_master.cut_id
INNER JOIN fab_cut_master ON fab_cut_master.cut_id=bg_cutting_plan_master.cut_no
where bg_cutting_plan_master.layers>0
AND bg_cutting_plan_master.process=1
AND fab_cut_master.recut =0
AND bg_cutting_plan_master.active_flag=1
AND bg_cutting_plan_master.style='$style_no'
AND bg_cutting_plan_master.fab_type='$fab'
GROUP BY fab_size_ratio_cut_master.size_master_id) PLAN ON PLAN.size_id=ef.production_buyer_size_master.size_id
LEFT OUTER JOIN (SELECT
SUM(sd_pwo_data.cut_qty) as cut_qty,
home.sd_pwo_data.size_id
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
INNER JOIN (SELECT
sd_pwo_master.pwo_id as pwid
FROM
sd_pwo_master
where sd_pwo_master.style_id ='$style_no'
AND sd_pwo_master.pwo_id <='$pw') PWI ON PWI.pwid=home.sd_pwo_data.pwo_id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
sd_pwo_master.active_flag=1
GROUP BY home.sd_pwo_data.size_id) CTTL ON CTTL.size_id=home.sd_pwo_data.size_id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
home.sd_pwo_data.pwo_id ='$pw' and 
sd_pwo_master.active_flag=1
ORDER BY
production_buyer_size_master.sort_id";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
    
    
 function get_size_ranges_grid_ttl($style_no,$fab) {  

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
        $sql = "SELECT
production_buyer_size_master.size_id,
SUM(sd_pwo_data.order_qty) as order_qty,
SUM(sd_pwo_data.cut_qty) as cut_qty,
ROUND((SUM(sd_pwo_data.cut_qty)/SUM(sd_pwo_data.order_qty))*100,2) as oc,
ROUND((PLAN.dp/SUM(sd_pwo_data.order_qty))*100,2) as op,
PLAN.dp as plan_pcs
FROM
home.sd_pwo_master
INNER JOIN (SELECT
home.sd_pwo_data.size_id,
home.sd_pwo_master.style_id
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
sd_pwo_master.active_flag=1 
group by home.sd_pwo_data.size_id 
HAVING SUM(home.sd_pwo_data.cut_qty)>0) SIZE ON SIZE.style_id=home.sd_pwo_master.style_id
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id AND home.sd_pwo_data.size_id=SIZE.size_id
INNER JOIN ef.production_buyer_size_master ON SIZE.size_id = ef.production_buyer_size_master.id
LEFT OUTER JOIN (SELECT
fab_size_ratio_cut_master.size_master_id as size_id,
SUM(bg_cutting_plan_master.layers*fab_size_ratio_cut_master.ratio) as dp
FROM
bg_cutting_plan_master
INNER JOIN fab_size_ratio_cut_master ON bg_cutting_plan_master.cut_no = fab_size_ratio_cut_master.cut_id
INNER JOIN fab_cut_master ON fab_cut_master.cut_id=bg_cutting_plan_master.cut_no
where bg_cutting_plan_master.layers>0
AND bg_cutting_plan_master.process=1
AND fab_cut_master.recut =0
AND bg_cutting_plan_master.active_flag=1
AND bg_cutting_plan_master.style='$style_no'
AND bg_cutting_plan_master.fab_type='$fab'
GROUP BY fab_size_ratio_cut_master.size_master_id) PLAN ON PLAN.size_id=ef.production_buyer_size_master.size_id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
sd_pwo_master.active_flag=1
GROUP BY production_buyer_size_master.size_id
ORDER BY
production_buyer_size_master.sort_id";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
    
    
      function get_cts($style_no,$fab) {

        $db = self::connect();
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
        $sql = "SELECT
fab_cut_master.cut_id,
fab_cut_master.fly_no,
ROUND(YY.YY,4) as YY,
ROUND(YY2.YY,4) as YYCUT,
IFNULL(PLF.layers,0) as layers,
CASE 
WHEN IFNULL(fab_cut_master.actual_fly_no,0) >= fab_cut_master.fly_no
THEN
'bg-green-gradient'
WHEN IFNULL(PLF.layers,0) > fab_cut_master.fly_no
THEN
'bg-red-gradient'
WHEN IFNULL(PLF.layers,0) <= fab_cut_master.fly_no AND IFNULL(PLF.layers,0) > 0
THEN
'bg-teal'
ELSE
''
END
AS pstatus,

CASE WHEN IFNULL(fab_cut_master.actual_fly_no,0) >0
THEN
'readonly'
ELSE
NULL
END
as ct,

CASE WHEN fab_cut_master.recut=1
THEN
CONCAT(fab_cut_master.cut_number,'-','R')
ELSE
fab_cut_master.cut_number
END as cut_number,
fab_cut_master.actual_fly_no
FROM
fab_cut_master
LEFT OUTER JOIN (SELECT
IFNULL(SUM(bg_cutting_plan_master.layers),0) as layers,
bg_cutting_plan_master.cut_no
FROM
bg_cutting_plan_master
where bg_cutting_plan_master.active_flag=1
AND bg_cutting_plan_master.process=1
GROUP BY 
bg_cutting_plan_master.cut_no
) PLF ON PLF.cut_no=fab_cut_master.cut_id

LEFT OUTER JOIN (SELECT
SUM((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (fab_cut_master.fly_no))/SUM(QTY.qty*(fab_cut_master.fly_no)) as YY 
FROM
fab_cut_master
INNER JOIN (SELECT
fab_size_ratio_cut_master.cut_id,
SUM(fab_size_ratio_cut_master.ratio) qty
FROM
fab_size_ratio_cut_master
GROUP BY fab_size_ratio_cut_master.cut_id) QTY ON QTY.cut_id=fab_cut_master.cut_id
where 
fab_cut_master.style_id='$style_no'
AND  fab_cut_master.item_name='$fab'
) YY ON YY.YY  IS NOT NULL


LEFT OUTER JOIN (SELECT
fab_cut_master.cut_id,
SUM((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (fab_cut_master.fly_no))/SUM(QTY.qty*(fab_cut_master.fly_no)) as YY 
FROM
fab_cut_master
INNER JOIN (SELECT
fab_size_ratio_cut_master.cut_id,
SUM(fab_size_ratio_cut_master.ratio) qty
FROM
fab_size_ratio_cut_master
GROUP BY fab_size_ratio_cut_master.cut_id) QTY ON QTY.cut_id=fab_cut_master.cut_id
where 
fab_cut_master.style_id='$style_no'
AND  fab_cut_master.item_name='$fab'
GROUP BY fab_cut_master.cut_id
) YY2 ON YY2.cut_id=fab_cut_master.cut_id
where 
fab_cut_master.style_id='$style_no'
AND  fab_cut_master.item_name='$fab'";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
        
    
 
    
    
    
    function get_cts_mcu($style_no,$fab) {

        $db = self::connect();
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
        $sql = "SELECT
fab_cut_master.cut_id,
fab_cut_master.fly_no,
ROUND(YY.YY,4) as YY,
ROUND(YY2.YY,4) as YYCUT,
IFNULL(PLF.layers,0) as layers,
CASE 
WHEN IFNULL(fab_cut_master.actual_fly_no,0) >= fab_cut_master.fly_no
THEN
'bg-green-gradient'
WHEN IFNULL(PLF.layers,0) >= fab_cut_master.fly_no
THEN
'bg-teal'
ELSE
''
END
AS pstatus,
CASE WHEN fab_cut_master.recut=1
THEN
CONCAT(fab_cut_master.cut_number,'-','R')
ELSE
fab_cut_master.cut_number
END as cut_number,
fab_cut_master.actual_fly_no
FROM
fab_cut_mcu_master fab_cut_master
LEFT OUTER JOIN (SELECT
IFNULL(SUM(bg_cutting_plan_master.layers),0) as layers,
bg_cutting_plan_master.cut_no
FROM
bg_cutting_plan_master
where bg_cutting_plan_master.active_flag=1
AND bg_cutting_plan_master.process=1
GROUP BY 
bg_cutting_plan_master.cut_no
) PLF ON PLF.cut_no=fab_cut_master.cut_id

LEFT OUTER JOIN (SELECT
SUM((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (fab_cut_master.fly_no))/SUM(QTY.qty*(fab_cut_master.fly_no)) as YY 
FROM
fab_cut_mcu_master fab_cut_master
INNER JOIN (SELECT
fab_size_ratio_cut_master.cut_id,
SUM(fab_size_ratio_cut_master.ratio) qty
FROM
fab_size_ratio_cut_mcu_master fab_size_ratio_cut_master
GROUP BY fab_size_ratio_cut_master.cut_id) QTY ON QTY.cut_id=fab_cut_master.cut_id
where 
fab_cut_master.style_id='$style_no'
AND  fab_cut_master.item_name='$fab'
) YY ON YY.YY  IS NOT NULL


LEFT OUTER JOIN (SELECT
fab_cut_master.cut_id,
SUM((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (fab_cut_master.fly_no))/SUM(QTY.qty*(fab_cut_master.fly_no)) as YY 
FROM
fab_cut_mcu_master fab_cut_master
INNER JOIN (SELECT
fab_size_ratio_cut_master.cut_id,
SUM(fab_size_ratio_cut_master.ratio) qty
FROM
fab_size_ratio_cut_mcu_master fab_size_ratio_cut_master
GROUP BY fab_size_ratio_cut_master.cut_id) QTY ON QTY.cut_id=fab_cut_master.cut_id
where 
fab_cut_master.style_id='$style_no'
AND  fab_cut_master.item_name='$fab'
GROUP BY fab_cut_master.cut_id
) YY2 ON YY2.cut_id=fab_cut_master.cut_id 

where 
fab_cut_master.style_id='$style_no'
AND  fab_cut_master.item_name='$fab'";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
    
    
    
    
    
    
     function confirm_cts_mcu($style_no,$fab) {

        $db = self::connect();
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
        
        
        $dl="DELETE
fab_cut_mcu_master.*
FROM
fab_cut_mcu_master
where 
fab_cut_mcu_master.style_id='$style_no'
AND  fab_cut_mcu_master.item_name='$fab'";
$result = $db->query($dl);      



$dl2="DELETE
fab_size_ratio_cut_mcu_master.*
FROM
fab_size_ratio_cut_mcu_master
INNER JOIN fab_cut_mcu_master ON fab_size_ratio_cut_mcu_master.cut_id = fab_cut_mcu_master.cut_id
where 
fab_cut_mcu_master.style_id='$style_no'
AND  fab_cut_mcu_master.item_name='$fab'";
$result = $db->query($dl2); 


        
        $sql = "INSERT INTO `home`.`fab_cut_mcu_master` (`cut_id`, `fly_no`, `shade`, `marker_width`, `string_cage`, `fabric_width`, `marker_length`, `bundle_qty`, `efficiency`, `pm`, `marker_name`, `consumption`, `style_id`, `item_name`, `cutable_per`, `cut_number`, `flag`, `inserted_date`, `approved_date`, `actual_update_date`, `marker_length_inch`, `inserted_by`, `actual_fly_no`, `original_fly_no`, `recut`, `complete_status`)
SELECT
fab_cut_master.cut_id,
fab_cut_master.fly_no,
fab_cut_master.shade,
fab_cut_master.marker_width,
fab_cut_master.string_cage,
fab_cut_master.fabric_width,
fab_cut_master.marker_length,
fab_cut_master.bundle_qty,
fab_cut_master.efficiency,
fab_cut_master.pm,
fab_cut_master.marker_name,
fab_cut_master.consumption,
fab_cut_master.style_id,
fab_cut_master.item_name,
fab_cut_master.cutable_per,
fab_cut_master.cut_number,
fab_cut_master.flag,
fab_cut_master.inserted_date,
fab_cut_master.approved_date,
fab_cut_master.actual_update_date,
fab_cut_master.marker_length_inch,
fab_cut_master.inserted_by,
fab_cut_master.actual_fly_no,
fab_cut_master.original_fly_no,
fab_cut_master.recut,
fab_cut_master.complete_status
FROM
fab_cut_master
where 
fab_cut_master.style_id='$style_no'
AND  fab_cut_master.item_name='$fab'";
        $result = $db->query($sql);
        
$sql = "INSERT INTO `home`.`fab_size_ratio_cut_mcu_master` (`id`, `cut_id`, `size_id`, `ratio`, `size_master_id`)
SELECT
fab_size_ratio_cut_master.id,
fab_size_ratio_cut_master.cut_id,
fab_size_ratio_cut_master.size_id,
fab_size_ratio_cut_master.ratio,
fab_size_ratio_cut_master.size_master_id
FROM
fab_size_ratio_cut_master
INNER JOIN fab_cut_master ON fab_size_ratio_cut_master.cut_id = fab_cut_master.cut_id
where 
fab_cut_master.style_id='$style_no'
AND  fab_cut_master.item_name='$fab'";
        $result = $db->query($sql);        

        
        return $sql;
    }
    
    
    
        
      function get_cts_pln($style_no,$fab) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

$sql = "SELECT
bg_cutting_plan_master.id,    
bg_cutting_plan_master.date,
CUT.ttl_qty,
CT.act_layers*CUT.qty as ttl_cut_qty,
CT.act_layers,
CT.inserted_time,
CUT.yrds,
home.bg_cutting_table_master.table_name,
fab_cut_master.cut_number as marker_number,
bg_cutting_plan_master.layers,
CASE WHEN fab_cut_master.recut = 1
THEN
CONCAT(bg_cutting_plan_master.cut_id,'-','R')
ELSE
bg_cutting_plan_master.cut_id
END
AS cut_id,
CASE 
WHEN IFNULL(CT.act_layers,0) > 0 OR bg_cutting_plan_master.cut=1
THEN
'bg-green-gradient'
WHEN bg_cutting_plan_master.date IS NOT NULL
THEN
'bg-teal'
ELSE
''
END
as pstatus,
bg_cutting_plan_master.active_flag
FROM
bg_cutting_plan_master
INNER JOIN fab_cut_master ON fab_cut_master.cut_id=bg_cutting_plan_master.cut_no
LEFT OUTER JOIN (SELECT
GROUP_CONCAT(DISTINCT date(bg_layering_details.inserted_time)) as inserted_time,
SUM(bg_layering_details.act_layers) as act_layers,
bg_layering_details.cut_plan_id
FROM
bg_layering_details
where bg_layering_details.cut_plan_id IS NOT NULL
GROUP BY bg_layering_details.cut_plan_id) CT ON CT.cut_plan_id=bg_cutting_plan_master.id
LEFT OUTER JOIN (SELECT
QTY.qty,
home.bg_cutting_plan_master.id as ct_id,
(QTY.qty*(IFNULL(bg_cutting_plan_master.layers,fab_cut_master.fly_no)))
as `ttl_qty`,
ROUND(((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (IFNULL(bg_cutting_plan_master.layers,fab_cut_master.fly_no))),2) as yrds
FROM
home.bg_cutting_plan_master
INNER JOIN home.fab_cut_master ON fab_cut_master.cut_id=home.bg_cutting_plan_master.cut_no
INNER JOIN (SELECT
fab_size_ratio_cut_master.cut_id,
SUM(fab_size_ratio_cut_master.ratio) qty
FROM
fab_size_ratio_cut_master
GROUP BY fab_size_ratio_cut_master.cut_id) QTY ON QTY.cut_id=fab_cut_master.cut_id
where home.bg_cutting_plan_master.style='$style_no'  
AND home.bg_cutting_plan_master.active_flag=1  
AND home.bg_cutting_plan_master.process=1) CUT ON CUT.ct_id=bg_cutting_plan_master.id
LEFT OUTER JOIN home.bg_cutting_table_master ON home.bg_cutting_table_master.table_id=bg_cutting_plan_master.table_no
where bg_cutting_plan_master.process=1
and bg_cutting_plan_master.active_flag=1
and bg_cutting_plan_master.cut_id IS NOT NULL
and bg_cutting_plan_master.style='$style_no'
AND bg_cutting_plan_master.fab_type='$fab'";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
    
    
    
     function get_cts_pln_ct($cut_id,$style_no) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

$sql = "SELECT
fab_size_ratio_cut_master.ratio,
bg_cutting_plan_master.cut_no,
bg_cutting_plan_master.layers,
fab_size_ratio_cut_master.ratio*bg_cutting_plan_master.layers as cut_pcs
FROM
bg_cutting_plan_master
INNER JOIN fab_size_ratio_cut_master ON fab_size_ratio_cut_master.cut_id=bg_cutting_plan_master.cut_no
INNER JOIN ef.production_buyer_size_master ON ef.production_buyer_size_master.id=fab_size_ratio_cut_master.size_id
INNER JOIN (SELECT
ef.production_buyer_size_master.size_id  as size_id,
home.sd_pwo_master.style_id
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
INNER JOIN ef.production_buyer_size_master ON ef.production_buyer_size_master.id=home.sd_pwo_data.size_id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
sd_pwo_master.active_flag=1 
group by ef.production_buyer_size_master.size_id
HAVING SUM(home.sd_pwo_data.cut_qty)>0 ) SZ ON SZ.size_id=ef.production_buyer_size_master.size_id

where bg_cutting_plan_master.id='$cut_id'
ORDER BY ef.production_buyer_size_master.sort_id";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
    
    
    
    function get_size_ranges_ct($style_no,$cut_id,$fab) {  

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

$sql = "SELECT
fab_cut_master.cut_id,    
fab_cut_master.cut_number,
fab_size_ratio_cut_master.ratio,
fab_size_ratio_cut_master.size_id,
fab_cut_master.fly_no,
IFNULL(ACFL.layers,0) as layers,
fab_cut_master.marker_name,
((fab_cut_master.fly_no)-(IFNULL(ACFL.layers,0)))*fab_size_ratio_cut_master.ratio as pcs
FROM
fab_cut_master
INNER JOIN fab_size_ratio_cut_master ON fab_cut_master.cut_id = fab_size_ratio_cut_master.cut_id
INNER JOIN ef.production_buyer_size_master ON ef.production_buyer_size_master.id=fab_size_ratio_cut_master.size_id
INNER JOIN (SELECT
ef.production_buyer_size_master.size_id  as size_id,
home.sd_pwo_master.style_id
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
INNER JOIN ef.production_buyer_size_master ON ef.production_buyer_size_master.id=home.sd_pwo_data.size_id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
sd_pwo_master.active_flag=1 
group by ef.production_buyer_size_master.size_id
HAVING SUM(home.sd_pwo_data.cut_qty)>0 ) SZ ON SZ.size_id=ef.production_buyer_size_master.size_id
LEFT OUTER JOIN (SELECT
IFNULL(SUM(bg_cutting_plan_master.layers),0) as layers,
bg_cutting_plan_master.cut_no
FROM
bg_cutting_plan_master
where bg_cutting_plan_master.active_flag=1
AND bg_cutting_plan_master.process=1
GROUP BY 
bg_cutting_plan_master.cut_no) ACFL ON ACFL.cut_no=fab_cut_master.cut_id
where 
fab_cut_master.style_id='$style_no'
AND
fab_cut_master.item_name='$fab'
AND fab_cut_master.cut_id='$cut_id'
ORDER BY ef.production_buyer_size_master.sort_id";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
    
    
     function get_size_ranges_ct_mcu($style_no,$cut_id,$fab) {  

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

$sql = "SELECT
fab_cut_master.cut_id,    
fab_cut_master.cut_number,
fab_cut_master.pm,
fab_size_ratio_cut_master.ratio,
fab_cut_master.marker_length,
fab_cut_master.marker_length_inch,
fab_cut_master.efficiency,
fab_size_ratio_cut_master.size_id,
fab_cut_master.fly_no,
fab_cut_master.marker_name,
(IFNULL(fab_cut_master.marker_length,0)+IFNULL((fab_cut_master.marker_length_inch*0.0277778),0)) as ml,
(fab_cut_master.fly_no)*fab_size_ratio_cut_master.ratio as pcs,
ROUND(((IFNULL(fab_cut_master.marker_length,0)+IFNULL((fab_cut_master.marker_length_inch*0.0277778),0))/
((fab_cut_master.fly_no)*fab_size_ratio_cut_master.ratio)),4) as consumption
FROM
fab_cut_mcu_master fab_cut_master
INNER JOIN fab_size_ratio_cut_mcu_master fab_size_ratio_cut_master ON fab_cut_master.cut_id = fab_size_ratio_cut_master.cut_id
INNER JOIN ef.production_buyer_size_master ON ef.production_buyer_size_master.id=fab_size_ratio_cut_master.size_id
INNER JOIN (SELECT
ef.production_buyer_size_master.size_id  as size_id,
home.sd_pwo_master.style_id
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
INNER JOIN ef.production_buyer_size_master ON ef.production_buyer_size_master.id=home.sd_pwo_data.size_id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
sd_pwo_master.active_flag=1 
group by ef.production_buyer_size_master.size_id
HAVING SUM(home.sd_pwo_data.cut_qty)>0 ) SZ ON SZ.size_id=ef.production_buyer_size_master.size_id
where 
fab_cut_master.style_id='$style_no'
AND
fab_cut_master.item_name='$fab'
AND fab_cut_master.cut_id='$cut_id'
ORDER BY ef.production_buyer_size_master.sort_id";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
       
    
         
     function get_size_ranges_ct_cad($style_no,$cut_id,$fab) {  

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

$sql = "SELECT
fab_cut_master.cut_id, 
fab_cut_master.pm,
fab_cut_master.cut_number,
fab_size_ratio_cut_master.ratio,
fab_cut_master.marker_length,
fab_cut_master.marker_length_inch,
fab_cut_master.efficiency,
fab_size_ratio_cut_master.size_id,
fab_cut_master.fly_no,
fab_cut_master.marker_name,
(IFNULL(fab_cut_master.marker_length,0)+IFNULL((fab_cut_master.marker_length_inch*0.0277778),0)) as ml,
(fab_cut_master.fly_no)*fab_size_ratio_cut_master.ratio as pcs,
ROUND(((IFNULL(fab_cut_master.marker_length,0)+IFNULL((fab_cut_master.marker_length_inch*0.0277778),0))/
((fab_cut_master.fly_no)*fab_size_ratio_cut_master.ratio)),4) as consumption
FROM
fab_cut_master
INNER JOIN fab_size_ratio_cut_master ON fab_cut_master.cut_id = fab_size_ratio_cut_master.cut_id
INNER JOIN ef.production_buyer_size_master ON ef.production_buyer_size_master.id=fab_size_ratio_cut_master.size_id
INNER JOIN (SELECT
ef.production_buyer_size_master.size_id  as size_id,
home.sd_pwo_master.style_id
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
INNER JOIN ef.production_buyer_size_master ON ef.production_buyer_size_master.id=home.sd_pwo_data.size_id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
sd_pwo_master.active_flag=1 
group by ef.production_buyer_size_master.size_id
HAVING SUM(home.sd_pwo_data.cut_qty)>0 ) SZ ON SZ.size_id=ef.production_buyer_size_master.size_id
where 
fab_cut_master.style_id='$style_no'
AND
fab_cut_master.item_name='$fab'
AND fab_cut_master.cut_id='$cut_id'
ORDER BY ef.production_buyer_size_master.sort_id";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
       
     
    
 function get_all_dtls($style_no,$fab) {  

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
$sql = "SELECT
home.sd_pwo_master.style_id,
SUM(sd_pwo_data.order_qty) as order_qty,
SUM(sd_pwo_data.cut_qty) as cut_qty,
ROUND(((SUM(sd_pwo_data.cut_qty)/SUM(sd_pwo_data.order_qty))*100),2) pwpr,
ROUND(((ACT.pcs/SUM(sd_pwo_data.order_qty))*100),2) as  mstpr,
ACT.pcs as maste_qty,
ACTCT.pcs as actpcs,
Round((ACTCT.pcs/SUM(sd_pwo_data.order_qty))*100,2) as acpr,
ACT.cutable_per
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
LEFT OUTER JOIN (SELECT
fab_cut_master.style_id,
SUM(fab_cut_master.fly_no * fab_size_ratio_cut_master.ratio) as pcs,
MAX(fab_cut_master.cutable_per) as cutable_per
FROM
fab_cut_master
INNER JOIN fab_size_ratio_cut_master ON fab_cut_master.cut_id = fab_size_ratio_cut_master.cut_id
where fab_cut_master.style_id ='$style_no'
AND fab_cut_master.item_name='$fab'
AND fab_cut_master.flag !=0
AND fab_cut_master.recut !=1
) ACT ON ACT.style_id=home.sd_pwo_master.style_id

LEFT OUTER JOIN (SELECT
fab_cut_master.style_id,
SUM(fab_cut_master.actual_fly_no * fab_size_ratio_cut_master.ratio) as pcs,
MAX(fab_cut_master.cutable_per) as cutable_per
FROM
fab_cut_master
INNER JOIN fab_size_ratio_cut_master ON fab_cut_master.cut_id = fab_size_ratio_cut_master.cut_id
where fab_cut_master.style_id ='$style_no'
AND fab_cut_master.item_name='$fab'
AND fab_cut_master.flag !=0
AND fab_cut_master.recut !=1
) ACTCT ON ACTCT.style_id=home.sd_pwo_master.style_id

LEFT OUTER JOIN (SELECT
bg_cutting_plan_master.style,
SUM(bg_cutting_plan_master.layers*fab_size_ratio_cut_master.ratio) as dp
FROM
bg_cutting_plan_master
INNER JOIN fab_size_ratio_cut_master ON bg_cutting_plan_master.cut_no = fab_size_ratio_cut_master.cut_id
INNER JOIN fab_cut_master ON fab_cut_master.cut_id=bg_cutting_plan_master.cut_no
where bg_cutting_plan_master.layers>0
AND bg_cutting_plan_master.process=1
AND bg_cutting_plan_master.active_flag=1
AND fab_cut_master.flag !=0
AND fab_cut_master.recut !=1
AND bg_cutting_plan_master.style='$style_no'
AND bg_cutting_plan_master.fab_type='$fab') PLAN ON PLAN.style=home.sd_pwo_master.style_id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
sd_pwo_master.active_flag=1";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
    
       
    
    
    
    
        function get_size_ranges_grid_pw($style_no) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


        $sql = "SELECT
home.sd_pwo_data.pwo_id,
CONCAT('PWO :',sd_pwo_master.pwo_no) AS pwo_name
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
WHERE
home.sd_pwo_master.style_id='" . $style_no . "' and
sd_pwo_master.active_flag=1
GROUP BY
home.sd_pwo_data.pwo_id";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }


    function get_size_ranges_grid($style_no) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
        $sql = "SELECT
SUM(home.sd_pwo_data.cut_qty) as cut_qty,
home.sd_pwo_master.style_id,
ef.production_buyer_size_master.size_id,
ef.production_buyer_size_master.buyer_size_range_size
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
INNER JOIN ef.production_buyer_size_master ON home.sd_pwo_data.size_id = ef.production_buyer_size_master.id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
sd_pwo_master.active_flag=1 
group by home.sd_pwo_data.size_id 
HAVING SUM(home.sd_pwo_data.cut_qty)>0
ORDER BY
production_buyer_size_master.sort_id ASC";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
    
    
    
      
    function cutting_planing_save($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        //$dfid=NULL;
        extract($data);
        
$cutnum="SELECT
IFNULL(MAX(bg_cutting_plan_master.cut_id),0)+1 as cut_id
FROM
bg_cutting_plan_master
where bg_cutting_plan_master.active_flag=1
AND bg_cutting_plan_master.style='".$style."'
AND bg_cutting_plan_master.fab_type='".$fab_type."'";

        $cutresult = $db->query($cutnum);
        $rowcut = $bodb->fall($cutresult); 
        $cutid=$rowcut[0]['cut_id'];  
        
        $sqlmaster = "INSERT INTO `home`.`bg_cutting_plan_master` (
	date,
 style,
fab_type,
cut_no,
table_no,
process,
hours,
start_time,
no_of_workers,
layers,
cut_id,
divid,
inserted_by)
         VALUES
                ('" . $date1 . "',
                 '" . $style . "',
                '" . $fab_type . "',
                '" . $cut_num . "',
                '" . $table . "',
                '".$process."',
                '".$hours."',
                '".$time1."',
                '".$workers."',
                '".$fls."',
                '".$cutid."',    
                '".$divid."',    
                '".$user_number."')";

    $resultmaster = $db->query($sqlmaster);
    $lstid= $db->insert_id;
    $sttime="SELECT
    TIME_FORMAT((TIME(ADDDATE(CONCAT(home.bg_cutting_plan_master.date, ' ',home.bg_cutting_plan_master.start_time),INTERVAL + (IFNULL(((home.bg_cutting_smv_master.layering_time_per_yard*(fab_cut_master.marker_length*home.fab_cut_master.fly_no)) 
    +(home.bg_cutting_smv_master.layering_time_per_fly*home.fab_cut_master.fly_no)),0)) MINUTE))), '%H:%i:%s') as end_time
    FROM home.bg_cutting_plan_master
    INNER JOIN mis.pl_products ON home.bg_cutting_plan_master.style = mis.pl_products.PRODUCT_ID
    INNER JOIN home.fab_cut_master ON home.fab_cut_master.cut_id=home.bg_cutting_plan_master.cut_no
    LEFT OUTER JOIN home.bg_cutting_smv_master ON bg_cutting_smv_master.style= home.fab_cut_master.style_id
    AND home.bg_cutting_smv_master.fab_type=home.fab_cut_master.item_name
    where home.bg_cutting_plan_master.active_flag=1 AND bg_cutting_plan_master.process=1 AND home.bg_cutting_plan_master.id=$lstid";
    
    
    $$sttimeresult = $db->query($sttime);
    $rowsttime = $bodb->fall($$sttimeresult); 
    $time1=$rowsttime[0]['end_time'];  
    
    $process=2;
    
    $sqlmaster = "INSERT INTO `home`.`bg_cutting_plan_master` (
	date,
 style,
fab_type,
cut_no,
table_no,
process,
hours,
start_time,
no_of_workers,
layers,
cut_id,
divid,
inserted_by)
         VALUES
                ('" . $date1 . "',
                 '" . $style . "',
                '" . $fab_type . "',
                '" . $cut_num . "',
                '" . $table . "',
                '".$process."',
                '".$hours."',
                '".$time1."',
                '".$workers."',
                '".$fls."',
                '".$cutid."',    
                '".$divid."',    
                '".$user_number."')";

    $resultmaster = $db->query($sqlmaster);
        
    if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
    }
    
    
    
    
     function get_size_ranges_grid_pw_master_plan($style_no,$pw,$fab) {  

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
        
$sql = "SELECT
home.sd_pwo_data.id,
home.sd_pwo_data.pwo_id,
home.sd_pwo_data.size_id,
sd_pwo_data.order_qty,
sd_pwo_data.cut_qty,
sd_pwo_data.vcp,
ROUND((sd_pwo_data.cut_qty/sd_pwo_data.vcp)*sd_pwo_data.vcp) as vcq,
ef.production_buyer_size_master.buyer_size_range_size,
CTTL.cut_qty-ACT.pcs as to_cut,
GREATEST(LEAST((ACT.pcs-(CTTL.cut_qty-sd_pwo_data.cut_qty)),sd_pwo_data.cut_qty),0) as act_pcs,
GREATEST(LEAST((PLAN.dp-(CTTL.cut_qty-sd_pwo_data.cut_qty)),sd_pwo_data.cut_qty),0) as plan_pcs
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
INNER JOIN ef.production_buyer_size_master ON home.sd_pwo_data.size_id = ef.production_buyer_size_master.id
LEFT OUTER JOIN (SELECT
SUM(fab_cut_master.actual_fly_no * fab_size_ratio_cut_master.ratio) as pcs,
fab_size_ratio_cut_master.size_id
FROM
fab_cut_master
INNER JOIN fab_size_ratio_cut_master ON fab_cut_master.cut_id = fab_size_ratio_cut_master.cut_id
where fab_cut_master.style_id ='$style_no'
AND fab_cut_master.actual_fly_no >0
AND fab_cut_master.item_name='$fab'
GROUP BY fab_size_ratio_cut_master.size_id
) ACT ON ACT.size_id=home.sd_pwo_data.size_id

LEFT OUTER JOIN (SELECT
fab_size_ratio_cut_master.size_id,
SUM(bg_cutting_plan_master.layers*fab_size_ratio_cut_master.ratio) as dp
FROM
bg_cutting_plan_master
INNER JOIN fab_size_ratio_cut_master ON bg_cutting_plan_master.cut_no = fab_size_ratio_cut_master.cut_id
where bg_cutting_plan_master.layers>0
AND bg_cutting_plan_master.process=2
AND bg_cutting_plan_master.style='$style_no'
AND bg_cutting_plan_master.fab_type='$fab'
GROUP BY fab_size_ratio_cut_master.size_id) PLAN ON PLAN.size_id=home.sd_pwo_data.size_id

LEFT OUTER JOIN (SELECT
SUM(sd_pwo_data.cut_qty) as cut_qty,
home.sd_pwo_data.size_id
FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
INNER JOIN ef.production_buyer_size_master ON home.sd_pwo_data.size_id = ef.production_buyer_size_master.id
INNER JOIN (SELECT
sd_pwo_master.pwo_id as pwid
FROM
sd_pwo_master
where sd_pwo_master.style_id ='$style_no'
AND sd_pwo_master.pwo_id <='$pw') PWI ON PWI.pwid=home.sd_pwo_data.pwo_id
WHERE
home.sd_pwo_master.style_id ='$style_no' and
sd_pwo_master.active_flag=1
GROUP BY home.sd_pwo_data.size_id) CTTL ON CTTL.size_id=home.sd_pwo_data.size_id

WHERE
home.sd_pwo_master.style_id ='$style_no' and
home.sd_pwo_data.pwo_id ='$pw' and 
sd_pwo_master.active_flag=1
ORDER BY
production_buyer_size_master.sort_id";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
    
    
    
    
function copy_marker_plan($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $factory = $_SESSION['Location'];
         
$cutnum="INSERT INTO fab_cut_master(fly_no,style_id,bundle_qty
,item_name,cut_number,flag,inserted_date)
SELECT
fab_cut_master.fly_no,
'$s2' as style_id,
fab_cut_master.bundle_qty,
fab_cut_master.item_name,
fab_cut_master.cut_number,
0 as flag,
NOW() inserted_date
FROM
fab_cut_master
where fab_cut_master.style_id='$s1'
ORDER BY fab_cut_master.item_name,
fab_cut_master.cut_number";

        $cutresult = $db->query($cutnum);
 
   $sqlmaster = "SELECT
CID.id as cut_id,
fab_size_ratio_cut_master.size_id,
fab_size_ratio_cut_master.ratio
FROM
fab_size_ratio_cut_master
INNER JOIN (SELECT
fab_cut_master.cut_id,
fc.cut_id as id
FROM
fab_cut_master
INNER JOIN fab_cut_master fc ON fc.cut_number=fab_cut_master.cut_number AND fc.item_name=fab_cut_master.item_name
AND fc.item_name=fab_cut_master.item_name
AND fc.style_id='".$s2."'
where fab_cut_master.style_id='".$s1."') CID ON CID.cut_id=fab_size_ratio_cut_master.cut_id";

    $resultmaster = $db->query($sqlmaster);
        
    if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $resultmaster2;
         
            
}   

    function get_cut_num($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $date = $this->getDate();
$sql = "SELECT
RD.val,
fab_cut_master.cut_id,
fab_cut_master.cut_number,
ROUND((IFNULL(fab_cut_master.marker_length,0) / 0.0277778) + IFNULL(fab_cut_master.marker_length_inch,0),0) as len_inches
FROM
fab_cut_master
LEFT OUTER JOIN(SELECT DISTINCT
fab_size_ratio_cut_master.cut_id
FROM
fab_size_ratio_cut_master) ratio_data ON fab_cut_master.cut_id=ratio_data.cut_id
LEFT OUTER JOIN
(SELECT
GROUP_CONCAT(CONCAT(ef.production_buyer_size_master.buyer_size_range_size,' : ',home.fab_size_ratio_cut_master.ratio,' | ') ORDER BY production_buyer_size_master.sort_id)   as val,
home.fab_size_ratio_cut_master.cut_id FROM
home.fab_size_ratio_cut_master
INNER JOIN ef.production_buyer_size_master ON home.fab_size_ratio_cut_master.size_id = ef.production_buyer_size_master.id
where home.fab_size_ratio_cut_master.ratio > 0
GROUP BY home.fab_size_ratio_cut_master.cut_id) RD ON RD.cut_id=fab_cut_master.cut_id
WHERE
(fab_cut_master.marker_name IS NOT NULL OR
fab_cut_master.marker_length IS NOT NULL OR
fab_cut_master.marker_length_inch IS NOT NULL) AND ratio_data.cut_id IS NOT NULL AND
fab_cut_master.style_id = '".$style."' AND fab_cut_master.item_name = '".$fab_type."' ";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

    
    
      
      function save_cad_pln($data) {

        $db = self::connect();
        $bodb = self::bo();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
        $cutnum="SELECT
IFNULL(MAX(bg_cutting_plan_master.cut_id),0)+1 as cut_id
FROM
bg_cutting_plan_master
where bg_cutting_plan_master.active_flag=1
AND bg_cutting_plan_master.style='".$style."'
AND bg_cutting_plan_master.fab_type='".$fab."'";

        $cutresult = $db->query($cutnum);
        $rowcut = $bodb->fall($cutresult); 
        $cutid=$rowcut[0]['cut_id']; 
        
        
$sql = "INSERT INTO `home`.`bg_cutting_plan_master` (
	`style`,
	`fab_type`,
	`cut_no`,
	`process`,
	`layers`,
	`cut_id`,
	`inserted_by`,
	`active_flag`,
	`cad_plan`
)
VALUES
	('".$style."','".$fab."','".$cut_no."','1','".$layers."','".$cutid."','".$userID."','1','1');";
        $result = $db->query($sql);
       
        return $result;
    }   
    
    
    
     function delete_cad_pln($data) {

        $db = self::connect();
        $bodb = self::bo();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
        $sqlcid="SELECT bg_cutting_plan_master.id FROM 
bg_cutting_plan_master
INNER JOIN 
(SELECT
bg_cutting_plan_master.style,
bg_cutting_plan_master.fab_type,
bg_cutting_plan_master.cut_id
FROM
bg_cutting_plan_master
where bg_cutting_plan_master.id='".$cut_id."') CP 
ON CP.style=bg_cutting_plan_master.style
AND CP.fab_type=bg_cutting_plan_master.fab_type 
AND CP.cut_id=bg_cutting_plan_master.cut_id 
AND bg_cutting_plan_master.active_flag=1";
$resultct = $db->query($sqlcid);
$cids= $bodb->fall($resultct);

 foreach ($cids as $cut_id)


 {      
        
        $sql = "UPDATE `home`.`bg_cutting_plan_master` SET `active_flag` = 0 where `home`.`bg_cutting_plan_master`.id='".$cut_id[id]."' and `date` IS NULL";
        $result = $db->query($sql);
        
        
 }     
        if($db->affected_rows==0)
        {
           $result=0;
        }
        else
        {
          $result=1;  
        }    
       
        return $result;
    }
    
    
        
     function set_hold($data) {

        $db = self::connect();
        $bodb = self::bo();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
      
        $sql = "UPDATE `home`.`bg_cutting_plan_master` SET `hold_flag` = 1 where `home`.`bg_cutting_plan_master`.id='".$cut_id."' and `date` IS NULL";
        $result = $db->query($sql);
     
        if($db->affected_rows==0)
        {
           $result=0;
        }
        else
        {
          $result=1;  
        }    
       
        return $result;
    }
    
     function save_day_pln($data) {

        $db = self::connect();
        $bodb = self::bo();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
        
        
         $sqlcid="SELECT bg_cutting_plan_master.id FROM 
bg_cutting_plan_master
INNER JOIN 
(SELECT
bg_cutting_plan_master.style,
bg_cutting_plan_master.fab_type,
bg_cutting_plan_master.cut_id
FROM
bg_cutting_plan_master
where bg_cutting_plan_master.id='".$cut_id."') CP 
ON CP.style=bg_cutting_plan_master.style
AND CP.fab_type=bg_cutting_plan_master.fab_type 
AND CP.cut_id=bg_cutting_plan_master.cut_id 
AND bg_cutting_plan_master.active_flag=1";
$resultct = $db->query($sqlcid);
$cids= $bodb->fall($resultct);

 foreach ($cids as $cut_id)
 {      
        
        
        $sql = "UPDATE `home`.`bg_cutting_plan_master` SET `layers` = '".$planned_fly."',`date` ='".$planned_date."'  where `home`.`bg_cutting_plan_master`.id='".$cut_id[id]."'";
        $result = $db->query($sql);

 }        
        return $result;
    }
   
    function save_table_plan($data) {
        $db = self::connect();
        $bodb = self::bo();
        $date = $this->getDate();
        $user_number = $_SESSION['Number'];
        extract($data);
        
$sqlcid="SELECT bg_cutting_plan_master.id FROM 
bg_cutting_plan_master
INNER JOIN 
(SELECT
bg_cutting_plan_master.style,
bg_cutting_plan_master.fab_type,
bg_cutting_plan_master.cut_id
FROM
bg_cutting_plan_master
where bg_cutting_plan_master.id='".$cid."') CP 
ON CP.style=bg_cutting_plan_master.style
AND CP.fab_type=bg_cutting_plan_master.fab_type 
AND CP.cut_id=bg_cutting_plan_master.cut_id 
AND bg_cutting_plan_master.active_flag=1";
$resultct = $db->query($sqlcid);
$cids= $bodb->fall($resultct);       

   if(sizeof($cids) <= 1)
       
   {
        
     $sqlmaster = "INSERT INTO `home`.`bg_cutting_plan_master` (
    `date`,
    `style`,
    `fab_type`,
    `cut_no`,
    `table_no`,
    `process`,
    `start_time`,
    `hours`,
    `no_of_workers`,
    `layers`,
    `cut_id`,
    `inserted_by`,
    `sequence`,
    `active_flag`,
    `divid`,
    `cad_plan`,
     pn_id
)
(SELECT
'$dt' as date,
bg_cutting_plan_master.style,
bg_cutting_plan_master.fab_type,
bg_cutting_plan_master.cut_no,
'".$tbl."' as table_no,
2 as process,
bg_cutting_plan_master.start_time,
bg_cutting_plan_master.hours,
bg_cutting_plan_master.no_of_workers,
bg_cutting_plan_master.layers,
bg_cutting_plan_master.cut_id,
bg_cutting_plan_master.inserted_by,
bg_cutting_plan_master.sequence,
bg_cutting_plan_master.active_flag,
bg_cutting_plan_master.divid,
bg_cutting_plan_master.cad_plan,
bg_cutting_plan_master.id
FROM
bg_cutting_plan_master
where id='".$cid."'
)";

        $resultmaster = $db->query($sqlmaster);
     
     
}        
        
 foreach ($cids as $cut_id)
 { 


$sql2="UPDATE bg_cutting_plan_master 
SET bg_cutting_plan_master.date='$dt',bg_cutting_plan_master.table_no='$tbl'
WHERE bg_cutting_plan_master.id='".$cut_id[id]."'";   
 
        $resultmaster = $db->query($sql2);

 }        
        if ($resultmaster = 'true') {
            $resultmaster2 = 1;
        } else {
            $resultmaster2 = 0;
        }
        return $sqlcid;
    }
    
      function save_set_cut($data) {

        $db = self::connect();
        $bodb = self::bo();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
        
        
         $sqlcid="SELECT bg_cutting_plan_master.id FROM 
bg_cutting_plan_master
INNER JOIN 
(SELECT
bg_cutting_plan_master.style,
bg_cutting_plan_master.fab_type,
bg_cutting_plan_master.cut_id
FROM
bg_cutting_plan_master
where bg_cutting_plan_master.id='".$cut_id."') CP 
ON CP.style=bg_cutting_plan_master.style
AND CP.fab_type=bg_cutting_plan_master.fab_type 
AND CP.cut_id=bg_cutting_plan_master.cut_id 
AND bg_cutting_plan_master.active_flag=1";
$resultct = $db->query($sqlcid);
$cids= $bodb->fall($resultct);

 foreach ($cids as $cut_id)
 {      
        
        
        $sql = "UPDATE `home`.`bg_cutting_plan_master` SET `cut` =1  where `home`.`bg_cutting_plan_master`.id='".$cut_id[id]."'";
        $result = $db->query($sql);

 }        
        return $result;
    }
    

    function save_set_print($data) {

        $db = self::connect();
        $bodb = self::bo();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();
        
        
         $sqlcid="SELECT bg_cutting_plan_master.id FROM 
bg_cutting_plan_master
INNER JOIN 
(SELECT
bg_cutting_plan_master.style,
bg_cutting_plan_master.fab_type,
bg_cutting_plan_master.cut_id
FROM
bg_cutting_plan_master
where bg_cutting_plan_master.id='".$cut_id."') CP 
ON CP.style=bg_cutting_plan_master.style
AND CP.fab_type=bg_cutting_plan_master.fab_type 
AND CP.cut_id=bg_cutting_plan_master.cut_id 
AND bg_cutting_plan_master.active_flag=1";
$resultct = $db->query($sqlcid);
$cids= $bodb->fall($resultct);

 foreach ($cids as $cut_id)
 {      
        
        
        $sql = "UPDATE `home`.`bg_cutting_plan_master` SET `print` =1  where `home`.`bg_cutting_plan_master`.id='".$cut_id[id]."'";
        $result = $db->query($sql);

 }        
        return $result;
    }


function get_style_items_fab($STYLE_NAME,$style_no) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
             $temp = explode('::',$STYLE_NAME);
             $temp=$temp[0];   
             
$sqlmaster = "SELECT
ifnull(final_data.complete_status,'Pending') as complete_status,

all_data.style,
all_data.erp_fab_item,
all_data.description,
all_data.grn,
all_data.booked,
all_data.YY,
all_data.ctble_grn,
all_data.ctble_booked,
OD.order_qty,




CONCAT(ROUND((all_data.ctble_booked/OD.order_qty)*100,2),' %') as booked_per,
CONCAT(ROUND((all_data.ctble_grn/OD.order_qty)*100,2),' %') as grn_per

FROM(
SELECT
fabric_aut_master.style,
fabric_aut_master.erp_fab_item,
fabric_aut_master.description,
ROUND(IFNULL(GRN.tag_length,0),0) as grn,
ROUND(BK.booked) as booked,
ROUND(YY.YY,4) as YY,
ROUND(IFNULL(GRN.tag_length,0)/YY.YY) as ctble_grn,
ROUND(IFNULL(BK.booked,0)/YY.YY) as ctble_booked
FROM
fabric_aut_master



LEFT OUTER JOIN (SELECT
SUM(packing_weight_list_master.tag_length) as tag_length,
packing_weight_list_master.internal_fabric_type,
packing_weight_list_master.style
FROM
packing_weight_list_master
where packing_weight_list_master.style='$style_no'
GROUP BY packing_weight_list_master.internal_fabric_type
) GRN ON  GRN.style=fabric_aut_master.style
AND GRN.internal_fabric_type=fabric_aut_master.erp_fab_item

LEFT OUTER JOIN (SELECT
fab_cut_master.item_name,
SUM((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (fab_cut_master.fly_no))/SUM(QTY.qty*(fab_cut_master.fly_no)) as YY 
FROM
fab_cut_master
INNER JOIN (SELECT
fab_size_ratio_cut_master.cut_id,
SUM(fab_size_ratio_cut_master.ratio) qty
FROM
fab_size_ratio_cut_master
GROUP BY fab_size_ratio_cut_master.cut_id) QTY ON QTY.cut_id=fab_cut_master.cut_id
where 
fab_cut_master.style_id='$style_no'
GROUP BY 
fab_cut_master.item_name
) YY ON YY.item_name=fabric_aut_master.erp_fab_item



LEFT OUTER JOIN (SELECT
CONCAT(miami_erp.twowaybooking.Description,' ',miami_erp.twowaybooking.Colour
,' ',miami_erp.twowaybooking.`Quality Reference`) as fabric,
SUM(CASE WHEN miami_erp.twowaybooking.Unit = 'YDS'
THEN
(miami_erp.twowaybooking.`Suggested Qty to Book`)
WHEN miami_erp.twowaybooking.Unit = 'MTRS'
THEN
(miami_erp.twowaybooking.`Suggested Qty to Book`*1.09361)
END)
as `booked`
FROM 
miami_erp.twowaybooking
where miami_erp.twowaybooking.Style LIKE '%".$temp."' 
GROUP BY miami_erp.twowaybooking.`Item Stroke No`,CONCAT(miami_erp.twowaybooking.Description,
' ',miami_erp.twowaybooking.Colour,' ',miami_erp.twowaybooking.`Quality Reference`)
,miami_erp.twowaybooking.Style) BK ON BK.fabric=fabric_aut_master.erp_fab_item
where 
fabric_aut_master.style='$style_no') all_data


LEFT JOIN (
SELECT
'1' as kk,
SUM(order_qty) as order_qty

FROM
home.sd_pwo_master
INNER JOIN home.sd_pwo_data ON home.sd_pwo_master.pwo_id = home.sd_pwo_data.pwo_id
WHERE
sd_pwo_master.style_id ='$style_no'
) OD ON OD.kk=1



LEFT OUTER JOIN (
SELECT 
(
	CASE
		WHEN (
		GROUP_CONCAT(DISTINCT final_data.complete_status)=1

		) THEN
			'completed'
		ELSE
			'pending'
		END
	) AS `complete_status`,
final_data.style,
final_data.internal_fabric_type as internal_fabric_type
FROM(
SELECT
all_data.complete_status,
all_data.internal_fabric_type,
all_data.style
FROM(
SELECT
packing_weight_list_master.style,
mis.pl_products.PRODUCT_NAME,
packing_weight_list_master.internal_fabric_type,
MAX(packing_weight_list_master.completed_date) AS `date`
FROM
packing_weight_list_master
LEFT OUTER JOIN mis.pl_products ON packing_weight_list_master.style=mis.pl_products.PRODUCT_ID
WHERE
packing_weight_list_master.complete_status='1'
GROUP BY
packing_weight_list_master.style,
packing_weight_list_master.internal_fabric_type) latest_data
LEFT OUTER JOIN (SELECT
packing_weight_list_master.style,
packing_weight_list_master.internal_fabric_type,
packing_weight_list_master.complete_status
FROM
packing_weight_list_master
WHERE
packing_weight_list_master.internal_fabric_type IS NOT NULL
GROUP BY
packing_weight_list_master.style,
packing_weight_list_master.internal_fabric_type
ORDER BY
packing_weight_list_master.style,
packing_weight_list_master.internal_fabric_type) all_data ON latest_data.style=all_data.style
GROUP BY
all_data.internal_fabric_type,
all_data.style) final_data


GROUP BY
final_data.style,
final_data.internal_fabric_type) final_data ON all_data.style=final_data.style AND
all_data.erp_fab_item=final_data.internal_fabric_type";
            
            
            $resultmaster = $db->query($sqlmaster);
            $sqlget_result =$bodb->fall($resultmaster);
            return $sqlget_result;
}
    




function change_pm($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlmaster = "UPDATE fab_cut_mcu_master fab_cut_master SET fab_cut_master.pm = '".$value."' WHERE fab_cut_master.cut_id = '".$cut_id."' ";
            $resultmaster = $db->query($sqlmaster);
            return $resultmaster;
}



function change_marker_length_inch($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlmaster = "UPDATE fab_cut_mcu_master fab_cut_master SET fab_cut_master.marker_length_inch = '".$value."' WHERE fab_cut_master.cut_id = '".$cut_id."' ";
            $resultmaster = $db->query($sqlmaster);
            return $resultmaster;
}


function change_marker_length_yard($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlmaster = "UPDATE fab_cut_mcu_master fab_cut_master SET fab_cut_master.marker_length = '".$value."' WHERE fab_cut_master.cut_id = '".$cut_id."' ";
            $resultmaster = $db->query($sqlmaster);
            return $resultmaster;
}

function change_efficiency($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlmaster = "UPDATE fab_cut_mcu_master fab_cut_master SET fab_cut_master.efficiency = '".$value."' WHERE fab_cut_master.cut_id = '".$cut_id."' ";
            $resultmaster = $db->query($sqlmaster);
            return $resultmaster;
}


function del_mcu($data) {
            $db = self::connect();
            $bodb=self::bo();
            $userID = $_SESSION['userid'];
            $date = $this->getDate();
            extract($data);
            $sqlmaster = "delete from fab_cut_mcu_master WHERE fab_cut_mcu_master.cut_id = '".$cut_id."' ";
            $resultmaster = $db->query($sqlmaster);
            return $resultmaster;
}
    
    
 }


?>
