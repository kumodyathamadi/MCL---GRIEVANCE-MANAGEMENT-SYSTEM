<?php

require_once('system_db_report_access.php');
$systemAccess = new system_db();

$id = $_GET['id'];
 

$mdhinfo = $systemAccess->gett_sys_access_to_report($id);
$date = $systemAccess->getDate();

print <<<END
<html>
<body>

<p>Hellooo</p>

				<table class="tftable" border="1" width="100%">
                        <thead>
                            <tr>
                                <td><b>EMP NAME</b></td>
                               	<td><b>EMP NUMBER</b></td>
								<td><b>NATURE OF DEPT</b></td>
                                <td><b>DATE OF INCIDENT</b></td>
								<td><b>LOCATION OF INCIDENT</b></td> 
								<td><b>WITNESS NAME</b></td>
                               	<td><b>INCIDENT OF BRIEFLY</b></td>
								<td><b>VIOLATED POLICIES</b></td> 
                               	<td><b>REQUIRED RESOLUTION</b></td> 
								<td><b>ASSIGN TO </b></td>
								<td><b>REMARK </b></td>
								
								
                              
                      
                            </tr>
                        </thead>
<tbody>
END;
foreach ($mdhinfo as $row) {
print <<<END
                            <tr>
							    <td><a title="">{$row['emp_name']}</a></td>
							    <td><a title="">{$row['emp_number']}</a></td>
								<td><a title="">{$row['nature_of_empl']}</a></td>
								<td><a title="">{$row['date_of_Incident']}</a></td>
								<td><a title="">{$row['location_Incident']}</a></td>
								<td><a title="">{$row['witnesses_name']}</a></td>
								<td><a title="">{$row['describe_Incident']}</a></td>
								<td><a title="">{$row['policies_violated']}</a></td>
								<td><a title="">{$row['resolution_Req']}</a></td>
								<td><a title="">{$row['assign_dept']}</a> </td>
								<td><a title="">{$row['remark']}</a></td>
                                
                       


</tr>
END;
}


print <<<END
 </tbody>
</table> 

                           
                           
</body></html>
END;

?>
