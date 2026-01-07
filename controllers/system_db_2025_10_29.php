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
  
                              function get_bundle_issue_screen_qty_ttl() {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


        $sql = "SELECT
CONCAT(DAY(NOW()),'-',MONTHNAME(NOW()),'-',YEAR(NOW())) as date_now,
IFNULL(SUM(pms_pt.bundling_table.qty),0) as qty
FROM
pms_pt.bundle_issue_from_cutting
INNER JOIN pms_pt.bundling_table ON pms_pt.bundle_issue_from_cutting.barcode = pms_pt.bundling_table.barcode AND pms_pt.bundling_table.active_flag = 1
INNER JOIN pms_pt.final_tag_master ON pms_pt.bundle_issue_from_cutting.barcode = pms_pt.final_tag_master.id
INNER JOIN pms_pt.sd_cut_no_master ON pms_pt.final_tag_master.cut_no = pms_pt.sd_cut_no_master.cut_id
INNER JOIN mis.pl_products ON pms_pt.final_tag_master.style = mis.pl_products.PRODUCT_ID
WHERE
DATE(pms_pt.bundle_issue_from_cutting.added_on)=DATE(NOW()) AND
pms_pt.bundle_issue_from_cutting.active_flag=1  AND
sd_cut_no_master.location='Pitigala'


";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	                          function get_WIP_qty_ttl() {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


        $sql = "SELECT
SUM(ALL_DATA.bal_qty) AS QTY
FROM

(SELECT
SUBSTR(QTYS.line_no FROM 6 FOR 6) as line_no_NUM,
QTYS.line_no,
IFNULL(QTYS.bundle_issu_qty,'0') AS bundle_issu_qty,
IFNULL(BUNDLE.qty,'0') AS line_out_qty,
IFNULL(IFNULL(QTYS.bundle_issu_qty,'0') - IFNULL(BUNDLE.qty,'0'),'0') AS bal_qty
FROM
(SELECT
emp_selection_table.line_no,
SUM(bundling_table.qty) AS bundle_issu_qty
FROM
bundling_table
INNER JOIN bundle_issue_from_cutting ON bundling_table.barcode = bundle_issue_from_cutting.barcode
INNER JOIN emp_selection_table ON bundle_issue_from_cutting.issue_emp = emp_selection_table.emp_no
WHERE
DATE(bundle_issue_from_cutting.added_on) =DATE(NOW()) AND
bundle_issue_from_cutting.active_flag = '1' AND
emp_selection_table.module_name = 'bundling_issue' AND 
emp_selection_table.emp_no LIKE '%pt%'

GROUP BY
emp_selection_table.line_no )  QTYS 

LEFT OUTER JOIN(

SELECT
end_line_out.line_no,
Sum(end_line_out.active_flag) AS qty
FROM
end_line_out
WHERE
DATE(end_line_out.added_on) = DATE(NOW()) 
GROUP BY
end_line_out.line_no


)BUNDLE ON BUNDLE.line_no=QTYS.line_no)ALL_DATA



";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	

        
                      function get_bundle_screen_qty_ttl() {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


        $sql = "SELECT
Sum(bundling_table.qty) as qty,
CONCAT(DAY(NOW()),'-',MONTHNAME(NOW()),'-',YEAR(NOW())) as date_now
FROM
bundling_table

INNER JOIN pms_pt.final_tag_master ON pms_pt.bundling_table.barcode = pms_pt.final_tag_master.id
INNER JOIN pms_pt.sd_cut_no_master ON pms_pt.final_tag_master.cut_no = pms_pt.sd_cut_no_master.cut_id
INNER JOIN mis.pl_products ON pms_pt.sd_cut_no_master.style_no = mis.pl_products.PRODUCT_ID
INNER JOIN pms_pt.sd_style_part_master ON pms_pt.final_tag_master.style = pms_pt.sd_style_part_master.style_no AND pms_pt.final_tag_master.part_id = pms_pt.sd_style_part_master.part_id
INNER JOIN ef.production_buyer_size_master ON pms_pt.final_tag_master.size_id=production_buyer_size_master.id


WHERE
DATE(bundling_table.added_on)=DATE(NOW()) AND
bundling_table.active_flag=1 AND
sd_cut_no_master.location='Pitigala'

";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

    
function img_lib_display($data) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


           $sql = "SELECT
	tbl_smpl_confirm_in_lib.order_id, 
	tbl_smpl_confirm_in_lib.design_referance, 
	tbl_smpl_confirm_in_lib.buyer, 
	tbl_smpl_confirm_in_lib.department, 
	tbl_smpl_confirm_in_lib.seasion, 
	tbl_smpl_confirm_in_lib.item,
	tbl_smpl_confirm_in_lib.image
FROM
	sts.tbl_smpl_confirm_in_lib
GROUP BY
tbl_smpl_confirm_in_lib.order_id";




        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
		
	return $rowcol;
			
			
		
		
    }






























function get_line_out_screen_qty_ttl($date_selected) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT
            DATEDIFF((case when '$date_selected'=1 then DATE(NOW()) else DATE('$date_selected') END),NOW()) as date_mm,
CONCAT(DAY((case when '$date_selected'=1 then DATE(NOW()) else DATE('$date_selected') END)),'-',MONTHNAME((case when '$date_selected'=1 then DATE(NOW()) else DATE('$date_selected') END)),'-',YEAR((case when '$date_selected'=1 then DATE(NOW()) else DATE('$date_selected') END))) as date_now,
MAIN.line_no,
SUM(MAIN.good_qty)+SUM(MAIN.Repaired_qty) as good_qty,
 

SUM(MAIN.Reject_qty) as Reject_qty,
SUM(MAIN.Damage_qty) as Damage_qty,

round(SUM(MAIN.good_cm)) as good_cm,
round(SUM(MAIN.Reject_cm)) as Reject_cm,

round(SUM(MAIN.good_fob)) as good_fob,
round(SUM(MAIN.ttl_sah)) as ttl_sah


from
(
SELECT
CASED.PRODUCT_NAME,
CASED.PRODUCT_ID,
CASED.line_no,
CASED.type,
SUM(CASED.good_qty) as good_qty,
SUM(CASED.Reject_qty) as Reject_qty,
SUM(CASED.Damage_qty) as Damage_qty,
SUM(CASED.Repaired_qty) as Repaired_qty,

(pl_product_user_defined_values.cm_rate/1000) as cm_rate,
(pl_product_user_defined_values.realsmv/1000) as smv_rate,

(pl_product_user_defined_values.cm_rate/1000)*(SUM(CASED.good_qty)+SUM(CASED.Repaired_qty)) as good_cm,
(pl_product_user_defined_values.cm_rate/1000)*SUM(CASED.Reject_qty) as Reject_cm,


(FOB.fob)*(SUM(CASED.good_qty)+SUM(CASED.Repaired_qty)) as good_fob,

((pl_product_user_defined_values.realsmv/1000)*(SUM(CASED.good_qty)+SUM(CASED.Repaired_qty)))/60 as ttl_sah

FROM(

SELECT
pms_pt.end_line_out.id,
mis.pl_products.PRODUCT_NAME,
pl_products.PRODUCT_ID,
pms_pt.end_line_out.barcode,
pms_pt.end_line_out.emp_no,
pms_pt.end_line_out.line_no,
pms_pt.end_line_out.type,
(CASE WHEN pms_pt.end_line_out.type IN ('Good') THEN pms_pt.end_line_out.active_flag ELSE 0 END) as good_qty,
(CASE WHEN pms_pt.end_line_out.type='Reject' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Reject_qty,
(CASE WHEN pms_pt.end_line_out.type='Repaired' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Repaired_qty,
(CASE WHEN pms_pt.end_line_out.type='Damage' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Damage_qty
FROM
pms_pt.end_line_out
INNER JOIN pms_pt.final_tag_master ON pms_pt.end_line_out.barcode = pms_pt.final_tag_master.id
INNER JOIN mis.pl_products ON pms_pt.final_tag_master.style = mis.pl_products.PRODUCT_ID
WHERE
pms_pt.end_line_out.active_flag != 0 AND
DATE(end_line_out.added_on) = (case when '$date_selected'=1 then DATE(NOW()) else DATE('$date_selected') END) AND
pms_pt.end_line_out.complet_flag=1
)CASED
INNER JOIN mis.pl_product_user_defined_values ON CASED.PRODUCT_ID=pl_product_user_defined_values.PRODUCT_ID
LEFT OUTER JOIN (SELECT
mis.pl_orders.PRODUCT_ID,
(mis.pl_orders.SELL_PRICE_X1000/1000) as fob
FROM
mis.pl_orders
GROUP BY
mis.pl_orders.PRODUCT_ID)FOB ON FOB.PRODUCT_ID=CASED.PRODUCT_ID


GROUP BY
CASED.PRODUCT_ID,
CASED.line_no)MAIN
";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

                    function get_day_cm_sah($data) {

        $db = self::connect();
        $bodb = self::bo();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

        
                
                $check_sql = "SELECT
ALL_DATE.date_now,
ALL_DATE.date_yesterday,
ALL_DATE.date_month_first,

CONCAT(DAY(ALL_DATE.date_month_first),'-',MONTHNAME(ALL_DATE.date_month_first),' to ',DAY(ALL_DATE.date_yesterday),'-',MONTHNAME(ALL_DATE.date_yesterday)) as dates_range


FROM(

SELECT

DATE(NOW()) as date_now,

CASE when DAYNAME(NOW())='Monday' THEN date(ADDDATE(NOW(),INTERVAL -2 DAY)) ELSE
date(ADDDATE(NOW(),INTERVAL -1 DAY)) END as date_yesterday,

CASE when DAYNAME(NOW())='Monday' THEN DATE_FORMAT(ADDDATE(NOW(),INTERVAL -1 DAY) ,'%Y-%m-01') ELSE
DATE_FORMAT(ADDDATE(NOW(),INTERVAL -1 DAY) ,'%Y-%m-01') END as date_month_first

)ALL_DATE";


        $result_check = $db->query($check_sql);
        $rowcol = $bodb->fall($result_check);
        $date_yesterday = $rowcol[0]['date_yesterday'];
        $date_month_first = $rowcol[0]['date_month_first'];
        
        

        $sql = "SELECT

ALL_DATA.factory,
Round(Sum(ALL_DATA.act_cm)) as act_cm,
Round(Sum(ALL_DATA.plan_cm)) as plan_cm,
Round(Sum(ALL_DATA.cm_var)) as cm_var,

Round(Sum(ALL_DATA.act_sah)) as act_sah,
Round(Sum(ALL_DATA.plan_sah)) as plan_sah,
Round(Sum(ALL_DATA.sah_var)) as sah_var,

Round(Sum(ALL_DATA.act_qty)) as act_qty,
Round(Sum(ALL_DATA.plan_qty)) as plan_qty,
Round(Sum(ALL_DATA.pcs_var)) as pcs_var,

ROUND((Round(Sum(ALL_DATA.act_cm))/Round(Sum(ALL_DATA.plan_cm)))*100) as cm_ach,

CASE 
WHEN ROUND((Round(Sum(ALL_DATA.act_cm))/Round(Sum(ALL_DATA.plan_cm)))*100) >= 100 THEN '#008000'
WHEN ROUND((Round(Sum(ALL_DATA.act_cm))/Round(Sum(ALL_DATA.plan_cm)))*100) >= 85 THEN '#ff5d00'
WHEN ROUND((Round(Sum(ALL_DATA.act_cm))/Round(Sum(ALL_DATA.plan_cm)))*100) < 85 THEN '#ff1500'
END as cm_ach_colour_code,


CASE 
WHEN ROUND((Round(Sum(ALL_DATA.act_sah))/Round(Sum(ALL_DATA.plan_sah)))*100) >= 100 THEN '#008000'
WHEN ROUND((Round(Sum(ALL_DATA.act_sah))/Round(Sum(ALL_DATA.plan_sah)))*100) >= 85 THEN '#ff5d00'
WHEN ROUND((Round(Sum(ALL_DATA.act_sah))/Round(Sum(ALL_DATA.plan_sah)))*100) < 85 THEN '#ff1500'
END as sah_ach_colour_code,

ROUND((Round(Sum(ALL_DATA.act_sah))/Round(Sum(ALL_DATA.plan_sah)))*100) as sah_ach




FROM
(
SELECT
'Pitigala' as factory,
MAIN.line,
MAIN.style_code,
IFNULL((ifnull(ACT.qty,0)*ifnull(CM_SMV_PLAN.cm,CM_SMV_FR.cm_rate)),0) as act_cm,
IFNULL((ifnull(PLAN.qty,0)*ifnull(CM_SMV_PLAN.cm,CM_SMV_FR.cm_rate)),0) as plan_cm,
IFNULL(((ifnull(ACT.qty,0)*ifnull(CM_SMV_PLAN.cm,CM_SMV_FR.cm_rate))-(ifnull(PLAN.qty,0)*ifnull(CM_SMV_PLAN.cm,CM_SMV_FR.cm_rate))),0) as cm_var,

IFNULL((ifnull(ACT.qty,0)*ifnull(CM_SMV_PLAN.smv,CM_SMV_FR.smv)),0)/60 as act_sah,
IFNULL((ifnull(PLAN.qty,0)*ifnull(CM_SMV_PLAN.smv,CM_SMV_FR.smv)),0)/60 as plan_sah,
IFNULL(((ifnull(ACT.qty,0)*ifnull(CM_SMV_PLAN.smv,CM_SMV_FR.smv))-(ifnull(PLAN.qty,0)*ifnull(CM_SMV_PLAN.smv,CM_SMV_FR.smv))),0)/60 as sah_var,

IFNULL(ACT.qty,0) as act_qty,
IFNULL(PLAN.qty,0) as plan_qty,
IFNULL((ifnull(ACT.qty,0)-ifnull(PLAN.qty,0)),0) as pcs_var


FROM(
SELECT
'Plan' as type,
production_plan_master.factory,
production_plan_master.line,
production_plan_master.style_code,
production_plan_master.qty,
Date(production_plan_master.date) as dates
FROM
mis.production_plan_master
WHERE
DATE(production_plan_master.date) >= DATE('".$date_yesterday."') and
DATE(production_plan_master.date) <= DATE('".$date_yesterday."') and
production_plan_master.factory = 'Pitigala'


UNION ALL

SELECT

'Act' as type,
CCL.GROUP_NAME as factory,
CCL.ROW_NAME as line,
CCL.PRODUCT_NAME as style_code,
Sum(CCL.qty_sew) as qty,
CCL.dates

FROM(
SELECT
pl_plan_updates.ORDER_ID,
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) AS dates,
Sum(pl_plan_updates.UPDATE_QTY) AS qty_sew,
SUBSTR(pl_plan_rows.ROW_NAME,5) as ROW_NAME,
pl_plan_groups.GROUP_NAME,
pl_products.PRODUCT_NAME
FROM
mis.pl_plan_updates
INNER JOIN mis.pl_plan_rows ON pl_plan_updates.ROW_ID = pl_plan_rows.ROW_ID
INNER JOIN mis.pl_plan_groups ON pl_plan_updates.GROUP_ID = pl_plan_groups.GROUP_ID
INNER JOIN mis.pl_orders ON pl_plan_updates.ORDER_ID = pl_orders.ORDER_ID
INNER JOIN mis.pl_products ON pl_orders.PRODUCT_ID = pl_products.PRODUCT_ID
WHERE
pl_plan_updates.LC_ID = 0 AND
pl_plan_updates.UPDATE_QTY != 0 AND
pl_plan_groups.GROUP_NAME = 'Pitigala' and
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) >= DATE('".$date_yesterday."') AND
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) <= DATE('".$date_yesterday."')
GROUP by
pl_plan_updates.UPDATE_ID)CCL
GROUP BY
CCL.GROUP_NAME,
CCl.ROW_NAME,
CCL.PRODUCT_NAME,
CCL.dates

)MAIN

LEFT OUTER JOIN (SELECT
'Plan' as type,
production_plan_master.factory,
production_plan_master.line,
production_plan_master.style_code,
Sum(production_plan_master.qty) as qty,
Date(production_plan_master.date) as dates
FROM
mis.production_plan_master
WHERE
DATE(production_plan_master.date) >= DATE('".$date_yesterday."') and
DATE(production_plan_master.date) <= DATE('".$date_yesterday."') and
production_plan_master.factory = 'Pitigala'
GROUP BY
production_plan_master.line,
production_plan_master.style_code
)PLAN ON PLAN.line = MAIN.line AND PLAN.style_code = MAIN.style_code

LEFT OUTER JOIN (
SELECT

'Act' as type,
CCL.GROUP_NAME as factory,
CCL.ROW_NAME as line,
CCL.PRODUCT_NAME as style_code,
Sum(CCL.qty_sew) as qty

FROM(
SELECT
pl_plan_updates.ORDER_ID,
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) AS dates,
Sum(pl_plan_updates.UPDATE_QTY) AS qty_sew,
SUBSTR(pl_plan_rows.ROW_NAME,5) as ROW_NAME,
pl_plan_groups.GROUP_NAME,
pl_products.PRODUCT_NAME
FROM
mis.pl_plan_updates
INNER JOIN mis.pl_plan_rows ON pl_plan_updates.ROW_ID = pl_plan_rows.ROW_ID
INNER JOIN mis.pl_plan_groups ON pl_plan_updates.GROUP_ID = pl_plan_groups.GROUP_ID
INNER JOIN mis.pl_orders ON pl_plan_updates.ORDER_ID = pl_orders.ORDER_ID
INNER JOIN mis.pl_products ON pl_orders.PRODUCT_ID = pl_products.PRODUCT_ID
WHERE
pl_plan_updates.LC_ID = 0 AND
pl_plan_updates.UPDATE_QTY != 0 AND
pl_plan_groups.GROUP_NAME = 'Pitigala' and
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) >= DATE('".$date_yesterday."') AND
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) <= DATE('".$date_yesterday."')
GROUP by
pl_plan_updates.UPDATE_ID)CCL
GROUP BY
CCL.GROUP_NAME,
CCl.ROW_NAME,
CCL.PRODUCT_NAME
)ACT ON ACT.line = MAIN.line AND ACT.style_code = MAIN.style_code

LEFT OUTER JOIN (SELECT
production_plan_master.style_code,
production_plan_master.cm,
production_plan_master.smv
FROM
mis.production_plan_master
WHERE
DATE(production_plan_master.date) >= DATE('".$date_yesterday."') and
DATE(production_plan_master.date) <= DATE('".$date_yesterday."') and
production_plan_master.factory = 'Pitigala'
GROUP BY
production_plan_master.style_code
)CM_SMV_PLAN ON CM_SMV_PLAN.style_code = MAIN.style_code

LEFT OUTER JOIN (SELECT
pl_products.PRODUCT_ID,
pl_products.PRODUCT_NAME,
pl_product_user_defined_values.cm_rate/1000 as cm_rate,
pl_product_user_defined_values.realsmv/1000 as smv
FROM
mis.pl_products
INNER JOIN mis.pl_product_user_defined_values ON pl_products.PRODUCT_ID = pl_product_user_defined_values.PRODUCT_ID
)CM_SMV_FR ON CM_SMV_FR.PRODUCT_NAME = MAIN.style_code


GROUP BY
MAIN.line,
MAIN.style_code)ALL_DATA
";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

    
                 function get_mtd_cm_sah($data) {

        $db = self::connect();
        $bodb = self::bo();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

        
                
                $check_sql = "SELECT
ALL_DATE.date_now,
ALL_DATE.date_yesterday,
ALL_DATE.date_month_first,

CONCAT(DAY(ALL_DATE.date_month_first),'-',MONTHNAME(ALL_DATE.date_month_first),' to ',DAY(ALL_DATE.date_yesterday),'-',MONTHNAME(ALL_DATE.date_yesterday)) as dates_range


FROM(

SELECT

DATE(NOW()) as date_now,

CASE when DAYNAME(NOW())='Monday' THEN date(ADDDATE(NOW(),INTERVAL -2 DAY)) ELSE
date(ADDDATE(NOW(),INTERVAL -1 DAY)) END as date_yesterday,

CASE when DAYNAME(NOW())='Monday' THEN DATE_FORMAT(ADDDATE(NOW(),INTERVAL -1 DAY) ,'%Y-%m-01') ELSE
DATE_FORMAT(ADDDATE(NOW(),INTERVAL -1 DAY) ,'%Y-%m-01') END as date_month_first

)ALL_DATE";


        $result_check = $db->query($check_sql);
        $rowcol = $bodb->fall($result_check);
        $date_yesterday = $rowcol[0]['date_yesterday'];
        $date_month_first = $rowcol[0]['date_month_first'];
        
        

        $sql = "SELECT

ALL_DATA.factory,
Round(Sum(ALL_DATA.act_cm)) as act_cm,
Round(Sum(ALL_DATA.plan_cm)) as plan_cm,
Round(Sum(ALL_DATA.cm_var)) as cm_var,

Round(Sum(ALL_DATA.act_sah)) as act_sah,
Round(Sum(ALL_DATA.plan_sah)) as plan_sah,
Round(Sum(ALL_DATA.sah_var)) as sah_var,

Round(Sum(ALL_DATA.act_qty)) as act_qty,
Round(Sum(ALL_DATA.plan_qty)) as plan_qty,
Round(Sum(ALL_DATA.pcs_var)) as pcs_var,

ROUND((Round(Sum(ALL_DATA.act_cm))/Round(Sum(ALL_DATA.plan_cm)))*100) as cm_ach,

CASE 
WHEN ROUND((Round(Sum(ALL_DATA.act_cm))/Round(Sum(ALL_DATA.plan_cm)))*100) >= 100 THEN '#008000'
WHEN ROUND((Round(Sum(ALL_DATA.act_cm))/Round(Sum(ALL_DATA.plan_cm)))*100) >= 85 THEN '#ff5d00'
WHEN ROUND((Round(Sum(ALL_DATA.act_cm))/Round(Sum(ALL_DATA.plan_cm)))*100) < 85 THEN '#ff1500'
END as cm_ach_colour_code,


CASE 
WHEN ROUND((Round(Sum(ALL_DATA.act_sah))/Round(Sum(ALL_DATA.plan_sah)))*100) >= 100 THEN '#008000'
WHEN ROUND((Round(Sum(ALL_DATA.act_sah))/Round(Sum(ALL_DATA.plan_sah)))*100) >= 85 THEN '#ff5d00'
WHEN ROUND((Round(Sum(ALL_DATA.act_sah))/Round(Sum(ALL_DATA.plan_sah)))*100) < 85 THEN '#ff1500'
END as sah_ach_colour_code,

ROUND((Round(Sum(ALL_DATA.act_sah))/Round(Sum(ALL_DATA.plan_sah)))*100) as sah_ach




FROM
(
SELECT
'Pitigala' as factory,
MAIN.line,
MAIN.style_code,
IFNULL((ifnull(ACT.qty,0)*ifnull(CM_SMV_PLAN.cm,CM_SMV_FR.cm_rate)),0) as act_cm,
IFNULL((ifnull(PLAN.qty,0)*ifnull(CM_SMV_PLAN.cm,CM_SMV_FR.cm_rate)),0) as plan_cm,
IFNULL(((ifnull(ACT.qty,0)*ifnull(CM_SMV_PLAN.cm,CM_SMV_FR.cm_rate))-(ifnull(PLAN.qty,0)*ifnull(CM_SMV_PLAN.cm,CM_SMV_FR.cm_rate))),0) as cm_var,

IFNULL((ifnull(ACT.qty,0)*ifnull(CM_SMV_PLAN.smv,CM_SMV_FR.smv)),0)/60 as act_sah,
IFNULL((ifnull(PLAN.qty,0)*ifnull(CM_SMV_PLAN.smv,CM_SMV_FR.smv)),0)/60 as plan_sah,
IFNULL(((ifnull(ACT.qty,0)*ifnull(CM_SMV_PLAN.smv,CM_SMV_FR.smv))-(ifnull(PLAN.qty,0)*ifnull(CM_SMV_PLAN.smv,CM_SMV_FR.smv))),0)/60 as sah_var,

IFNULL(ACT.qty,0) as act_qty,
IFNULL(PLAN.qty,0) as plan_qty,
IFNULL((ifnull(ACT.qty,0)-ifnull(PLAN.qty,0)),0) as pcs_var


FROM(
SELECT
'Plan' as type,
production_plan_master.factory,
production_plan_master.line,
production_plan_master.style_code,
production_plan_master.qty,
Date(production_plan_master.date) as dates
FROM
mis.production_plan_master
WHERE
DATE(production_plan_master.date) >= DATE('".$date_month_first."') and
DATE(production_plan_master.date) <= DATE('".$date_yesterday."') and
production_plan_master.factory = 'Pitigala'


UNION ALL

SELECT

'Act' as type,
CCL.GROUP_NAME as factory,
CCL.ROW_NAME as line,
CCL.PRODUCT_NAME as style_code,
Sum(CCL.qty_sew) as qty,
CCL.dates

FROM(
SELECT
pl_plan_updates.ORDER_ID,
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) AS dates,
Sum(pl_plan_updates.UPDATE_QTY) AS qty_sew,
SUBSTR(pl_plan_rows.ROW_NAME,5) as ROW_NAME,
pl_plan_groups.GROUP_NAME,
pl_products.PRODUCT_NAME
FROM
mis.pl_plan_updates
INNER JOIN mis.pl_plan_rows ON pl_plan_updates.ROW_ID = pl_plan_rows.ROW_ID
INNER JOIN mis.pl_plan_groups ON pl_plan_updates.GROUP_ID = pl_plan_groups.GROUP_ID
INNER JOIN mis.pl_orders ON pl_plan_updates.ORDER_ID = pl_orders.ORDER_ID
INNER JOIN mis.pl_products ON pl_orders.PRODUCT_ID = pl_products.PRODUCT_ID
WHERE
pl_plan_updates.LC_ID = 0 AND
pl_plan_updates.UPDATE_QTY != 0 AND
pl_plan_groups.GROUP_NAME = 'Pitigala' and
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) >= DATE('".$date_month_first."') AND
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) <= DATE('".$date_yesterday."')
GROUP by
pl_plan_updates.UPDATE_ID)CCL
GROUP BY
CCL.GROUP_NAME,
CCl.ROW_NAME,
CCL.PRODUCT_NAME,
CCL.dates

)MAIN

LEFT OUTER JOIN (SELECT
'Plan' as type,
production_plan_master.factory,
production_plan_master.line,
production_plan_master.style_code,
Sum(production_plan_master.qty) as qty,
Date(production_plan_master.date) as dates
FROM
mis.production_plan_master
WHERE
DATE(production_plan_master.date) >= DATE('".$date_month_first."') and
DATE(production_plan_master.date) <= DATE('".$date_yesterday."') and
production_plan_master.factory = 'Pitigala'
GROUP BY
production_plan_master.line,
production_plan_master.style_code
)PLAN ON PLAN.line = MAIN.line AND PLAN.style_code = MAIN.style_code

LEFT OUTER JOIN (
SELECT

'Act' as type,
CCL.GROUP_NAME as factory,
CCL.ROW_NAME as line,
CCL.PRODUCT_NAME as style_code,
Sum(CCL.qty_sew) as qty

FROM(
SELECT
pl_plan_updates.ORDER_ID,
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) AS dates,
Sum(pl_plan_updates.UPDATE_QTY) AS qty_sew,
SUBSTR(pl_plan_rows.ROW_NAME,5) as ROW_NAME,
pl_plan_groups.GROUP_NAME,
pl_products.PRODUCT_NAME
FROM
mis.pl_plan_updates
INNER JOIN mis.pl_plan_rows ON pl_plan_updates.ROW_ID = pl_plan_rows.ROW_ID
INNER JOIN mis.pl_plan_groups ON pl_plan_updates.GROUP_ID = pl_plan_groups.GROUP_ID
INNER JOIN mis.pl_orders ON pl_plan_updates.ORDER_ID = pl_orders.ORDER_ID
INNER JOIN mis.pl_products ON pl_orders.PRODUCT_ID = pl_products.PRODUCT_ID
WHERE
pl_plan_updates.LC_ID = 0 AND
pl_plan_updates.UPDATE_QTY != 0 AND
pl_plan_groups.GROUP_NAME = 'Pitigala' and
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) >= DATE('".$date_month_first."') AND
date(ADDDATE(pl_plan_updates.UPDATE_DATE,INTERVAL -2 DAY)) <= DATE('".$date_yesterday."')
GROUP by
pl_plan_updates.UPDATE_ID)CCL
GROUP BY
CCL.GROUP_NAME,
CCl.ROW_NAME,
CCL.PRODUCT_NAME
)ACT ON ACT.line = MAIN.line AND ACT.style_code = MAIN.style_code

LEFT OUTER JOIN (SELECT
production_plan_master.style_code,
production_plan_master.cm,
production_plan_master.smv
FROM
mis.production_plan_master
WHERE
DATE(production_plan_master.date) >= DATE('".$date_month_first."') and
DATE(production_plan_master.date) <= DATE('".$date_yesterday."') and
production_plan_master.factory = 'Pitigala'
GROUP BY
production_plan_master.style_code
)CM_SMV_PLAN ON CM_SMV_PLAN.style_code = MAIN.style_code

LEFT OUTER JOIN (SELECT
pl_products.PRODUCT_ID,
pl_products.PRODUCT_NAME,
pl_product_user_defined_values.cm_rate/1000 as cm_rate,
pl_product_user_defined_values.realsmv/1000 as smv
FROM
mis.pl_products
INNER JOIN mis.pl_product_user_defined_values ON pl_products.PRODUCT_ID = pl_product_user_defined_values.PRODUCT_ID
)CM_SMV_FR ON CM_SMV_FR.PRODUCT_NAME = MAIN.style_code


GROUP BY
MAIN.line,
MAIN.style_code)ALL_DATA
";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

    
             function get_efficiency_details_lastday($data) {

        $db = self::connect();
        $bodb = self::bo();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

        
                
                $check_sql = "SELECT
ALL_DATE.date_now,
ALL_DATE.date_yesterday,
ALL_DATE.date_month_first,

CONCAT(DAY(ALL_DATE.date_month_first),'-',MONTHNAME(ALL_DATE.date_month_first),' to ',DAY(ALL_DATE.date_yesterday),'-',MONTHNAME(ALL_DATE.date_yesterday)) as dates_range


FROM(

SELECT

DATE(NOW()) as date_now,

CASE when DAYNAME(NOW())='Monday' THEN date(ADDDATE(NOW(),INTERVAL -2 DAY)) ELSE
date(ADDDATE(NOW(),INTERVAL -1 DAY)) END as date_yesterday,

CASE when DAYNAME(NOW())='Monday' THEN DATE_FORMAT(ADDDATE(NOW(),INTERVAL -1 DAY) ,'%Y-%m-01') ELSE
DATE_FORMAT(ADDDATE(NOW(),INTERVAL -1 DAY) ,'%Y-%m-01') END as date_month_first

)ALL_DATE";


        $result_check = $db->query($check_sql);
        $rowcol = $bodb->fall($result_check);
        $date_yesterday = $rowcol[0]['date_yesterday'];
        $date_month_first = $rowcol[0]['date_month_first'];
        
        

        $sql = "SELECT
WH.factory_name,
WH.cluster,
WH.wh,
SAH.sah,
SUM(IFNULL(LOST.Lost_ALL,0)) as Lost_ALL,

round(((SAH.sah/WH.wh)*100),0) as efficiency,

CASE 
WHEN round(((SAH.sah/WH.wh)*100),0) >= 50 THEN '#008000'
WHEN round(((SAH.sah/WH.wh)*100),0) >= 45 THEN '#ff5d00'
WHEN round(((SAH.sah/WH.wh)*100),0) < 45 THEN '#ff1500'
END as colour_code,
CONCAT(round(((SAH.sah/WH.wh)*100),0),'%') as style_value



FROM
(SELECT
ef.emp_wh_master.Location,
ef.factory_master.factory_name,
factory_master.cluster,
SUM(ef.emp_wh_master.wh) as wh
FROM
ef.emp_wh_master
LEFT OUTER JOIN ef.factory_master ON factory_master.id=ef.emp_wh_master.Location
where date(ef.emp_wh_master.date)<=date('".$date_yesterday."')
AND date(ef.emp_wh_master.date) >=date('".$date_yesterday."')
AND ef.emp_wh_master.wh > 0
AND emp_wh_master.Location=3
AND ef.emp_wh_master.direct_indirect = 'Direct'
GROUP BY ef.factory_master.factory_name) WH

LEFT OUTER JOIN (SELECT SAH.GROUP_NAME,MAX(SAH.sah) as sah,MAX(SAH.pcs) as pcs FROM
(SELECT
product_wise.GROUP_NAME,
SUM(home.product_wise.qty*(pl_product_user_defined_values.realsmv)/1000)/60 as sah,
SUM(home.product_wise.qty) as pcs
FROM
home.product_wise
INNER JOIN mis.pl_products ON home.product_wise.PRODUCT_NAME = pl_products.PRODUCT_NAME
INNER JOIN mis.pl_product_user_defined_values ON pl_product_user_defined_values.PRODUCT_ID=pl_products.PRODUCT_ID
WHERE
date(home.product_wise.UPDATE_DATE) >=date('".$date_yesterday."')
AND date(home.product_wise.UPDATE_DATE) <=date('".$date_yesterday."')
GROUP BY
product_wise.GROUP_NAME

UNION ALL 
SELECT
ef.factory_master.factory_name as GROUP_NAME,
0 as sah,
0 as pcs
FROM
mis.dpr_daily_loss_master
LEFT OUTER JOIN ef.factory_master ON ef.factory_master.id=dpr_daily_loss_master.factory
WHERE date(dpr_daily_loss_master.datetxt)>=date('".$date_yesterday."')
AND date(dpr_daily_loss_master.datetxt)<=date('".$date_yesterday."')
GROUP BY 
ef.factory_master.factory_name) SAH
GROUP BY
SAH.GROUP_NAME
) SAH ON SAH.GROUP_NAME=WH.factory_name

LEFT OUTER JOIN (SELECT
SUM(dpr_daily_loss_master.man_hours) as Lost_ALL,
ef.factory_master.factory_name
FROM
mis.dpr_daily_loss_master
LEFT OUTER JOIN ef.factory_master ON ef.factory_master.id=dpr_daily_loss_master.factory
WHERE date(dpr_daily_loss_master.datetxt)>=date('".$date_yesterday."')
AND date(dpr_daily_loss_master.datetxt)<=date('".$date_yesterday."')
GROUP BY 
ef.factory_master.factory_name
) LOST ON LOST.factory_name=WH.factory_name
where WH.factory_name ='Pitigala'
GROUP BY WH.factory_name";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol2 = $bodb->fall($result);
        $efficiency = $rowcol2[0]['efficiency'];
        
        if($efficiency==NULL){
            
                    
                $sql = "SELECT
'' as factory_name,
'' as cluster,
'' AS wh,
'' as sah,
0 as Lost_ALL,

'0' as efficiency,

'gray' as colour_code,
CONCAT(0,'%') as style_value";
            $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol3 = $bodb->fall($result);
            
            return $rowcol3;
        }else{
            return $rowcol2;
        }
        
        
    }

    
           function get_efficiency_ontime($data) {

        $db = self::connect();
        $bodb = self::bo();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();



        $sql = "SELECT
MAIN_A.line_no,
Sum(MAIN_A.ttl_sah) as ttl_sah,
Sum(LINEWISE_WH.WHS) as ttl_wh,


round(((Sum(MAIN_A.ttl_sah)/Sum(LINEWISE_WH.WHS))*100),0) as efficiency,

CASE 
WHEN round(((Sum(MAIN_A.ttl_sah)/Sum(LINEWISE_WH.WHS))*100),0) >= 50 THEN '#008000'
WHEN round(((Sum(MAIN_A.ttl_sah)/Sum(LINEWISE_WH.WHS))*100),0) >= 45 THEN '#ff5d00'
WHEN round(((Sum(MAIN_A.ttl_sah)/Sum(LINEWISE_WH.WHS))*100),0) < 45 THEN '#ff1500'
END as onteffi_colour_code



FROM

(SELECT
DATEDIFF((case when '1'=1 then DATE(NOW()) else DATE('1') END),NOW()) as date_mm,
CONCAT(DAY((case when '1'=1 then DATE(NOW()) else DATE('1') END)),'-',MONTHNAME((case when '1'=1 then DATE(NOW()) else DATE('1') END)),'-',YEAR((case when '1'=1 then DATE(NOW()) else DATE('1') END))) as date_now,
MAIN.line_no,
SUM(MAIN.good_qty)+SUM(MAIN.Repaired_qty) as good_qty,
 

SUM(MAIN.Reject_qty) as Reject_qty,
SUM(MAIN.Damage_qty) as Damage_qty,

round(SUM(MAIN.good_cm)) as good_cm,
round(SUM(MAIN.Reject_cm)) as Reject_cm,

round(SUM(MAIN.good_fob)) as good_fob,
round(SUM(MAIN.ttl_sah)) as ttl_sah


from
(
SELECT
CASED.PRODUCT_NAME,
CASED.PRODUCT_ID,
CASED.line_no,
CASED.type,
SUM(CASED.good_qty) as good_qty,
SUM(CASED.Reject_qty) as Reject_qty,
SUM(CASED.Damage_qty) as Damage_qty,
SUM(CASED.Repaired_qty) as Repaired_qty,

(pl_product_user_defined_values.cm_rate/1000) as cm_rate,
(pl_product_user_defined_values.realsmv/1000) as smv_rate,

(pl_product_user_defined_values.cm_rate/1000)*(SUM(CASED.good_qty)+SUM(CASED.Repaired_qty)) as good_cm,
(pl_product_user_defined_values.cm_rate/1000)*SUM(CASED.Reject_qty) as Reject_cm,


(FOB.fob)*(SUM(CASED.good_qty)+SUM(CASED.Repaired_qty)) as good_fob,

((pl_product_user_defined_values.realsmv/1000)*(SUM(CASED.good_qty)+SUM(CASED.Repaired_qty)))/60 as ttl_sah

FROM(

SELECT
pms_pt.end_line_out.id,
mis.pl_products.PRODUCT_NAME,
pl_products.PRODUCT_ID,
pms_pt.end_line_out.barcode,
pms_pt.end_line_out.emp_no,
pms_pt.end_line_out.line_no,
pms_pt.end_line_out.type,
(CASE WHEN pms_pt.end_line_out.type IN ('Good') THEN pms_pt.end_line_out.active_flag ELSE 0 END) as good_qty,
(CASE WHEN pms_pt.end_line_out.type='Reject' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Reject_qty,
(CASE WHEN pms_pt.end_line_out.type='Repaired' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Repaired_qty,
(CASE WHEN pms_pt.end_line_out.type='Damage' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Damage_qty
FROM
pms_pt.end_line_out
INNER JOIN pms_pt.final_tag_master ON pms_pt.end_line_out.barcode = pms_pt.final_tag_master.id
INNER JOIN mis.pl_products ON pms_pt.final_tag_master.style = mis.pl_products.PRODUCT_ID
WHERE
pms_pt.end_line_out.active_flag != 0 AND
DATE(end_line_out.added_on) = (case when '1'=1 then DATE(NOW()) else DATE('1') END) AND
pms_pt.end_line_out.complet_flag=1
)CASED
INNER JOIN mis.pl_product_user_defined_values ON CASED.PRODUCT_ID=pl_product_user_defined_values.PRODUCT_ID
LEFT OUTER JOIN (SELECT
mis.pl_orders.PRODUCT_ID,
(mis.pl_orders.SELL_PRICE_X1000/1000) as fob
FROM
mis.pl_orders
GROUP BY
mis.pl_orders.PRODUCT_ID)FOB ON FOB.PRODUCT_ID=CASED.PRODUCT_ID


GROUP BY
CASED.PRODUCT_ID,
CASED.line_no)MAIN
GROUP BY
MAIN.line_no) MAIN_A

INNER JOIN (SELECT
HHH.section,
HHH.emps,
Sum(CAST(concat(HOUR(HHH.wh),'.',MINUTE(HHH.wh)) AS DECIMAL(5,2))) as WHS


FROM(

SELECT
count(DD.emp_number) as emps,
DD.section,
DD.in_time,
DD.end_time,
TIME(DD.out_time) as out_time,
SEC_TO_TIME( SUM( TIME_TO_SEC( TIMEDIFF(DD.end_time,DD.in_time) ) ) ) AS timeSum,

SEC_TO_TIME( SUM( TIME_TO_SEC( CASE 
WHEN TIME(NOW()) > TIME(DD.morning_tea_start) AND TIME(NOW()) <= TIME(DD.morning_tea_end) THEN TIMEDIFF(DD.end_time,TIME(DD.morning_tea_start)) 
WHEN TIME(DD.out_time) >= TIME(DD.morning_tea_start) AND TIME(DD.out_time) <= TIME(DD.morning_tea_end) THEN TIMEDIFF(TIME(DD.out_time),TIME(DD.morning_tea_start))
WHEN TIME(NOW()) > TIME(DD.morning_tea_end) THEN TIMEDIFF(DD.morning_tea_end,DD.morning_tea_start) 
ELSE time('00:00') END) ) ) as mor_tea_break,

SEC_TO_TIME( SUM( TIME_TO_SEC( CASE 
WHEN TIME(NOW()) > TIME(DD.lunch_start) AND TIME(NOW()) <= TIME(DD.lunch_end) THEN TIMEDIFF(DD.end_time,TIME(DD.lunch_start)) 
WHEN TIME(DD.out_time) >= TIME(DD.lunch_start) AND TIME(DD.out_time) <= TIME(DD.lunch_end) THEN TIMEDIFF(TIME(DD.out_time),TIME(DD.lunch_start))
WHEN TIME(NOW()) > TIME(DD.lunch_end) THEN TIMEDIFF(DD.lunch_end,DD.lunch_start) 
ELSE time('00:00') END) ) ) as lunch_break,


SEC_TO_TIME( SUM( TIME_TO_SEC( CASE 
WHEN TIME(NOW()) > TIME(DD.evining_tea_start) AND TIME(NOW()) <= TIME(DD.evining_tea_end) THEN TIMEDIFF(DD.end_time,TIME(DD.evining_tea_start)) 
WHEN TIME(DD.out_time) >= TIME(DD.evining_tea_start) AND TIME(DD.out_time) <= TIME(DD.evining_tea_end) THEN TIMEDIFF(TIME(DD.out_time),TIME(DD.evining_tea_start))
WHEN TIME(NOW()) > TIME(DD.evining_tea_end) THEN TIMEDIFF(DD.evining_tea_end,DD.evining_tea_start) 
ELSE time('00:00') END) ) ) as ev_tea_break,



SEC_TO_TIME((SUM( TIME_TO_SEC( TIMEDIFF(DD.end_time,DD.in_time) ) ) - 
(
SUM( TIME_TO_SEC( CASE 
WHEN TIME(NOW()) > TIME(DD.morning_tea_start) AND TIME(NOW()) <= TIME(DD.morning_tea_end) THEN TIMEDIFF(DD.end_time,TIME(DD.morning_tea_start)) 
WHEN TIME(DD.out_time) >= TIME(DD.morning_tea_start) AND TIME(DD.out_time) <= TIME(DD.morning_tea_end) THEN TIMEDIFF(TIME(DD.out_time),TIME(DD.morning_tea_start))
WHEN TIME(NOW()) > TIME(DD.morning_tea_end) THEN TIMEDIFF(DD.morning_tea_end,DD.morning_tea_start) 
ELSE time('00:00') END) )+

SUM( TIME_TO_SEC( CASE 
WHEN TIME(NOW()) > TIME(DD.lunch_start) AND TIME(NOW()) <= TIME(DD.lunch_end) THEN TIMEDIFF(DD.end_time,TIME(DD.lunch_start)) 
WHEN TIME(DD.out_time) >= TIME(DD.lunch_start) AND TIME(DD.out_time) <= TIME(DD.lunch_end) THEN TIMEDIFF(TIME(DD.out_time),TIME(DD.lunch_start))
WHEN TIME(NOW()) > TIME(DD.lunch_end) THEN TIMEDIFF(DD.lunch_end,DD.lunch_start) 
ELSE time('00:00') END) ) + 

SUM( TIME_TO_SEC( CASE 
WHEN TIME(NOW()) > TIME(DD.evining_tea_start) AND TIME(NOW()) <= TIME(DD.evining_tea_end) THEN TIMEDIFF(DD.end_time,TIME(DD.evining_tea_start)) 
WHEN TIME(DD.out_time) >= TIME(DD.evining_tea_start) AND TIME(DD.out_time) <= TIME(DD.evining_tea_end) THEN TIMEDIFF(TIME(DD.out_time),TIME(DD.evining_tea_start))
WHEN TIME(NOW()) > TIME(DD.evining_tea_end) THEN TIMEDIFF(DD.evining_tea_end,DD.evining_tea_start) 
ELSE time('00:00') END) )

))) as wh


FROM(
SELECT
ef.emp_wh_master.emp_number,
ef.emp_wh_master.date,
ef.emp_wh_master.section,
ef.emp_wh_master.`out` as out_time,
CASE WHEN TIME(ef.emp_wh_master.`in`) < TIME('07:30') THEN TIME('07:30') ELSE TIME(ef.emp_wh_master.`in`) end as in_time,
CASE WHEN (TIME(ef.emp_wh_master.`out`) = TIME('00:00') OR TIME(ef.emp_wh_master.`out`) <= TIME('08:30')) THEN TIME(NOW()) 
else TIME(ef.emp_wh_master.`out`) END as end_time,

sd_factory_time_table.morning_tea_start,
sd_factory_time_table.morning_tea_end,
sd_factory_time_table.lunch_start,
sd_factory_time_table.lunch_end,
sd_factory_time_table.evining_tea_start,
sd_factory_time_table.evining_tea_end

FROM
ef.emp_wh_master
INNER JOIN pms_pt.sd_factory_time_table ON sd_factory_time_table.factory=ef.emp_wh_master.Location AND ef.emp_wh_master.section=sd_factory_time_table.line_name
WHERE
DATE(ef.emp_wh_master.date)=DATE(NOW()) AND
ef.emp_wh_master.Location=3 AND
ef.emp_wh_master.direct_indirect='Direct' AND
ef.emp_wh_master.present=1)DD
GROUP BY
DD.section)HHH
GROUP BY
HHH.section)LINEWISE_WH ON LINEWISE_WH.section = MAIN_A.line_no";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

    
    
         function get_efficiency_details($data) {

        $db = self::connect();
        $bodb = self::bo();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

        
        
        
                $check_sql = "SELECT
ALL_DATE.date_now,
ALL_DATE.date_yesterday,
ALL_DATE.date_month_first,

CONCAT(DAY(ALL_DATE.date_month_first),'-',MONTHNAME(ALL_DATE.date_month_first),' to ',DAY(ALL_DATE.date_yesterday),'-',MONTHNAME(ALL_DATE.date_yesterday)) as dates_range


FROM(

SELECT

DATE(NOW()) as date_now,

CASE when DAYNAME(NOW())='Monday' THEN date(ADDDATE(NOW(),INTERVAL -2 DAY)) ELSE
date(ADDDATE(NOW(),INTERVAL -1 DAY)) END as date_yesterday,

CASE when DAYNAME(NOW())='Monday' THEN DATE_FORMAT(ADDDATE(NOW(),INTERVAL -1 DAY) ,'%Y-%m-01') ELSE
DATE_FORMAT(ADDDATE(NOW(),INTERVAL -1 DAY) ,'%Y-%m-01') END as date_month_first

)ALL_DATE";


        $result_check = $db->query($check_sql);
        $rowcol = $bodb->fall($result_check);
        $date_yesterday = $rowcol[0]['date_yesterday'];
        $date_month_first = $rowcol[0]['date_month_first'];
        

        $sql = "SELECT
WH.factory_name,
WH.cluster,
WH.wh,
SAH.sah,
SUM(IFNULL(LOST.Lost_ALL,0)) as Lost_ALL,

round(((SAH.sah/(WH.wh-SUM(IFNULL(LOST.Lost_ALL,0))))*100),0) as ons_efficiency,

round(((SAH.sah/WH.wh)*100),0) as efficiency,

CASE 
WHEN round(((SAH.sah/(WH.wh-SUM(IFNULL(LOST.Lost_ALL,0))))*100),0) >= 50 THEN '#008000'
WHEN round(((SAH.sah/(WH.wh-SUM(IFNULL(LOST.Lost_ALL,0))))*100),0) >= 45 THEN '#ff5d00'
WHEN round(((SAH.sah/(WH.wh-SUM(IFNULL(LOST.Lost_ALL,0))))*100),0) < 45 THEN '#ff1500'
END as pro_colour_code,
 

CASE 
WHEN round(((SAH.sah/WH.wh)*100),0) >= 50 THEN '#008000'
WHEN round(((SAH.sah/WH.wh)*100),0) >= 45 THEN '#ff5d00'
WHEN round(((SAH.sah/WH.wh)*100),0) < 45 THEN '#ff1500'
END as colour_code,
CONCAT(round(((SAH.sah/WH.wh)*100),0),'%') as style_value



FROM
(SELECT
ef.emp_wh_master.Location,
ef.factory_master.factory_name,
factory_master.cluster,
SUM(ef.emp_wh_master.wh) as wh
FROM
ef.emp_wh_master
LEFT OUTER JOIN ef.factory_master ON factory_master.id=ef.emp_wh_master.Location
where date(ef.emp_wh_master.date)<=date('".$date_yesterday."')
AND date(ef.emp_wh_master.date) >=date('".$date_month_first."')
AND ef.emp_wh_master.wh > 0
AND emp_wh_master.Location=3
AND ef.emp_wh_master.direct_indirect = 'Direct'
GROUP BY ef.factory_master.factory_name) WH

LEFT OUTER JOIN (SELECT SAH.GROUP_NAME,MAX(SAH.sah) as sah,MAX(SAH.pcs) as pcs FROM
(SELECT
product_wise.GROUP_NAME,
SUM(home.product_wise.qty*(pl_product_user_defined_values.realsmv)/1000)/60 as sah,
SUM(home.product_wise.qty) as pcs
FROM
home.product_wise
INNER JOIN mis.pl_products ON home.product_wise.PRODUCT_NAME = pl_products.PRODUCT_NAME
INNER JOIN mis.pl_product_user_defined_values ON pl_product_user_defined_values.PRODUCT_ID=pl_products.PRODUCT_ID
WHERE
date(home.product_wise.UPDATE_DATE) >=date('".$date_month_first."')
AND date(home.product_wise.UPDATE_DATE) <=date('".$date_yesterday."')
GROUP BY
product_wise.GROUP_NAME

UNION ALL 
SELECT
ef.factory_master.factory_name as GROUP_NAME,
0 as sah,
0 as pcs
FROM
mis.dpr_daily_loss_master
LEFT OUTER JOIN ef.factory_master ON ef.factory_master.id=dpr_daily_loss_master.factory
WHERE date(dpr_daily_loss_master.datetxt)>=date('".$date_month_first."')
AND date(dpr_daily_loss_master.datetxt)<=date('".$date_yesterday."')
GROUP BY 
ef.factory_master.factory_name) SAH
GROUP BY
SAH.GROUP_NAME
) SAH ON SAH.GROUP_NAME=WH.factory_name

LEFT OUTER JOIN (SELECT
SUM(dpr_daily_loss_master.man_hours) as Lost_ALL,
ef.factory_master.factory_name
FROM
mis.dpr_daily_loss_master
LEFT OUTER JOIN ef.factory_master ON ef.factory_master.id=dpr_daily_loss_master.factory
WHERE date(dpr_daily_loss_master.datetxt)>=date('".$date_month_first."')
AND date(dpr_daily_loss_master.datetxt)<=date('".$date_yesterday."')
GROUP BY 
ef.factory_master.factory_name
) LOST ON LOST.factory_name=WH.factory_name
where WH.factory_name ='Pitigala'
GROUP BY WH.factory_name";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

    
    
     function get_input_visibility_bi_singkle($date_selected) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

        

        $sql = "SELECT


DATE_FORMAT(DATE(NOW()),'%d-%M-%Y') as date_mm";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

    
    
     function get_input_visibility_bi($date_selected) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();

        

        $sql = "SELECT
MAIN_TGT.dates,
MAIN_TGT.line_no,

SUBSTR(MAIN_TGT.line_no FROM 6 FOR 6) as line_only_num,
MAIN_TGT.cum_tgt,
MAIN_TGT.target_qty,
ifnull(ACTUAL_IN.qty,0) as actual_in_hand,
ROUND((ACTUAL_IN.qty/MAIN_TGT.target_qty)*100) as colour_value,

CASE 
WHEN ROUND((ACTUAL_IN.qty/MAIN_TGT.target_qty)*100) >= 75 THEN 'green'
WHEN ROUND((ACTUAL_IN.qty/MAIN_TGT.target_qty)*100) >= 45 THEN 'yellow'
WHEN ROUND((ACTUAL_IN.qty/MAIN_TGT.target_qty)*100) < 45 THEN 'red' else 'white'
END as bar_clour_value,



CONCAT(ROUND((ifnull(ACTUAL_IN.qty,0)/MAIN_TGT.target_qty)*100),'%') as style_value

FROM
(SELECT
sd_line_wise_target.dates,
sd_line_wise_target.line_no,
Sum(sd_line_wise_target.target_qty) as target_qty,
case when (Sum(sd_line_wise_target.target_qty)- IFNULL(EXQTY.qty,0)) <0 THEN concat('+ ',abs((Sum(sd_line_wise_target.target_qty)- IFNULL(EXQTY.qty,0)))) ELSE
(Sum(sd_line_wise_target.target_qty)- IFNULL(EXQTY.qty,0)) end
 as cum_tgt
FROM
sd_line_wise_target
LEFT OUTER JOIN (SELECT
sd_bundle_line_in.line_name,
Sum(pms_pt.bundling_table.qty) as qty
FROM
sd_bundle_line_in
INNER JOIN pms_pt.bundling_table ON pms_pt.bundling_table.barcode=sd_bundle_line_in.barcode and pms_pt.bundling_table.active_flag=1
WHERE
sd_bundle_line_in.active_flag=1 AND
DATE(sd_bundle_line_in.added_on) = DATE(NOW())

GROUP BY
sd_bundle_line_in.line_name)EXQTY ON EXQTY.line_name=sd_line_wise_target.line_no

WHERE
date(sd_line_wise_target.dates)=DATE(NOW()) AND
sd_line_wise_target.flag=1


GROUP BY
sd_line_wise_target.line_no)MAIN_TGT 

LEFT OUTER JOIN (SELECT
SUBMAIN.barcode,
SUBMAIN.line_no,
Sum(SUBMAIN.qty) as qty

FROM(
/* Bundles isued from Cutting But Not Issuied to the Line */
SELECT
bundle_issue_from_cutting.barcode,
emp_selection_table.line_no,
pms_pt.bundling_table.qty
FROM
bundle_issue_from_cutting
INNER JOIN emp_selection_table ON bundle_issue_from_cutting.issue_emp = emp_selection_table.emp_no AND emp_selection_table.module_name='bundling_issue'
INNER JOIN pms_pt.bundling_table ON pms_pt.bundling_table.barcode=bundle_issue_from_cutting.barcode and pms_pt.bundling_table.active_flag=1
WHERE
date(bundle_issue_from_cutting.added_on) > DATE('2019-05-16') AND
bundle_issue_from_cutting.active_flag=1 AND
 
bundle_issue_from_cutting.barcode NOT IN (
SELECT
pms_pt.sd_bundle_line_in.barcode
FROM
pms_pt.sd_bundle_line_in
WHERE
pms_pt.sd_bundle_line_in.active_flag=1

GROUP BY
pms_pt.sd_bundle_line_in.barcode)
AND
bundle_issue_from_cutting.barcode NOT IN (
SELECT
pms_pt.end_line_out.barcode
FROM
pms_pt.end_line_out
WHERE
pms_pt.end_line_out.active_flag>0 AND
pms_pt.end_line_out.complet_flag=1
GROUP BY
pms_pt.end_line_out.barcode
)

/*
UNION ALL


 
SELECT
sd_bundle_line_in.barcode,
sd_bundle_line_in.line_name,
pms_pt.bundling_table.qty
FROM
sd_bundle_line_in
INNER JOIN pms_pt.bundling_table ON pms_pt.bundling_table.barcode=sd_bundle_line_in.barcode and pms_pt.bundling_table.active_flag=1
WHERE
sd_bundle_line_in.active_flag=1 AND
DATE(sd_bundle_line_in.added_on) = DATE(NOW()) AND

sd_bundle_line_in.barcode NOT IN (
SELECT
pms_pt.end_line_out.barcode
FROM
pms_pt.end_line_out
WHERE
pms_pt.end_line_out.active_flag>0 AND
pms_pt.end_line_out.complet_flag=1
GROUP BY
pms_pt.end_line_out.barcode
)
*/

/*
UNION ALL

 
SELECT
end_line_out.barcode,
end_line_out.line_no,
SUM(pms_pt.end_line_out.active_flag) as qty
FROM
end_line_out
INNER JOIN bundling_table ON end_line_out.barcode = bundling_table.barcode AND bundling_table.active_flag=1
WHERE
pms_pt.end_line_out.type NOT IN ('Damage') AND
pms_pt.end_line_out.active_flag !=0 AND
pms_pt.end_line_out.complet_flag=1 AND
date(pms_pt.end_line_out.added_on) = DATE(NOW()) 
GROUP BY
pms_pt.end_line_out.barcode

*/

)SUBMAIN
GROUP BY
SUBMAIN.line_no)ACTUAL_IN ON ACTUAL_IN.line_no=MAIN_TGT.line_no";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

        
//                      function get_input_visibility_bi($date_selected) {
//
//        $db = self::connect();
//        extract($data);
//        $userID = $_SESSION['Number'];
//        $location = $_SESSION['Location'];
//        $date = $this->getDate();
//
//        
//
//        $sql = "SELECT
//MAIN_TGT.dates,
//MAIN_TGT.line_no,
//MAIN_TGT.target_qty,
//ACTUAL_IN.qty as actual_in_hand,
//ROUND((ACTUAL_IN.qty/MAIN_TGT.target_qty)*100) as colour_value,
//
//CASE 
//WHEN ROUND((ACTUAL_IN.qty/MAIN_TGT.target_qty)*100) >= 75 THEN 'success'
//WHEN ROUND((ACTUAL_IN.qty/MAIN_TGT.target_qty)*100) >= 45 THEN 'warning'
//WHEN ROUND((ACTUAL_IN.qty/MAIN_TGT.target_qty)*100) < 45 THEN 'danger'
//END as bar_clour_value,
//CONCAT(ROUND((ACTUAL_IN.qty/MAIN_TGT.target_qty)*100),'%') as style_value
//
//FROM
//(SELECT
//sd_line_wise_target.dates,
//sd_line_wise_target.line_no,
//Sum(sd_line_wise_target.target_qty) as target_qty
//FROM
//sd_line_wise_target
//
//WHERE
//date(sd_line_wise_target.dates)=DATE(NOW()) AND
//sd_line_wise_target.flag=1
//GROUP BY
//sd_line_wise_target.line_no)MAIN_TGT 
//
//LEFT OUTER JOIN (SELECT
//SUBMAIN.barcode,
//SUBMAIN.line_no,
//Sum(SUBMAIN.qty) as qty
//
//FROM(
///* Bundles isued from Cutting But Not Issuied to the Line */
//SELECT
//bundle_issue_from_cutting.barcode,
//emp_selection_table.line_no,
//pms_pt.bundling_table.qty
//FROM
//bundle_issue_from_cutting
//INNER JOIN emp_selection_table ON bundle_issue_from_cutting.issue_emp = emp_selection_table.emp_no AND emp_selection_table.module_name='bundling_issue'
//INNER JOIN pms_pt.bundling_table ON pms_pt.bundling_table.barcode=bundle_issue_from_cutting.barcode and pms_pt.bundling_table.active_flag=1
//WHERE
//date(bundle_issue_from_cutting.added_on) > DATE('2018-09-05') AND
//bundle_issue_from_cutting.active_flag=1 AND
//
//bundle_issue_from_cutting.barcode NOT IN (
//SELECT
//pms_pt.sd_bundle_line_in.barcode
//FROM
//pms_pt.sd_bundle_line_in
//WHERE
//pms_pt.sd_bundle_line_in.active_flag=1
//
//GROUP BY
//pms_pt.sd_bundle_line_in.barcode)
//AND
//bundle_issue_from_cutting.barcode NOT IN (
//SELECT
//pms_pt.end_line_out.barcode
//FROM
//pms_pt.end_line_out
//WHERE
//pms_pt.end_line_out.active_flag>0 AND
//pms_pt.end_line_out.complet_flag=1
//GROUP BY
//pms_pt.end_line_out.barcode
//)
//
//UNION ALL
//
//
///* Bundles Issuied to the Line */
//SELECT
//sd_bundle_line_in.barcode,
//sd_bundle_line_in.line_name,
//pms_pt.bundling_table.qty
//FROM
//sd_bundle_line_in
//INNER JOIN pms_pt.bundling_table ON pms_pt.bundling_table.barcode=sd_bundle_line_in.barcode and pms_pt.bundling_table.active_flag=1
//WHERE
//sd_bundle_line_in.active_flag=1 AND
//DATE(sd_bundle_line_in.added_on) = DATE(NOW()) AND
//
//sd_bundle_line_in.barcode NOT IN (
//SELECT
//pms_pt.end_line_out.barcode
//FROM
//pms_pt.end_line_out
//WHERE
//pms_pt.end_line_out.active_flag>0 AND
//pms_pt.end_line_out.complet_flag=1
//GROUP BY
//pms_pt.end_line_out.barcode
//)
//
//
//UNION ALL
//
///* Bundles OUT FROM THE LINE END */
//
//SELECT
//end_line_out.barcode,
//end_line_out.line_no,
//SUM(pms_pt.end_line_out.active_flag) as qty
//FROM
//end_line_out
//INNER JOIN bundling_table ON end_line_out.barcode = bundling_table.barcode AND bundling_table.active_flag=1
//WHERE
//pms_pt.end_line_out.type NOT IN ('Damage') AND
//pms_pt.end_line_out.active_flag !=0 AND
//pms_pt.end_line_out.complet_flag=1 AND
//date(pms_pt.end_line_out.added_on) = DATE(NOW()) 
//GROUP BY
//pms_pt.end_line_out.barcode
//
//
//)SUBMAIN
//GROUP BY
//SUBMAIN.line_no)ACTUAL_IN ON ACTUAL_IN.line_no=MAIN_TGT.line_no";
//        $result = $db->query($sql);
//        $bodb = self::bo();
//        $rowcol = $bodb->fall($result);
//        return $rowcol;
//    }

                 function get_line_out_screen_qty_bi($date_selected) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


        $sql = "SELECT
DATEDIFF((case when '$date_selected'=1 then DATE(NOW()) else DATE('$date_selected') END),NOW()) as date_mm,
all_data.line_no,
SUBSTR(all_data.line_only_num FROM 6 FOR 6) as line_only_num,
all_data.oppasity,
all_data.damageRate,
all_data.achive,
 
all_data.achive_word,
all_data.Location,
all_data.good_qty+all_data.Repaired_qty as good_qty,
all_data.Reject_qty,
all_data.Damage_qty,
all_data.Repaired_qty,
all_data.good_cm,
all_data.Reject_cm,
all_data.target_qty,
all_data.which_hour,
(all_data.target_qty/10)*all_data.which_hour as now_tgt,
CASE 

WHEN (all_data.target_qty/10)*all_data.which_hour < all_data.good_qty+all_data.Repaired_qty THEN 'green'
WHEN ((all_data.target_qty/10)*all_data.which_hour)*0.80 < all_data.good_qty+all_data.Repaired_qty THEN 'orange'
WHEN (all_data.target_qty/10)*all_data.which_hour > all_data.good_qty+all_data.Repaired_qty THEN 'red'
else 'white'
END as now_tgt_colour

FROM(
SELECT
IFNULL(TGT.target_qty,0) as target_qty,

CASE 
WHEN TIME(now()) >= TIME('07:40') AND TIME(now()) < TIME('08:35') THEN 1
WHEN TIME(now()) >= TIME('08:35') AND TIME(now()) < TIME('09:30') THEN 2
WHEN TIME(now()) >= TIME('09:30') AND TIME(now()) < TIME('10:30') THEN 3
WHEN TIME(now()) >= TIME('10:30') AND TIME(now()) < TIME('11:25') THEN 4
WHEN TIME(now()) >= TIME('11:25') AND TIME(now()) < TIME('12:50') THEN 5
WHEN TIME(now()) >= TIME('12:50') AND TIME(now()) < TIME('13:45') THEN 6
WHEN TIME(now()) >= TIME('13:45') AND TIME(now()) < TIME('14:55') THEN 7
WHEN TIME(now()) >= TIME('14:55') AND TIME(now()) < TIME('15:50') THEN 8
WHEN TIME(now()) >= TIME('15:50') AND TIME(now()) < TIME('16:45') THEN 9
WHEN TIME(now()) >= TIME('16:45') THEN 10 END which_hour,




end_line_line_table.Line as line_no,
(
	CASE
		WHEN (
		end_line_line_table.Line='TRAINING LINE'

		) THEN
			'LINE TL'
		ELSE
			end_line_line_table.Line
		END
	) AS `line_only_num`,
(CASE WHEN (IFNULL(FIGURS.good_qty,0)+IFNULL(FIGURS.Reject_qty,0)+IFNULL(FIGURS.Damage_qty,0)) > 0 THEN 1 ELSE 0.1 END) as oppasity,
(CASE 
WHEN round(IFNULL(FIGURS.Damage_qty+FIGURS.Repaired_qty,0)/IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)*100,1) <= 3.0 THEN 'green'
WHEN round(IFNULL(FIGURS.Damage_qty+FIGURS.Repaired_qty,0)/IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)*100,1) > 3.0 and 
round(IFNULL(FIGURS.Damage_qty+FIGURS.Repaired_qty,0)/IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)*100,1) <= 5.0 THEN 'yellow'
WHEN round(IFNULL(FIGURS.Damage_qty+FIGURS.Repaired_qty,0)/IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)*100,1) > 5.0 THEN 'red'
WHEN round(IFNULL(FIGURS.Damage_qty+FIGURS.Repaired_qty,0)/IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)*100,1) is NULL THEN 'gray'
END) as damageRate,
CONCAT(round(IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)/IFNULL(TGT.target_qty,0)*100),'%') as achive,
ifnull(CONCAT('Achievement : ', round(IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)/IFNULL(TGT.target_qty,0)*100),'%'),'') as achive_word,
end_line_line_table.Location,
IFNULL(FIGURS.good_qty,'-') as good_qty,
IFNULL(FIGURS.Reject_qty,'-') as Reject_qty,
IFNULL(FIGURS.Damage_qty,'-') as Damage_qty,
IFNULL(FIGURS.Repaired_qty,'-') as Repaired_qty,

IFNULL(FIGURS.good_cm,'-') as good_cm,
IFNULL(FIGURS.Reject_cm,'-') as Reject_cm
FROM
end_line_line_table
LEFT OUTER JOIN (SELECT
MAIN.line_no,
SUM(MAIN.good_qty) as good_qty,
SUM(MAIN.Reject_qty) as Reject_qty,
SUM(MAIN.Damage_qty) as Damage_qty,
SUM(MAIN.Repaired_qty) as Repaired_qty,



round(SUM(MAIN.good_cm),1) as good_cm,
round(SUM(MAIN.Reject_cm),1) as Reject_cm

FROM(

SELECT
CASED.PRODUCT_NAME,
CASED.PRODUCT_ID,
CASED.line_no,
CASED.type,
SUM(CASED.good_qty) as good_qty,
SUM(CASED.Reject_qty) as Reject_qty,
SUM(CASED.Damage_qty) as Damage_qty,
SUM(CASED.Repaired_qty) as Repaired_qty,

(pl_product_user_defined_values.cm_rate/1000) as cm_rate,
(pl_product_user_defined_values.realsmv/1000) as smv_rate,

(pl_product_user_defined_values.cm_rate/1000)*(SUM(CASED.good_qty)+SUM(CASED.Repaired_qty)) as good_cm,
(pl_product_user_defined_values.cm_rate/1000)*SUM(CASED.Reject_qty) as Reject_cm


FROM(

SELECT
pms_pt.end_line_out.id,
mis.pl_products.PRODUCT_NAME,
pl_products.PRODUCT_ID,
pms_pt.end_line_out.barcode,
pms_pt.end_line_out.emp_no,
pms_pt.end_line_out.line_no,
pms_pt.end_line_out.type,
(CASE WHEN pms_pt.end_line_out.type IN ('Good') THEN pms_pt.end_line_out.active_flag ELSE 0 END) as good_qty,
(CASE WHEN pms_pt.end_line_out.type='Reject' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Reject_qty,
(CASE WHEN pms_pt.end_line_out.type='Repaired' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Repaired_qty,
(CASE WHEN pms_pt.end_line_out.type='Damage' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Damage_qty
FROM
pms_pt.end_line_out
INNER JOIN pms_pt.final_tag_master ON pms_pt.end_line_out.barcode = pms_pt.final_tag_master.id
INNER JOIN mis.pl_products ON pms_pt.final_tag_master.style = mis.pl_products.PRODUCT_ID
WHERE
pms_pt.end_line_out.active_flag != 0 AND
DATE(end_line_out.added_on) = (case when '$date_selected'=1 then DATE(NOW()) else DATE('$date_selected') END) AND
pms_pt.end_line_out.complet_flag=1
)CASED
INNER JOIN mis.pl_product_user_defined_values ON CASED.PRODUCT_ID=pl_product_user_defined_values.PRODUCT_ID

GROUP BY
CASED.PRODUCT_ID,
CASED.line_no)MAIN

GROUP BY
MAIN.line_no)FIGURS ON FIGURS.line_no=end_line_line_table.Line


LEFT OUTER JOIN (SELECT
sd_line_wise_target.dates,
sd_line_wise_target.line_no,
Sum(sd_line_wise_target.target_qty) as target_qty
FROM
sd_line_wise_target
WHERE
DATE(sd_line_wise_target.dates)=(case when '$date_selected'=1 then DATE(NOW()) else DATE('$date_selected') END)

GROUP BY
sd_line_wise_target.line_no)TGT ON TGT.line_no=end_line_line_table.Line
WHERE
end_line_line_table.Location='Pitigala'

ORDER BY
end_line_line_table.Line) all_data";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

    
        
                  function get_line_out_screen_qty($date_selected) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


         $sql = "SELECT
DATEDIFF((case when '$date_selected'=1 then DATE(NOW()) else DATE('$date_selected') END),NOW()) as date_mm,
all_data.line_no,
SUBSTR(all_data.line_only_num FROM 6 FOR 6) as line_only_num,
all_data.oppasity,
all_data.damageRate,
all_data.achive,
all_data.achive_word,
all_data.Location,
all_data.good_qty+all_data.Repaired_qty as good_qty,
all_data.Reject_qty,
all_data.Damage_qty,
all_data.Repaired_qty,
all_data.good_cm,
all_data.Reject_cm,
all_data.target_qty,
ROUND((all_data.Repaired_qty/(all_data.good_qty + all_data.Repaired_qty))*100,2) AS Repaired_per
FROM(
SELECT
IFNULL(TGT.target_qty,0) as target_qty,
end_line_line_table.Line as line_no,

(
	CASE
		WHEN (
		end_line_line_table.Line='TRAINING LINE'

		) THEN
			'LINE TL'
		ELSE
			end_line_line_table.Line
		END
	) AS `line_only_num`,
(CASE WHEN (IFNULL(FIGURS.good_qty,0)+IFNULL(FIGURS.Reject_qty,0)+IFNULL(FIGURS.Damage_qty,0)) > 0 THEN 1 ELSE 0.1 END) as oppasity,
(CASE 
WHEN round(IFNULL(FIGURS.Damage_qty+FIGURS.Repaired_qty,0)/IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)*100,1) <= 3.0 THEN 'green'
WHEN round(IFNULL(FIGURS.Damage_qty+FIGURS.Repaired_qty,0)/IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)*100,1) > 3.0 and 
round(IFNULL(FIGURS.Damage_qty+FIGURS.Repaired_qty,0)/IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)*100,1) <= 5.0 THEN 'yellow'
WHEN round(IFNULL(FIGURS.Damage_qty+FIGURS.Repaired_qty,0)/IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)*100,1) > 5.0 THEN 'red'
WHEN round(IFNULL(FIGURS.Damage_qty+FIGURS.Repaired_qty,0)/IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)*100,1) is NULL THEN 'gray'
END) as damageRate,
CONCAT(round(IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)/IFNULL(TGT.target_qty,0)*100),'%') as achive,
ifnull(CONCAT('Achievement : ', round(IFNULL(FIGURS.good_qty+FIGURS.Repaired_qty,0)/IFNULL(TGT.target_qty,0)*100),'%'),'') as achive_word,
end_line_line_table.Location,
IFNULL(FIGURS.good_qty,'-') as good_qty,
IFNULL(FIGURS.Reject_qty,'-') as Reject_qty,
IFNULL(FIGURS.Damage_qty,'-') as Damage_qty,
IFNULL(FIGURS.Repaired_qty,'-') as Repaired_qty,

IFNULL(FIGURS.good_cm,'-') as good_cm,
IFNULL(FIGURS.Reject_cm,'-') as Reject_cm
FROM
end_line_line_table
LEFT OUTER JOIN (SELECT
MAIN.line_no,
SUM(MAIN.good_qty) as good_qty,
SUM(MAIN.Reject_qty) as Reject_qty,
SUM(MAIN.Damage_qty) as Damage_qty,
SUM(MAIN.Repaired_qty) as Repaired_qty,



round(SUM(MAIN.good_cm),1) as good_cm,
round(SUM(MAIN.Reject_cm),1) as Reject_cm

FROM(

SELECT
CASED.PRODUCT_NAME,
CASED.PRODUCT_ID,
CASED.line_no,
CASED.type,
SUM(CASED.good_qty) as good_qty,
SUM(CASED.Reject_qty) as Reject_qty,
SUM(CASED.Damage_qty) as Damage_qty,
SUM(CASED.Repaired_qty) as Repaired_qty,

(pl_product_user_defined_values.cm_rate/1000) as cm_rate,
(pl_product_user_defined_values.realsmv/1000) as smv_rate,

(pl_product_user_defined_values.cm_rate/1000)*(SUM(CASED.good_qty)+SUM(CASED.Repaired_qty)) as good_cm,
(pl_product_user_defined_values.cm_rate/1000)*SUM(CASED.Reject_qty) as Reject_cm


FROM(

SELECT
pms_pt.end_line_out.id,
mis.pl_products.PRODUCT_NAME,
pl_products.PRODUCT_ID,
pms_pt.end_line_out.barcode,
pms_pt.end_line_out.emp_no,
pms_pt.end_line_out.line_no,
pms_pt.end_line_out.type,
(CASE WHEN pms_pt.end_line_out.type IN ('Good') THEN pms_pt.end_line_out.active_flag ELSE 0 END) as good_qty,
(CASE WHEN pms_pt.end_line_out.type='Reject' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Reject_qty,
(CASE WHEN pms_pt.end_line_out.type='Repaired' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Repaired_qty,
(CASE WHEN pms_pt.end_line_out.type='Damage' THEN pms_pt.end_line_out.active_flag ELSE 0 END) as Damage_qty
FROM
pms_pt.end_line_out
INNER JOIN pms_pt.final_tag_master ON pms_pt.end_line_out.barcode = pms_pt.final_tag_master.id
INNER JOIN mis.pl_products ON pms_pt.final_tag_master.style = mis.pl_products.PRODUCT_ID
WHERE
pms_pt.end_line_out.active_flag != 0 AND
DATE(end_line_out.added_on) = (case when '$date_selected'=1 then DATE(NOW()) else DATE('$date_selected') END) AND
pms_pt.end_line_out.complet_flag=1
)CASED
INNER JOIN mis.pl_product_user_defined_values ON CASED.PRODUCT_ID=pl_product_user_defined_values.PRODUCT_ID

GROUP BY
CASED.PRODUCT_ID,
CASED.line_no)MAIN

GROUP BY
MAIN.line_no)FIGURS ON FIGURS.line_no=end_line_line_table.Line


LEFT OUTER JOIN (SELECT
sd_line_wise_target.dates,
sd_line_wise_target.line_no,
Sum(sd_line_wise_target.target_qty) as target_qty
FROM
sd_line_wise_target
WHERE
DATE(sd_line_wise_target.dates)=(case when '$date_selected'=1 then DATE(NOW()) else DATE('$date_selected') END)

GROUP BY
sd_line_wise_target.line_no)TGT ON TGT.line_no=end_line_line_table.Line
WHERE
end_line_line_table.Location='Pitigala'

ORDER BY
end_line_line_table.Line) all_data";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

    
                  function get_bundle_issue_screen_qty() {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


        $sql = "SELECT
pms_pt.emp_selection_table.line_no,
pms_pt.emp_selection_table.emp_no,
SUBSTR(pms_pt.emp_selection_table.line_no FROM 6 FOR 6) as line_only_num,
IFNULL(QTYS.qty,'-') AS qty,
ef.emplyee_details.`Known Name` as k_name
FROM
pms_pt.emp_selection_table
LEFT OUTER JOIN (SELECT
bundle_issue_from_cutting.issue_emp as emp_no,
IFNULL(SUM(pms_pt.bundling_table.qty),0) as qty
FROM
pms_pt.bundle_issue_from_cutting
INNER JOIN pms_pt.bundling_table ON pms_pt.bundle_issue_from_cutting.barcode = pms_pt.bundling_table.barcode AND pms_pt.bundling_table.active_flag = 1
INNER JOIN pms_pt.final_tag_master ON pms_pt.bundle_issue_from_cutting.barcode = pms_pt.final_tag_master.id
INNER JOIN pms_pt.sd_cut_no_master ON pms_pt.final_tag_master.cut_no = pms_pt.sd_cut_no_master.cut_id
INNER JOIN mis.pl_products ON pms_pt.final_tag_master.style = mis.pl_products.PRODUCT_ID
WHERE
DATE(pms_pt.bundle_issue_from_cutting.added_on)=DATE(NOW()) AND
pms_pt.bundle_issue_from_cutting.active_flag=1  AND
sd_cut_no_master.location='Pitigala'

GROUP BY
bundle_issue_from_cutting.issue_emp) AS QTYS ON QTYS.emp_no= pms_pt.emp_selection_table.emp_no
INNER JOIN ef.emplyee_details ON pms_pt.emp_selection_table.emp_no = ef.emplyee_details.Number
WHERE
pms_pt.emp_selection_table.module_name = 'bundling_issue' AND
pms_pt.emp_selection_table.active_flag = 1
GROUP BY
pms_pt.emp_selection_table.line_no

ORDER BY
pms_pt.emp_selection_table.line_no";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }
	
	
	
	
	       function get_wip_qty_issue($style_selected) {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


        /*$sql = "SELECT
QTYS.line_no,
SUBSTR(QTYS.line_no FROM 6 FOR 6) as line_no_only_num,
IFNULL(QTYS.bundle_issu_qty,'0') AS bundle_issu_qty,
IFNULL(BUNDLE.qty,'0') AS line_out_qty,
IFNULL(IFNULL(QTYS.bundle_issu_qty,'0') - IFNULL(BUNDLE.qty,'0'),'0') AS bal_qty
FROM
(SELECT
emp_selection_table.line_no,
SUM(bundling_table.qty) AS bundle_issu_qty
FROM
bundling_table
INNER JOIN bundle_issue_from_cutting ON bundling_table.barcode = bundle_issue_from_cutting.barcode
INNER JOIN emp_selection_table ON bundle_issue_from_cutting.issue_emp = emp_selection_table.emp_no
WHERE
DATE(bundle_issue_from_cutting.added_on) =DATE(NOW()) AND
bundle_issue_from_cutting.active_flag = '1' AND
emp_selection_table.module_name = 'bundling_issue' AND 
emp_selection_table.emp_no LIKE '%pt%'

GROUP BY
emp_selection_table.line_no )  QTYS 

LEFT OUTER JOIN(

SELECT
end_line_out.line_no,
Sum(end_line_out.active_flag) AS qty
FROM
end_line_out
WHERE
DATE(end_line_out.added_on) = DATE(NOW()) 
GROUP BY
end_line_out.line_no


)BUNDLE ON BUNDLE.line_no=QTYS.line_no";*/




 $sql = "SELECT
MAIN_DATA.PRODUCT_ID,
SUBSTR(MAIN_DATA.`Line No` FROM 6 FOR 6) as line_no_only_num,
MAIN_DATA.`Line No`,
MAIN_DATA.`Style Name`,
SUM(MAIN_DATA.`Bundled Qty`) AS Bundled_Qty,
SUM(MAIN_DATA.`Line Out Qty`) AS Line_Out_Qty,
IFNULL(SUM(MAIN_DATA.`Bundled Qty`) - SUM(MAIN_DATA.`Line Out Qty`),'0') AS WIP

FROM
(SELECT
mis.pl_products.PRODUCT_ID, 
mis.pl_products.PRODUCT_NAME as `Style Name`,
pms_pt.sd_cut_no_master.cut_no as `Cut No`,
pms_pt.final_tag_master.bundle_no as `Bundle No`,
final_tag_master.size as `Size`,
pms_pt.final_tag_master.id AS `Barcode`,

pms_pt.final_tag_master.qty as `Tag Qty`,
IFNULL(bundled_emp.`Known Name`,'No') as `Bundled By`,
IFNULL(pms_pt.bundling_table.added_on,'No') AS `Bundled On`,
IFNULL(bundling_table.qty,'No') as `Bundled Qty`,
IFNULL(issue_emp.`Known Name`,'No') as `Issued Emp`,
IFNULL(pms_pt.bundle_issue_from_cutting.added_on,'No') AS `Issued On`,
IFNULL(LINE_IN.added_on,'No') as `Line In Time`,
IFNULL(LINE_OUT.qty,'No') as `Line Out Qty`,
IFNULL(LINE_OUT.line_no,'No') as `Line No`,
IFNULL(LINE_OUT.completed_on,'No') as `Line Out Time`,
IFNULL(LINE_OUT.completed_by,'No') as `Line Out By`
FROM
pms_pt.final_tag_master
INNER JOIN pms_pt.sd_style_part_master ON pms_pt.final_tag_master.part_id = pms_pt.sd_style_part_master.part_id AND pms_pt.final_tag_master.style = pms_pt.sd_style_part_master.style_no
INNER JOIN mis.pl_products ON pms_pt.final_tag_master.style = mis.pl_products.PRODUCT_ID
INNER JOIN pms_pt.sd_cut_no_master ON pms_pt.final_tag_master.cut_no = pms_pt.sd_cut_no_master.cut_id
LEFT OUTER JOIN pms_pt.bundling_table ON pms_pt.final_tag_master.id = pms_pt.bundling_table.barcode AND pms_pt.bundling_table.active_flag = 1
left OUTER JOIN pms_pt.bundle_issue_from_cutting ON pms_pt.final_tag_master.id = pms_pt.bundle_issue_from_cutting.barcode and pms_pt.bundle_issue_from_cutting.active_flag=1

LEFT OUTER JOIN ef.emplyee_details bundled_emp ON bundled_emp.Number=bundling_table.emp_no
LEFT OUTER JOIN ef.emplyee_details issue_emp ON issue_emp.Number=bundle_issue_from_cutting.issue_emp
LEFT OUTER JOIN (SELECT
sd_bundle_line_in.barcode,
sd_bundle_line_in.line_name,
final_tag_master.style,
sd_bundle_line_in.added_on
FROM
sd_bundle_line_in
INNER JOIN final_tag_master ON sd_bundle_line_in.barcode = final_tag_master.id
WHERE
sd_bundle_line_in.active_flag=1 
GROUP BY
sd_bundle_line_in.barcode
)LINE_IN ON LINE_IN.barcode=pms_pt.final_tag_master.id
LEFT OUTER JOIN (SELECT
end_line_out.barcode,
Sum(end_line_out.active_flag) as qty,
end_line_out.completed_by,
end_line_out.line_no,
end_line_out.completed_on
FROM
end_line_out
INNER JOIN final_tag_master ON end_line_out.barcode = final_tag_master.id
WHERE
end_line_out.active_flag>0 and
end_line_out.type IN ('Good','Repaired') and
end_line_out.complet_flag=1 
GROUP BY
end_line_out.barcode)LINE_OUT ON LINE_OUT.barcode=pms_pt.final_tag_master.id

WHERE
pms_pt.sd_style_part_master.main_part = 1 



ORDER BY
pms_pt.sd_cut_no_master.cut_no,
pms_pt.final_tag_master.bundle_no)MAIN_DATA

WHERE
MAIN_DATA.PRODUCT_ID= '$style_selected'

GROUP BY
MAIN_DATA.PRODUCT_ID

";


        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

        
              function get_bundle_screen_qty() {

        $db = self::connect();
        extract($data);
        $userID = $_SESSION['Number'];
        $location = $_SESSION['Location'];
        $date = $this->getDate();


        $sql = "SELECT
pms_pt.emp_selection_table.emp_no,
IFNULL(QTYS.qty,'-') AS qty,
ef.emplyee_details.`Known Name` as k_name
FROM
pms_pt.emp_selection_table
LEFT OUTER JOIN (SELECT
bundling_table.barcode,
bundling_table.emp_no,
Sum(bundling_table.qty) as qty
FROM
bundling_table

INNER JOIN pms_pt.final_tag_master ON pms_pt.bundling_table.barcode = pms_pt.final_tag_master.id
INNER JOIN pms_pt.sd_cut_no_master ON pms_pt.final_tag_master.cut_no = pms_pt.sd_cut_no_master.cut_id
INNER JOIN mis.pl_products ON pms_pt.sd_cut_no_master.style_no = mis.pl_products.PRODUCT_ID
INNER JOIN pms_pt.sd_style_part_master ON pms_pt.final_tag_master.style = pms_pt.sd_style_part_master.style_no AND pms_pt.final_tag_master.part_id = pms_pt.sd_style_part_master.part_id
INNER JOIN ef.production_buyer_size_master ON pms_pt.final_tag_master.size_id=production_buyer_size_master.id


WHERE
DATE(bundling_table.added_on)=DATE(NOW()) AND
bundling_table.active_flag=1 AND
sd_cut_no_master.location='Pitigala'

GROUP BY
bundling_table.emp_no) AS QTYS ON QTYS.emp_no= pms_pt.emp_selection_table.emp_no
INNER JOIN ef.emplyee_details ON pms_pt.emp_selection_table.emp_no = ef.emplyee_details.Number
WHERE
pms_pt.emp_selection_table.module_name = 'bundling' AND
pms_pt.emp_selection_table.active_flag = 1
GROUP BY
emplyee_details.Number
ORDER BY

QTYS.qty DESC,
pms_pt.emp_selection_table.emp_no
";
        $result = $db->query($sql);
        $bodb = self::bo();
        $rowcol = $bodb->fall($result);
        return $rowcol;
    }

        function export_target($data) {  
            $db = self::connect();
            extract($data);
            $sql='SELECT
hourly_target_master.id,
hourly_target_master.employee_no,
hourly_target_master.serial,
hourly_target_master.datetime,
hourly_target_master.operation_id,
hourly_target_master.smv,
hourly_target_master.`hour`,
hourly_target_master.pieces,
hourly_target_master.flag,
hourly_target_master.inserted_by,
ef.works_station_master.line as line
FROM
hourly_target_master
LEFT OUTER JOIN ef.works_station_master ON ef.works_station_master.works_station_serial=hourly_target_master.serial
where ef.works_station_master.works_station_serial="'.$style.'" and date(home.hourly_target_master.datetime)="'.$date.'"';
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

   function export_inline($data) {  
            $db = self::connect();
            extract($data);
            $sql='SELECT
ef.works_station_master.style_code,
ef.works_station_master.line,
home.temporty_ed_in.add_date,
home.temporty_ed_in.`user`,
home.temporty_ed_in.type,
home.temporty_ed_in.empid,
ef.emplyee_details.`Known Name`,
home.temporty_ed_in.day_insp as `Inspection Count`,
cms.deffect_master_inline_endline.DeffectName,
cms.deffect_master_inline_endline.DeffectType,
cms.deffect_master_inline_endline.DeffectCode
FROM
home.temporty_ed_in
INNER JOIN cms.deffect_master_inline_endline ON home.temporty_ed_in.dfid = cms.deffect_master_inline_endline.DeffectId
INNER JOIN ef.emplyee_details ON home.temporty_ed_in.`user` = ef.emplyee_details.Number
INNER JOIN ef.works_station_master ON home.temporty_ed_in.style = ef.works_station_master.works_station_serial
where ef.works_station_master.works_station_serial="'.$style.'" and date(home.temporty_ed_in.add_date)="'.$date.'"';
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


   function export_endline($data) {  
            $db = self::connect();
            extract($data);
            $sql='SELECT
ef.works_station_master.style_code,
ef.works_station_master.line,
home.temporty_ed.add_date,
home.temporty_ed.`user`,
home.temporty_ed.type,
home.temporty_ed.empid,
ef.emplyee_details.`Known Name`,
cms.deffect_master_inline_endline.DeffectName,
cms.deffect_master_inline_endline.DeffectType,
cms.deffect_master_inline_endline.DeffectCode
FROM
home.temporty_ed
INNER JOIN cms.deffect_master_inline_endline ON home.temporty_ed.dfid = cms.deffect_master_inline_endline.DeffectId
INNER JOIN ef.emplyee_details ON home.temporty_ed.`user` = ef.emplyee_details.Number
INNER JOIN ef.works_station_master ON home.temporty_ed.style = ef.works_station_master.works_station_serial
where ef.works_station_master.works_station_serial="'.$style.'"
AND
(
CASE WHEN 
"'.$date.'"  != "" 
THEN
date(home.temporty_ed.add_date) ="'.$date.'"
ELSE
date(home.temporty_ed.add_date) IS NOT NULL
END
)';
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

function export_aql($data) {   
            $db = self::connect();
            session_name("megaerp");
            session_start();
            $factory = $_SESSION['Location'];
            extract($data);
            $sql='SELECT
mis.factory_master.factory_name,                
mis.pl_products.PRODUCT_NAME as style_code,
home.aql_screen.line,
home.aql_screen.bulk_quantity,
home.aql_screen.recheck,
home.aql_screen.aql_status,
home.aql_screen.add_date,
home.aql_screen.dt as date,
home.aql_screen.`user`,
home.aql_screen.type,
home.aql_screen.empid,
ef.emplyee_details.`Known Name`,
cms.deffect_master_inline_endline.DeffectName,
cms.deffect_master_inline_endline.DeffectType,
cms.deffect_master_inline_endline.DeffectCode
FROM
home.aql_screen
INNER JOIN cms.deffect_master_inline_endline ON home.aql_screen.dfid = cms.deffect_master_inline_endline.DeffectId
INNER JOIN ef.emplyee_details ON home.aql_screen.`user` = ef.emplyee_details.Number
INNER JOIN mis.pl_products ON mis.pl_products.PRODUCT_ID=home.aql_screen.style
INNER JOIN mis.factory_master ON mis.factory_master.id=home.aql_screen.factory
where 
(
CASE WHEN 
"'.$style.'"  != "Select Style Name..."
THEN
mis.pl_products.PRODUCT_NAME="'.$style.'" 
ELSE
mis.pl_products.PRODUCT_NAME IS NOT NULL
END
)

AND
(
CASE WHEN 
"'.$line.'"  != "-1"
THEN
home.aql_screen.line="'.$line.'" 
ELSE
home.aql_screen.line IS NOT NULL
END
)
AND
(
CASE WHEN 
"'.$date.'"  != ""
THEN
date(home.aql_screen.dt)="'.$date.'"
ELSE
date(home.aql_screen.dt) IS NOT NULL
END
)
AND mis.factory_master.factory_name="'.$factory.'"';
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


function export_cutting_dump($data) {   
            $db = self::connect();
            session_name("megaerp");
            session_start();
            $factory = $_SESSION['Location'];
            extract($data);
            $sql='SELECT
PROD.PRODUCT_NAME,
PROD.UPDATE_DATE,
PROD.UPDATE_QTY,
PROD.GROUP_NAME,
PROD.ROW_NAME,
ef.operation_breakdown_master.cutting_smv,
INNISMV.initial_smv,
ef.operation_breakdown_master.type
FROM
(SELECT
ef.factory_master.factory_name as GROUP_NAME,
mis.pl_products.PRODUCT_NAME,
date(cut_quantity.datetime) as UPDATE_DATE,
cut_quantity.line_no as ROW_NAME,
SUM(cut_quantity.plan_quantity) as UPDATE_QTY
FROM
cut_quantity
LEFT OUTER JOIN ef.factory_master ON ef.factory_master.id=cut_quantity.factory
LEFT OUTER JOIN mis.pl_products ON mis.pl_products.PRODUCT_ID=cut_quantity.style
where date(cut_quantity.datetime) >= date("'.$fromdate.'")
AND  date(cut_quantity.datetime) <= date("'.$todate.'")
GROUP BY
ef.factory_master.factory_name,
mis.pl_products.PRODUCT_NAME,
date(cut_quantity.datetime),
cut_quantity.line_no
) PROD
LEFT OUTER JOIN ef.operation_breakdown_master ON ef.operation_breakdown_master.style_code=PROD.PRODUCT_NAME
LEFT OUTER JOIN (SELECT
operation_breakdown_master.id,
operation_breakdown_master.style_code,
CASE WHEN operation_breakdown_master.cutting_smv IN (SMV.basic,SMV.critical,SMV.`medium`)
THEN
operation_breakdown_master.cutting_smv
WHEN operation_breakdown_master.cutting_smv NOT IN (SMV.basic,SMV.critical,SMV.`medium`) AND operation_breakdown_master.cutting_smv > SMV.critical
THEN
SMV.`medium`
WHEN operation_breakdown_master.cutting_smv NOT IN (SMV.basic,SMV.critical,SMV.`medium`) AND operation_breakdown_master.cutting_smv < SMV.basic
THEN
SMV.`basic`
ELSE
NULL
end as initial_smv
FROM
ef.operation_breakdown_master
LEFT OUTER JOIN (SELECT
crm.costing_smv_master.id,
crm.costing_smv_master.product_type,
round(((crm.costing_smv_master.smv*crm.costing_smv_master.basic)/100),2) as basic,
round(((crm.costing_smv_master.smv*crm.costing_smv_master.`medium`)/100),2) as `medium`,
round(((crm.costing_smv_master.smv*crm.costing_smv_master.`critical`)/100),2) as `critical`
FROM
crm.costing_smv_master
) SMV ON SMV.product_type=operation_breakdown_master.type
where operation_breakdown_master.bd_type IS NULL
) INNISMV ON INNISMV.id=operation_breakdown_master.id
AND ef.operation_breakdown_master.bd_type IS NULL
ORDER BY PROD.UPDATE_DATE,PROD.GROUP_NAME';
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



function export_ctbl_dump($data) {   
            $db = self::connect();
            session_name("megaerp");
            session_start();
            $factory = $_SESSION['Location'];
            extract($data);
            $sql='SELECT 
ef.factory_master.factory_name,
mis.pl_orders.ORDER_NAME,
mis.pl_orders.CUT_COMPLETE_DATE,
SUM(wip_cut.TotalQTY) as cut,
SUM(wip_cutble.TotalQTY) as cutble,
((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) as cut_ctble,
CASE 
WHEN ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) < 100 
THEN
0.5
WHEN ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) < 100.5 AND ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) >= 100 
THEN
0.75
WHEN ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) < 101 AND ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) >= 100.5 
THEN
1
WHEN  ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) >= 101
THEN
1.25
END
as rate
FROM
(SELECT
mis.pl_products.PRODUCT_ID,
cut_quantity.factory
FROM
cut_quantity
LEFT OUTER JOIN mis.pl_products ON mis.pl_products.PRODUCT_ID = cut_quantity.style
WHERE
date(cut_quantity.datetime) >= date("'.$fromdate.'")
AND date(cut_quantity.datetime) <= date("'.$todate.'")
GROUP BY
mis.pl_products.PRODUCT_ID) INS
LEFT OUTER JOIN mis.pl_orders ON mis.pl_orders.PRODUCT_ID=INS.PRODUCT_ID
LEFT OUTER JOIN home.c_oc ON home.c_oc.oc_id=mis.pl_orders.ORDER_ID
LEFT OUTER JOIN mis.wip_cut ON mis.wip_cut.ORDER_ID=mis.pl_orders.ORDER_ID
LEFT OUTER JOIN mis.wip_cutble ON mis.wip_cutble.ORDER_ID=mis.pl_orders.ORDER_ID
LEFT OUTER JOIN ef.factory_master ON ef.factory_master.id=INS.factory
where IFNULL(home.c_oc.dt,date(mis.pl_orders.CUT_COMPLETE_DATE)) >= date("'.$fromdate.'")
AND IFNULL(home.c_oc.dt,date(mis.pl_orders.CUT_COMPLETE_DATE)) <= date("'.$todate.'")
GROUP BY
INS.factory,
mis.pl_orders.ORDER_NAME';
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

function export_smpl_dump($data) {   
            $db = self::connect();
            session_name("megaerp");
            session_start();
            $factory = $_SESSION['Location'];
            extract($data);
            $sql='SELECT *
FROM(
SELECT
packing_weight_list_master.style,
packing_weight_list_master.internal_fabric_type,
packing_weight_list_master.grn_date,
DATEDIFF(NOW(),packing_weight_list_master.grn_date) AS date_diff
FROM
packing_weight_list_master
WHERE
packing_weight_list_master.internal_fabric_type IS NOT NULL
GROUP BY
packing_weight_list_master.style,
packing_weight_list_master.internal_fabric_type
ORDER BY
GROUP_CONCAT(DISTINCT packing_weight_list_master.ins_status) DESC) all_data
WHERE
all_data.ins_status IS NULL AND
all_data.style NOT IN (SELECT
deleted_style_master.style
FROM `deleted_style_master`
GROUP BY
deleted_style_master.style)';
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




function export_cutting_incentive_dump($data) {   
            $db = self::connect();
            session_name("megaerp");
            session_start();
            $factory = $_SESSION['Location'];
            extract($data);
            $sql='SELECT
WH.factory_name,
WH.date,
emp_groups.emp_number,
ef.emplyee_details.DesignationName,
ef.emplyee_details.`Known Name`,
emp_groups.group_name,
IFNULL(WH.wh,0) as WH,
IFNULL(SAH.SAH,0) as SAH,
IFNULL((SAH.SAH/WH.wh),0) as effi,
WK.emps as wks,
OTHER.emps as OTHERS,
LV.lv,
LV.unapproved,
LV.rate as lv_rate,
CASE 
WHEN  (emp_groups.group_name IN ("Other"))
THEN
LEAST((ROUND((IFNULL(cutting_incentive_slabs.val,0)*(WK.emps*0.4))/OTHER.emps)),IFNULL(cutting_incentive_slabs.val,0))

WHEN  (emp_groups.group_name IN ("Staff"))
THEN
LEAST((ROUND((IFNULL(cutting_incentive_slabs.val,0)*(STAFF.ec))/STAFF.emps)*IFNULL(incentive_dec_multi.multi,1)),IFNULL(cutting_incentive_slabs.val,0))
WHEN  (emp_groups.group_name IN ("Wroker"))
THEN
IFNULL(cutting_incentive_slabs.val,0)
END
 as val
FROM
(SELECT
ef.factory_master.factory_name,
date(ef.emp_wh_master.date) as date,
SUM(ef.emp_wh_master.wh) as wh
FROM
ef.emp_wh_master
INNER JOIN home.emp_groups ON home.emp_groups.emp_number=ef.emp_wh_master.emp_number
INNER JOIN ef.factory_master ON ef.emp_wh_master.Location=ef.factory_master.id
where date(ef.emp_wh_master.date) >= date("'.$fromdate.'")
AND date(ef.emp_wh_master.date) <= date("'.$todate.'")
AND emp_groups.group_name="Wroker"
AND MONTH(home.emp_groups.date)=MONTH("'.$todate.'")
AND YEAR(home.emp_groups.date)=YEAR("'.$todate.'")
GROUP BY
ef.emp_wh_master.Location,date(ef.emp_wh_master.date))WH

LEFT OUTER JOIN 

(SELECT
PROD.GROUP_NAME,
PROD.UPDATE_DATE,
(SUM(PROD.UPDATE_QTY*ef.operation_breakdown_master.cutting_smv)/60) as SAH
FROM
(SELECT
ef.factory_master.factory_name as GROUP_NAME,
mis.pl_products.PRODUCT_NAME,
date(cut_quantity.datetime) as UPDATE_DATE,
cut_quantity.line_no as ROW_NAME,
SUM(cut_quantity.plan_quantity) as UPDATE_QTY
FROM
cut_quantity
LEFT OUTER JOIN ef.factory_master ON ef.factory_master.id=cut_quantity.factory

LEFT OUTER JOIN mis.pl_products ON mis.pl_products.PRODUCT_ID = cut_quantity.style
WHERE
	date(cut_quantity.datetime) >= date("'.$fromdate.'")
AND date(cut_quantity.datetime) <= date("'.$todate.'")
GROUP BY
ef.factory_master.factory_name,
mis.pl_products.PRODUCT_NAME,
date(cut_quantity.datetime),
cut_quantity.line_no
) PROD
LEFT OUTER JOIN ef.operation_breakdown_master ON ef.operation_breakdown_master.style_code=PROD.PRODUCT_NAME
AND ef.operation_breakdown_master.bd_type IS NULL
GROUP BY
PROD.UPDATE_DATE,
PROD.GROUP_NAME)SAH ON SAH.GROUP_NAME=WH.factory_name AND SAH.UPDATE_DATE=WH.date
LEFT OUTER JOIN cutting_incentive_slabs 
ON cutting_incentive_slabs.min_ef <=(SAH.SAH/WH.wh) AND cutting_incentive_slabs.max_ef > (SAH.SAH/WH.wh)
INNER JOIN ef.emplyee_details ON ef.emplyee_details.Location=WH.factory_name
INNER JOIN home.emp_groups ON home.emp_groups.emp_number=ef.emplyee_details.Number
AND ef.emplyee_details.flag=1
AND MONTH(home.emp_groups.date)=MONTH("'.$todate.'")
AND YEAR(home.emp_groups.date)=YEAR("'.$todate.'")
LEFT OUTER JOIN (SELECT
COUNT(emp_groups.emp_number) as emps,
ef.emplyee_details.Location
FROM
emp_groups
INNER JOIN ef.emplyee_details ON ef.emplyee_details.Number=emp_groups.emp_number
WHERE  emp_groups.group_name="Wroker"
AND MONTH(home.emp_groups.date)=MONTH("'.$todate.'")
AND YEAR(home.emp_groups.date)=YEAR("'.$todate.'")
AND emp_groups.system_name="cutting"
GROUP BY
ef.emplyee_details.Location) WK ON WK.Location=ef.emplyee_details.Location

LEFT OUTER JOIN (SELECT
COUNT(emp_groups.emp_number) as emps,
ef.emplyee_details.Location
FROM
emp_groups
INNER JOIN ef.emplyee_details ON ef.emplyee_details.Number=emp_groups.emp_number
WHERE  emp_groups.group_name IN ("Other")
AND MONTH(home.emp_groups.date)=MONTH("'.$todate.'")
AND YEAR(home.emp_groups.date)=YEAR("'.$todate.'")
AND emp_groups.system_name="cutting"
GROUP BY
ef.emplyee_details.Location) OTHER ON OTHER.Location=ef.emplyee_details.Location
LEFT OUTER JOIN incentive_dec_multi ON incentive_dec_multi.`dec`=ef.emplyee_details.DesignationName
LEFT OUTER JOIN (SELECT
COUNT(emp_groups.emp_number) as emps,
ef.emplyee_details.Location,
incentive_dec_multi.gp,
incentive_dec_multi.ec
FROM
emp_groups
INNER JOIN ef.emplyee_details ON ef.emplyee_details.Number=emp_groups.emp_number
INNER JOIN incentive_dec_multi ON incentive_dec_multi.`dec`=ef.emplyee_details.DesignationName
WHERE  emp_groups.group_name IN ("Staff")
AND MONTH(home.emp_groups.date)=MONTH("'.$todate.'")
AND YEAR(home.emp_groups.date)=YEAR("'.$todate.'")
AND emp_groups.system_name="cutting"
GROUP BY
ef.emplyee_details.Location,incentive_dec_multi.gp) STAFF ON 
STAFF.Location=ef.emplyee_details.Location AND STAFF.gp=incentive_dec_multi.gp

LEFT OUTER JOIN (
  SELECT
            CASE
    WHEN (
        IFNULL(wd.lv, 0) - IFNULL(PRE.preapproved, 0)
    ) > 0 THEN
        0
    WHEN (IFNULL(wd.lv, 0)) > 3 THEN
        0
    WHEN (IFNULL(wd.lv, 0)) > 2 THEN
        0.5
    ELSE
        1
     END AS rate,
 
    ef.emplyee_details.Location factory,
        ef.emplyee_details.Number,
        IFNULL(wd.lv, 0) AS lv,
        (
            IFNULL(wd.lv, 0) - IFNULL(PRE.preapproved, 0)
        ) AS unapproved
    FROM
        ef.emplyee_details
    LEFT OUTER JOIN (
        SELECT
            emp_wh_master.emp_number,
            SUM(emp_wh_master.expected) AS expected,
            SUM(
                emp_wh_master.present_leave
            ) AS present,
            SUM(
                CASE
                WHEN emp_wh_master.expected = 1 THEN
                    emp_wh_master.expected - emp_wh_master.present_leave
                ELSE
                    0
                END
            ) AS lv,
            SUM(
                emp_wh_master.present_leave
            ) / SUM(emp_wh_master.expected) AS ct
        FROM
            ef.emp_wh_master
        WHERE
            emp_wh_master.expected = 1
        AND MONTH(emp_wh_master.date) = MONTH("'.$todate.'")
        AND YEAR(emp_wh_master.date) = YEAR("'.$todate.'")
AND DATE(emp_wh_master.date)<=DATE("'.$todate.'")
        GROUP BY
            emp_wh_master.emp_number
    ) wd ON wd.emp_number = emplyee_details.Number
    LEFT OUTER JOIN (
        SELECT
            emp_wh_master.emp_number,
            SUM(emp_wh_master.`leave`) AS preapproved
        FROM
            ef.emp_wh_master
        WHERE
          MONTH(emp_wh_master.date) = MONTH("'.$todate.'")
        AND YEAR(emp_wh_master.date) = YEAR("'.$todate.'")
AND DATE(emp_wh_master.date)<=DATE("'.$todate.'")
        AND emp_wh_master.preapproved = 1
        GROUP BY
            emp_wh_master.emp_number
    ) PRE ON PRE.emp_number = emplyee_details.Number
    WHERE
        ef.emplyee_details.flag = 1
) LV ON LV.factory=WH.factory_name AND LV.Number=emp_groups.emp_number';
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

function export_cutting_incentive_last($data) {   
            $db = self::connect();
            session_name("megaerp");
            session_start();
            $factory = $_SESSION['Location'];
            extract($data);
            
            $sql='SELECT
WH.factory_name,
WH.date,
emp_groups.emp_number,
ef.emplyee_details.DesignationName,
ef.emplyee_details.`Known Name`,
emp_groups.group_name,
SUM(IFNULL(WH.wh,0)) as WH,
SUM(IFNULL(SAH.SAH,0)) as SAH,
IFNULL((SUM(SAH.SAH)/SUM(WH.wh)),0) as effi,
WK.emps as wks,
OTHER.emps as OTHERS,
LV.lv,
LV.unapproved,
LV.rate as lv_rate,
CTBLE.cut_ctble,
CASE 
WHEN  (emp_groups.group_name IN ("Staff"))
THEN
(SUM(LEAST((ROUND((IFNULL(cutting_incentive_slabs.val,0)*(STAFF.ec))/STAFF.emps)*IFNULL(incentive_dec_multi.multi,1)),(IFNULL(cutting_incentive_slabs.val,0))))*CTBLE.rate)*LV.rate

ELSE
(SUM(IFNULL(cutting_incentive_slabs.val,0)))*LV.rate
END
 as val
FROM
(SELECT
ef.factory_master.factory_name,
date(ef.emp_wh_master.date) as date,
SUM(ef.emp_wh_master.wh) as wh
FROM
ef.emp_wh_master
INNER JOIN home.emp_groups ON home.emp_groups.emp_number=ef.emp_wh_master.emp_number
INNER JOIN ef.factory_master ON ef.emp_wh_master.Location=ef.factory_master.id
where date(ef.emp_wh_master.date) >= date("'.$fromdate.'")
AND date(ef.emp_wh_master.date) <= date("'.$todate.'")
AND emp_groups.group_name="Wroker"
AND MONTH(home.emp_groups.date)=MONTH("'.$todate.'")
AND YEAR(home.emp_groups.date)=YEAR("'.$todate.'")
GROUP BY
ef.emp_wh_master.Location,date(ef.emp_wh_master.date))WH

LEFT OUTER JOIN 

(SELECT
PROD.GROUP_NAME,
PROD.UPDATE_DATE,
(SUM(PROD.UPDATE_QTY*ef.operation_breakdown_master.cutting_smv)/60) as SAH
FROM
(SELECT
ef.factory_master.factory_name as GROUP_NAME,
mis.pl_products.PRODUCT_NAME,
date(cut_quantity.datetime) as UPDATE_DATE,
cut_quantity.line_no as ROW_NAME,
SUM(cut_quantity.plan_quantity) as UPDATE_QTY
FROM
cut_quantity
LEFT OUTER JOIN ef.factory_master ON ef.factory_master.id=cut_quantity.factory

LEFT OUTER JOIN mis.pl_products ON mis.pl_products.PRODUCT_ID = cut_quantity.style
WHERE
	date(cut_quantity.datetime) >= date("'.$fromdate.'")
AND date(cut_quantity.datetime) <= date("'.$todate.'")
GROUP BY
ef.factory_master.factory_name,
mis.pl_products.PRODUCT_NAME,
date(cut_quantity.datetime),
cut_quantity.line_no
) PROD
LEFT OUTER JOIN ef.operation_breakdown_master ON ef.operation_breakdown_master.style_code=PROD.PRODUCT_NAME
AND ef.operation_breakdown_master.bd_type IS NULL
GROUP BY
PROD.UPDATE_DATE,
PROD.GROUP_NAME)SAH ON SAH.GROUP_NAME=WH.factory_name AND SAH.UPDATE_DATE=WH.date
LEFT OUTER JOIN cutting_incentive_slabs 
ON cutting_incentive_slabs.min_ef <=(SAH.SAH/WH.wh) AND cutting_incentive_slabs.max_ef > (SAH.SAH/WH.wh)
INNER JOIN ef.emplyee_details ON ef.emplyee_details.Location=WH.factory_name
INNER JOIN home.emp_groups ON home.emp_groups.emp_number=ef.emplyee_details.Number
AND ef.emplyee_details.flag=1
AND MONTH(home.emp_groups.date)=MONTH("'.$todate.'")
AND YEAR(home.emp_groups.date)=YEAR("'.$todate.'")
LEFT OUTER JOIN (SELECT
COUNT(emp_groups.emp_number) as emps,
ef.emplyee_details.Location
FROM
emp_groups
INNER JOIN ef.emplyee_details ON ef.emplyee_details.Number=emp_groups.emp_number
WHERE  emp_groups.group_name="Wroker"
AND MONTH(home.emp_groups.date)=MONTH("'.$todate.'")
AND YEAR(home.emp_groups.date)=YEAR("'.$todate.'")
AND emp_groups.system_name="cutting"
GROUP BY
ef.emplyee_details.Location) WK ON WK.Location=ef.emplyee_details.Location

LEFT OUTER JOIN (SELECT
COUNT(emp_groups.emp_number) as emps,
ef.emplyee_details.Location
FROM
emp_groups
INNER JOIN ef.emplyee_details ON ef.emplyee_details.Number=emp_groups.emp_number
WHERE  emp_groups.group_name IN ("Other")
AND MONTH(home.emp_groups.date)=MONTH("'.$todate.'")
AND YEAR(home.emp_groups.date)=YEAR("'.$todate.'")
AND emp_groups.system_name="cutting"
GROUP BY
ef.emplyee_details.Location) OTHER ON OTHER.Location=ef.emplyee_details.Location
LEFT OUTER JOIN incentive_dec_multi ON incentive_dec_multi.`dec`=ef.emplyee_details.DesignationName
LEFT OUTER JOIN (SELECT
COUNT(emp_groups.emp_number) as emps,
ef.emplyee_details.Location,
incentive_dec_multi.gp,
incentive_dec_multi.ec
FROM
emp_groups
INNER JOIN ef.emplyee_details ON ef.emplyee_details.Number=emp_groups.emp_number
INNER JOIN incentive_dec_multi ON incentive_dec_multi.`dec`=ef.emplyee_details.DesignationName
WHERE  emp_groups.group_name IN ("Staff")
AND MONTH(home.emp_groups.date)=MONTH("'.$todate.'")
AND YEAR(home.emp_groups.date)=YEAR("'.$todate.'")
AND emp_groups.system_name="cutting"
GROUP BY
ef.emplyee_details.Location,incentive_dec_multi.gp) STAFF ON 
STAFF.Location=ef.emplyee_details.Location AND STAFF.gp=incentive_dec_multi.gp


LEFT OUTER JOIN (
  SELECT
            CASE
    WHEN (
        IFNULL(wd.lv, 0) - IFNULL(PRE.preapproved, 0)
    ) > 0 THEN
        0
    WHEN (IFNULL(wd.lv, 0)) > 3 THEN
        0
    WHEN (IFNULL(wd.lv, 0)) > 2 THEN
        0.5
    ELSE
        1
     END AS rate,
 
    ef.emplyee_details.Location factory,
        ef.emplyee_details.Number,
        IFNULL(wd.lv, 0) AS lv,
        (
            IFNULL(wd.lv, 0) - IFNULL(PRE.preapproved, 0)
        ) AS unapproved
    FROM
        ef.emplyee_details
    LEFT OUTER JOIN (
        SELECT
            emp_wh_master.emp_number,
            SUM(emp_wh_master.expected) AS expected,
            SUM(
                emp_wh_master.present_leave
            ) AS present,
            SUM(
                CASE
                WHEN emp_wh_master.expected = 1 THEN
                    emp_wh_master.expected - emp_wh_master.present_leave
                ELSE
                    0
                END
            ) AS lv,
            SUM(
                emp_wh_master.present_leave
            ) / SUM(emp_wh_master.expected) AS ct
        FROM
            ef.emp_wh_master
        WHERE
            emp_wh_master.expected = 1
        AND MONTH(emp_wh_master.date) = MONTH("'.$todate.'")
        AND YEAR(emp_wh_master.date) = YEAR("'.$todate.'")
AND DATE(emp_wh_master.date)<=DATE("'.$todate.'")
        GROUP BY
            emp_wh_master.emp_number
    ) wd ON wd.emp_number = emplyee_details.Number
    LEFT OUTER JOIN (
        SELECT
            emp_wh_master.emp_number,
            SUM(emp_wh_master.`leave`) AS preapproved
        FROM
            ef.emp_wh_master
        WHERE
          MONTH(emp_wh_master.date) = MONTH("'.$todate.'")
        AND YEAR(emp_wh_master.date) = YEAR("'.$todate.'")
AND DATE(emp_wh_master.date)<=DATE("'.$todate.'")
        AND emp_wh_master.preapproved = 1
        GROUP BY
            emp_wh_master.emp_number
    ) PRE ON PRE.emp_number = emplyee_details.Number
    WHERE
        ef.emplyee_details.flag = 1
) LV ON LV.factory=WH.factory_name AND LV.Number=emp_groups.emp_number

LEFT OUTER JOIN  (SELECT 
SUM(wip_cut.TotalQTY) as cut,
SUM(wip_cutble.TotalQTY) as cutble,
ef.factory_master.factory_name,
((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) as cut_ctble,
CASE 
WHEN ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) < 100 
THEN
0.5
WHEN ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) < 100.5 AND ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) >= 100 
THEN
0.75
WHEN ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) < 101 AND ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) >= 100.5 
THEN
1
WHEN  ((SUM(wip_cut.TotalQTY)/SUM(wip_cutble.TotalQTY))*100) >= 101
THEN
1.25
END
as rate
FROM
(SELECT
mis.pl_products.PRODUCT_ID,
cut_quantity.factory
FROM
cut_quantity
LEFT OUTER JOIN mis.pl_products ON mis.pl_products.PRODUCT_ID = cut_quantity.style
WHERE
date(cut_quantity.datetime) >= date("'.$fromdate.'")
AND date(cut_quantity.datetime) <= date("'.$todate.'")
GROUP BY
mis.pl_products.PRODUCT_ID) INS
LEFT OUTER JOIN mis.pl_orders ON mis.pl_orders.PRODUCT_ID=INS.PRODUCT_ID
LEFT OUTER JOIN home.c_oc ON home.c_oc.oc_id=mis.pl_orders.ORDER_ID
LEFT OUTER JOIN mis.wip_cut ON mis.wip_cut.ORDER_ID=mis.pl_orders.ORDER_ID
LEFT OUTER JOIN mis.wip_cutble ON mis.wip_cutble.ORDER_ID=mis.pl_orders.ORDER_ID
LEFT OUTER JOIN ef.factory_master ON ef.factory_master.id=INS.factory
where IFNULL(home.c_oc.dt,date(mis.pl_orders.CUT_COMPLETE_DATE)) >= date("'.$fromdate.'")
AND IFNULL(home.c_oc.dt,date(mis.pl_orders.CUT_COMPLETE_DATE)) <= date("'.$todate.'")
GROUP BY
INS.factory) CTBLE ON CTBLE.factory_name=WH.factory_name
GROUP BY emp_groups.emp_number';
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


   
function get_ins_smpl_pending_email()
       {
           $db = self::connect();
           $sql="SELECT 
mis.pl_products.PRODUCT_NAME as style,
all_data.internal_fabric_type,
all_data.ins_status,
all_data.grn_date,
all_data.date_diff
FROM(
SELECT
packing_weight_list_master.style,
packing_weight_list_master.internal_fabric_type,
GROUP_CONCAT(DISTINCT packing_weight_list_master.ins_status) AS ins_status,
packing_weight_list_master.grn_date,
DATEDIFF(NOW(),packing_weight_list_master.grn_date) AS date_diff
FROM
packing_weight_list_master
WHERE
packing_weight_list_master.internal_fabric_type IS NOT NULL
GROUP BY
packing_weight_list_master.style,
packing_weight_list_master.internal_fabric_type
ORDER BY
GROUP_CONCAT(DISTINCT packing_weight_list_master.ins_status) DESC) all_data
LEFT OUTER JOIN mis.pl_products ON all_data.style=mis.pl_products.PRODUCT_ID
WHERE
all_data.ins_status IS NULL AND
all_data.style NOT IN (SELECT
deleted_style_master.style
FROM `deleted_style_master`
GROUP BY
deleted_style_master.style) AND

mis.pl_products.PRODUCT_NAME IS NOT NULL";
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol;
        }
        
        
 function get_ins_shade_pending_email()
       {
           $db = self::connect();
           $sql="SELECT

home.packing_weight_list_master.internal_fabric_type,
home.packing_weight_list_master.shade,
home.packing_weight_list_master.roll_no,
home.packing_weight_list_master.lot_no,
home.packing_weight_list_master.grn_date,
DATEDIFF(NOW(),packing_weight_list_master.grn_date) AS date_diff,
mis.pl_products.PRODUCT_NAME as style
FROM
home.packing_weight_list_master
LEFT OUTER JOIN mis.pl_products ON home.packing_weight_list_master.style = mis.pl_products.PRODUCT_ID
WHERE
home.packing_weight_list_master.internal_fabric_type IS NOT NULL AND
home.packing_weight_list_master.shade IS NULL AND
home.packing_weight_list_master.style NOT IN ((SELECT
deleted_style_master.style
FROM `deleted_style_master`
GROUP BY
deleted_style_master.style))";
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol;
        }        
        
  function get_ins_smpl_pending_email_mail()
       {
           $db = self::connect();
           $sql="SELECT
'qa.mg@bamholdings.com,asitha@bamholdings.com,spgunarath@bamholdings.com,k.rathnaweera@bamholdings.com' as email";
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol[0]['email'];
        }
        function get_ins_smpl_pending_email_mail_1()
       {
           $db = self::connect();
           $sql="SELECT
'k.rathnaweera@bamholdings.com' as email";
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol[0]['email'];
        }
        
        function get_ins_shade_pending_email_mail()
       {
           $db = self::connect();
           $sql="SELECT
'qa.mg@bamholdings.com,asitha@bamholdings.com,spgunarath@bamholdings.com,k.rathnaweera@bamholdings.com' as email";
           $result = $db->query($sql);
           $bodb=self::bo();
           $rowcol=$bodb->fall($result);
           return $rowcol[0]['email'];
        }
        
        

function export_act_cut_yy_dump($data) {   
            $db = self::connect();
            session_name("megaerp");
            session_start();
            $factory = $_SESSION['Location'];
            extract($data);
            $sql="SELECT
mis.pl_products.PRODUCT_NAME,
PR.CUSTOMER_NAME,
fabric_aut_master.erp_fab_item,
fabric_aut_master.description,
PR.order_qty as order_qty,
ROUND(YY.pcs,4) as CADPCS,
ROUND(AYY.pcs,4) as APCS,
ROUND(MCUYY.pcs,4) as MCUPCS,
CASE WHEN MCUYY.YY IS NULL 
THEN
'NO'
ELSE
'YES'
END AS CONFIRMED,
ROUND(YY.YY,4) as CADYY,
ROUND(AYY.YY,4) as AYY,
ROUND(MCUYY.YY,4) as MCUYY,
ROUND(YY.ml,4) as CADML,
ROUND(AYY.ml,4) as AML,
ROUND(MCUYY.ml,4) as MCUML,
ROUND(YY.efficiency,4) as CADEF,
ROUND(AYY.efficiency,4) as AEF,
ROUND(MCUYY.efficiency,4) as MCUEF
FROM
fabric_aut_master
LEFT OUTER JOIN (SELECT
fab_cut_master.style_id,
fab_cut_master.item_name,
AVG(fab_cut_master.efficiency) as efficiency,
SUM(QTY.qty*(fab_cut_master.fly_no)) as pcs,
SUM((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (fab_cut_master.fly_no))/SUM(QTY.qty*(fab_cut_master.fly_no)) as YY ,
SUM((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (fab_cut_master.fly_no))/SUM(fab_cut_master.fly_no) as ml
FROM
fab_cut_master
INNER JOIN (SELECT
fab_size_ratio_cut_master.cut_id,
SUM(fab_size_ratio_cut_master.ratio) qty
FROM
fab_size_ratio_cut_master
GROUP BY fab_size_ratio_cut_master.cut_id) QTY ON QTY.cut_id=fab_cut_master.cut_id
where fab_cut_master.flag !=0
GROUP BY 
fab_cut_master.item_name,fab_cut_master.style_id
) YY ON YY.item_name=fabric_aut_master.erp_fab_item AND YY.style_id=fabric_aut_master.style


LEFT OUTER JOIN (SELECT
fab_cut_master.style_id,
fab_cut_master.item_name,
AVG(fab_cut_master.efficiency) as efficiency,
SUM(QTY.qty*(fab_cut_master.fly_no)) as pcs,
SUM((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (fab_cut_master.actual_fly_no))/SUM(QTY.qty*(fab_cut_master.actual_fly_no)) as YY ,
SUM((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (fab_cut_master.actual_fly_no))/SUM(fab_cut_master.actual_fly_no) as ml
FROM
fab_cut_master
INNER JOIN (SELECT
fab_size_ratio_cut_master.cut_id,
SUM(fab_size_ratio_cut_master.ratio) qty
FROM
fab_size_ratio_cut_master
GROUP BY fab_size_ratio_cut_master.cut_id) QTY ON QTY.cut_id=fab_cut_master.cut_id
where fab_cut_master.flag !=0
AND fab_cut_master.recut !=1
GROUP BY 
fab_cut_master.item_name,fab_cut_master.style_id
) AYY ON AYY.item_name=fabric_aut_master.erp_fab_item AND AYY.style_id=fabric_aut_master.style

LEFT OUTER JOIN (SELECT
fab_cut_master.style_id,
fab_cut_master.item_name,
AVG(fab_cut_master.efficiency) as efficiency,
SUM(QTY.qty*(fab_cut_master.fly_no)) as pcs,
SUM((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (fab_cut_master.fly_no))/SUM(QTY.qty*(fab_cut_master.fly_no)) as YY,
SUM((fab_cut_master.marker_length + (IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778)) * (fab_cut_master.fly_no))/SUM(fab_cut_master.fly_no) as ml
FROM
fab_cut_mcu_master fab_cut_master
INNER JOIN (SELECT
fab_size_ratio_cut_master.cut_id,
SUM(fab_size_ratio_cut_master.ratio) as qty
FROM
fab_size_ratio_cut_mcu_master fab_size_ratio_cut_master
GROUP BY fab_size_ratio_cut_master.cut_id) QTY ON QTY.cut_id=fab_cut_master.cut_id
where fab_cut_master.flag !=0
GROUP BY 
fab_cut_master.item_name,fab_cut_master.style_id) MCUYY 
ON MCUYY.item_name=fabric_aut_master.erp_fab_item AND MCUYY.style_id=fabric_aut_master.style
INNER JOIN (SELECT
mis.pl_orders.PRODUCT_ID,
mis.pl_customers.CUSTOMER_NAME,
MIN(mis.pl_orders.COMPLETE_DATE) as COMPLETE_DATE,
SUM(mis.pl_order_user_defined_values.order_qty) as order_qty
FROM
mis.pl_orders
INNER JOIN mis.pl_order_user_defined_values ON mis.pl_order_user_defined_values.ORDER_ID=mis.pl_orders.ORDER_ID
INNER JOIN mis.pl_products ON  mis.pl_products.PRODUCT_ID=mis.pl_orders.PRODUCT_ID
INNER JOIN mis.pl_customers ON mis.pl_customers.CUSTOMER_ID=mis.pl_products.CUSTOMER_ID
INNER JOIN (SELECT
mis.pl_orders.PRODUCT_ID
FROM
mis.pl_orders
INNER JOIN mis.pl_order_user_defined_values ON mis.pl_order_user_defined_values.ORDER_ID=mis.pl_orders.ORDER_ID
INNER JOIN mis.pl_products ON  mis.pl_products.PRODUCT_ID=mis.pl_orders.PRODUCT_ID
where mis.pl_orders.`STATUS`='F'
GROUP BY mis.pl_orders.PRODUCT_ID
HAVING MIN(mis.pl_order_user_defined_values.complete_month) = '' 
AND MAX(STR_TO_DATE(pl_order_user_defined_values.initial_pcd_date , '%d/%m/%Y')) >= date('2016-11-01')
AND MAX(STR_TO_DATE(pl_order_user_defined_values.initial_pcd_date , '%d/%m/%Y')) <= date(NOW())
) PD ON PD.PRODUCT_ID=mis.pl_orders.PRODUCT_ID
where mis.pl_orders.`STATUS`='F'
GROUP BY mis.pl_orders.PRODUCT_ID
) PR ON PR.PRODUCT_ID=fabric_aut_master.style
INNER JOIN mis.pl_products ON mis.pl_products.PRODUCT_ID=fabric_aut_master.style
WHERE 
fabric_aut_master.factory=2"; 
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

function export_act_cut_dump($data) {   
            $db = self::connect();
            session_name("megaerp");
            session_start();
            $factory = $_SESSION['Location'];
            extract($data);
            $sql="SELECT 
CUT.PRODUCT_NAME as style,
CUT.fabric_type,
CT.cut_number as marker_number,
CTN.cut_ids,
CUT.act_layers as rl_act_layers,
CT.actual_fly_no as cad_act_layers,
CT.fly_no as plan_layers,
CUT.balance_yards,
CUT.layer_yards,
CT.ratio,
CUT.act_layers*CT.ratio as rl_pcs,
CT.actual_fly_no*CT.ratio as cad_pcs,
CT.fly_no*CT.ratio as plan_pcs  FROM
(SELECT
bg_layering_details.cut_plan_id,
bg_layering_details.cut_num,
mis.pl_products.PRODUCT_NAME,
bg_layering_details.fabric_type,
SUM(bg_layering_details.act_layers) as act_layers,
SUM(bg_layering_details.balance_yards) as balance_yards,
SUM(bg_layering_details.act_marker_length * bg_layering_details.act_layers) as layer_yards
FROM
bg_layering_details
JOIN mis.pl_products ON (mis.pl_products.PRODUCT_ID = bg_layering_details.style_id)
where date(bg_layering_details.inserted_time)=date(NOW())
GROUP BY bg_layering_details.cut_plan_id) CUT
LEFT OUTER JOIN (SELECT
home.fab_cut_master.cut_id,
home.fab_cut_master.actual_fly_no,
home.fab_cut_master.fly_no,
home.fab_cut_master.cut_number,
SUM(home.fab_size_ratio_cut_master.ratio) as ratio
FROM
home.fab_cut_master
INNER JOIN home.fab_size_ratio_cut_master ON home.fab_cut_master.cut_id = home.fab_size_ratio_cut_master.cut_id
GROUP BY home.fab_cut_master.cut_id) CT ON CT.cut_id=CUT.cut_num

LEFT OUTER JOIN (SELECT
bg_cutting_plan_master.id,
SUM(bg_cutting_plan_master.layers) as layers,
GROUP_CONCAT(bg_cutting_plan_master.cut_id) as cut_ids
FROM
bg_cutting_plan_master
where bg_cutting_plan_master.process=1
AND bg_cutting_plan_master.layers >0
AND bg_cutting_plan_master.active_flag = 1
GROUP BY bg_cutting_plan_master.id) CTN ON CTN.id=CUT.cut_plan_id
ORDER BY
CUT.PRODUCT_NAME,
CUT.fabric_type,
CUT.cut_plan_id";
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


function export_fab_td($data) {   
            $db = self::connect();
            session_name("megaerp");
            session_start();
            $factory = $_SESSION['Location'];
            extract($data);
            $sql='SELECT REQ.PRODUCT_NAME,REQ.item_name,REQ.last_req,REQ.REQ_YARDS,IFNULL(ISSUE.issue_qty,0) as ISSUE_YARDS,IFNULL(REQ.REQ_YARDS,0)-IFNULL(ISSUE.issue_qty,0) as DIF_YARDS FROM
(SELECT
MAX(bg_cutting_plan_master.date) as last_req,
mis.pl_products.PRODUCT_NAME,
fab_cut_master.item_name,
IFNULL(round(SUM(((((fab_cut_master.marker_length+(IFNULL(fab_cut_master.marker_length_inch,0)*0.0277778) )*(IFNULL(bg_cutting_plan_master.layers,fab_cut_master.fly_no))))/100)*103)),0) as REQ_YARDS
FROM
fab_cut_master
INNER JOIN bg_cutting_plan_master ON bg_cutting_plan_master.cut_no=fab_cut_master.cut_id
INNER JOIN mis.pl_products ON mis.pl_products.PRODUCT_ID=fab_cut_master.style_id
where  bg_cutting_plan_master.active_flag = 1
AND bg_cutting_plan_master.process=1
AND bg_cutting_plan_master.date IS NOT NULL
AND bg_cutting_plan_master.date >= ("2016-01-01")
GROUP BY mis.pl_products.PRODUCT_ID,fab_cut_master.item_name) REQ
LEFT OUTER JOIN (SELECT
mis.pl_products.PRODUCT_NAME,
sd_fabric_issue_data.fab_type,
SUM(sd_fabric_issue_data.qty) as issue_qty
FROM
sd_fabric_issue_data
INNER JOIN mis.pl_products ON mis.pl_products.PRODUCT_ID=sd_fabric_issue_data.style_id
where sd_fabric_issue_data.active_flag=1
GROUP BY mis.pl_products.PRODUCT_NAME,
sd_fabric_issue_data.fab_type) ISSUE ON ISSUE.PRODUCT_NAME=REQ.PRODUCT_NAME AND ISSUE.fab_type=REQ.item_name
';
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



function export_completed_smpl_damp($data) {   
            $db = self::connect();
            session_name("megaerp");
            session_start();
            $factory = $_SESSION['Location'];
            extract($data);
            $sql="SELECT
	concat(
		'MCL-',
		`crm`.`sample_room_incentive_master`.`id`
	) AS `barcode`,
	'DEVELOPMENT' AS Sample,
	`crm`.`sample_room_incentive_master`.`design_reference` AS `design_reference`,
	`crm`.`tblmasbuyer`.`strBuyerName` AS `Buyer`,
	`crm`.`tblmasbuyerdepartment`.`strBuyerDepartmentName` AS `Department`,
	`crm`.`tblmasseason`.`strSeasonName` AS `Season`,
	`crm`.`sample_room_incentive_master`.`qty` AS `qty`,
	`crm`.`sample_room_incentive_master`.`item` AS `item`,
	`crm`.`sample_room_incentive_master`.`type` AS `type`,
	cast(
		`crm`.`sample_room_incentive_master`.`date_mention` AS date
	) AS `Date`
FROM
	(
		(
			(
				(
					`crm`.`sample_room_incentive_master`
					JOIN `crm`.`costing_order_master` ON (
						(
							`crm`.`sample_room_incentive_master`.`design_reference` = `crm`.`costing_order_master`.`design_reference`
						)
					)
				)
				JOIN `crm`.`tblmasbuyer` ON (
					(
						`crm`.`costing_order_master`.`buyer_id` = `crm`.`tblmasbuyer`.`intBuyerId`
					)
				)
			)
			JOIN `crm`.`tblmasbuyerdepartment` ON (
				(
					`crm`.`costing_order_master`.`department_id` = `crm`.`tblmasbuyerdepartment`.`intBuyerDepartmentId`
				)
			)
		)
		JOIN `crm`.`tblmasseason` ON (
			(
				`crm`.`costing_order_master`.`season_id` = `crm`.`tblmasseason`.`intSeasonId`
			)
		)
	)
WHERE
			
	(crm.sample_room_incentive_master.date_mention)>=DATE('$from_date') AND
(crm.sample_room_incentive_master.date_mention)<=DATE('$to_date') 
GROUP BY
	`crm`.`sample_room_incentive_master`.`design_reference`,
	`crm`.`sample_room_incentive_master`.`item`,
	`crm`.`sample_room_incentive_master`.`type`
UNION ALL
	SELECT
		concat(
			'MCLB-',
			`crm`.`sample_room_incentive_master`.`id`
		) AS `barcode`,
		'BULK' AS Sample,
		`crm`.`sample_room_incentive_master`.`design_reference` AS `design_reference`,
		`mis`.`pl_customers`.`CUSTOMER_NAME` AS `Buyer`,
		`mis`.`pl_product_user_defined_values`.`depatment` AS `Department`,
		`mis`.`pl_product_user_defined_values`.`season` AS `SeasonName`,
		`crm`.`sample_room_incentive_master`.`qty` AS `qty`,
		`crm`.`sample_room_incentive_master`.`item` AS `item`,
		`crm`.`sample_room_incentive_master`.`type` AS `type`,
		cast(
			`crm`.`sample_room_incentive_master`.`date_mention` AS date
		) AS `date`

	FROM
		(
			(
				(
					`crm`.`sample_room_incentive_master`
					JOIN `mis`.`pl_products` ON (
						(
							`crm`.`sample_room_incentive_master`.`design_reference` = `mis`.`pl_products`.`PRODUCT_NAME`
						)
					)
				)
				JOIN `mis`.`pl_customers` ON (
					(
						`mis`.`pl_products`.`CUSTOMER_ID` = `mis`.`pl_customers`.`CUSTOMER_ID`
					)
				)
			)
			JOIN `mis`.`pl_product_user_defined_values` ON (
				(
					`mis`.`pl_products`.`PRODUCT_ID` = `mis`.`pl_product_user_defined_values`.`PRODUCT_ID`
				)
			)
		)
	WHERE
		(crm.sample_room_incentive_master.date_mention)>=DATE('$from_date') AND
(crm.sample_room_incentive_master.date_mention)<=DATE('$to_date') 
		
	GROUP BY
		`crm`.`sample_room_incentive_master`.`design_reference`,
		`crm`.`sample_room_incentive_master`.`item`,
		`crm`.`sample_room_incentive_master`.`type`


";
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
