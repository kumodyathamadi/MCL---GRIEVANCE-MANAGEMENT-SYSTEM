


<?php

$style_no = $_GET["style_no"];
 
require_once ('dbUpdate_dana_TNA_GRID.php');
$dataAccess = new dbUpdate();
$array= $dataAccess->get_main_activity();
$arraypw= $dataAccess->get_style_tna();







 print   <<<END
 <table>
<tr>
<td style="width:105px;">Activity</td>
END;
 
 
 foreach ($array as $value) {

 print   <<<END
 
   <td align="center" style="width:150px; color: black;background: #CCFF77;padding: 10px;border-radius: 10px;font-weight: bold;font-size:8px;font-family: cursive;"><p> {$value['Activity']}</p>  
        
   </td>   
 
END;
 
}
 
 

print   <<<END
</tr>
END;



  

$arrayid= $dataAccess->get_style_tna($arraypw['Style']);
 
print   <<<END
<tr>
<td style="width:105px;font-size:10px;">{$arraypw['Style']}</td>
END;





 
 foreach ($arrayid as $value2) {
 
  
 print   <<<END
 
   <td align="center" style="width:80px;"><input id='{$value2['Style']}'value='{$value2['Due_date']}' name='{$value2['Style']}' style="width:80px;font-size:14px;background:{$value2['RESULT']}; color: black;" readonly='true' type='text'/>
    
    
   </td>   
 
END;


 
}
print   <<<END
</tr>
END;

 
 



print   <<<END
</table>
</br>
</br>
</br>
 
</br>

END;
 
 
 
?>

