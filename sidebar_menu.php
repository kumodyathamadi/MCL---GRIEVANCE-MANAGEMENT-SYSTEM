<ul class="sidebar-menu">
<li class="header">MAIN NAVIGATION</li>
<?php
require_once('controllers/system_db.php');
$systemAccess = new system_db();
$menuP=$systemAccess->get_left_navigation_menu();
foreach ($menuP as $menuPThis) {
    if($menuPThis['name']==$page)
    {
          if($menuPThis['action']==true)
        {
          $menuMainNow=$menuPThis;    
        }
 else {
     $menuMainNow=$menuPThis; 
     $menuMainNowID=$menuPThis['id'];
     $menuMainNowPID=$menuPThis['parent_id'];     
      }
    }

      if($menuPThis['name']==$lastpage)
    {
        $menuMainNowID=$menuPThis['id'];
        $menuMainNowPID=$menuPThis['parent_id'];
    }
}
////////////////////////////////////////////

////////////////////////////////////////////

$menuMain=$systemAccess->get_left_navigation_menu_parents();
ksort($menuMain);

foreach ($menuMain as $menuMainThis) {  

 if($menuMainThis['parent'] == true)
 {
 if($menuMainThis['id']==$menuMainNowPID || $menuMainThis['id']==$menuMainNowID)
 {
     
       print <<<END
     <li class="active treeview">
     <a href="#"><i class="fa {$menuMainThis['icon']}"></i> <span>{$menuMainThis['lable']}</span> <i class="fa fa-angle-left pull-right"></i></a>
     <ul class="treeview-menu">
      
END;
 }
 else
 {
    print  <<<END
<li class="treeview">
<a href="#"><i class="fa {$menuMainThis['icon']}"></i> <span>{$menuMainThis['lable']}</span> <i class="fa fa-angle-left pull-right"></i></a>
<ul class="treeview-menu">         
END;
 }
$menuSub=$systemAccess->get_left_navigation_menu_sub($menuMainThis['id']);
//  ///////////////////////////////////////////    
//
////////////////////////////////////////////////
foreach ($menuSub as $menuSubThis) {
$pieces = $menuSubThis['user_level'];
 $result11 = explode(",", $pieces);
 
if(in_array($userlevel,$result11)==true)
 
 {
 if($menuSubThis['id']==$menuMainNowID )
 {    
print <<<END
     <li class="active"><a href="index.php?page={$menuSubThis['name']}&tableID={$menuSubThis['table_id']}"><i class="fa {$menuSubThis['icon']}"></i>{$menuSubThis['lable']}</a></li>
       
END;
 }
 
 else {
     print <<<END
    <li class=""><a href="index.php?page={$menuSubThis['name']}&tableID={$menuSubThis['table_id']}"><i class="fa {$menuSubThis['icon']}"></i>{$menuSubThis['lable']}</a></li>        
END;
 }
 
}
}


print <<<END
      </ul>
      </li>  
END;

 }
 
 ////////////////////////////////////
 
 
else {
    if($menuMainThis['id']==$menuMainNowPID || $menuMainThis['id']==$menuMainNowID)
 {
print <<<END
<li class="active">
<a href="index.php?page={$menuMainThis['name']}"><i class="fa {$menuMainThis['icon']}"></i> <span>{$menuMainThis['lable']}</span></a>
</li>
END;
 }
 else {
    print <<<END
     
<li>
<a href="index.php?page={$menuMainThis['name']}"><i class="fa {$menuMainThis['icon']}"></i> <span>{$menuMainThis['lable']}</span></a>
</li>
    
END;
           
 }
}

}
?> 
 </ul>