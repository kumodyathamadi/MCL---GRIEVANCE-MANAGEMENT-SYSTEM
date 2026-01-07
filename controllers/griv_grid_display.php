<!DOCTYPE html> 



<style>
/* Safari syntax */
:-webkit-full-screen {
  background-color: yellow;
}

/* IE11 */
:-ms-fullscreen {
  background-color: yellow;
}

/* Standard syntax */
:fullscreen {
  background-color: yellow;
}

/* Style the button */
button {
  padding: 20px;
  font-size: 20px;
}


.red_high{
        color: red;
        font-weight: bold;
    }

    .blinking{
        animation:blinkingText 2.0s infinite;
    }
    @keyframes blinkingText{

        49%{    color: transparent; }
    }



</style>


        
                    
    </head>
    
    <body>

<div class="box box-default">

    <!-- /.box-header -->

 <form id="cut_add" name="cut_add" class="form" >
        <div class="box-body" >

<div class="row">


<?php



$dept_issue_goes = $_GET["dept_issue_goes"];


require_once ('dbUpdate_emp_grievance.php');
$dataAccess = new dbUpdate();
$array= $dataAccess->gett_complaint_vise($dept_issue_goes);

                   

foreach ($array as $value) {
              
                        print <<<END
          
                    


 			<div class="progress">
                <div class="progress-bar bg-green" style="width:100%"></div>
            </div>
			  
	<div class = "text-center" style='color:blue; font-weight:bold; font-size: 14px; text-align: left; '>
			<b><th class="text-center">EMP NAME:</th></b>
			<th class="text-center">{$value['emp_name']}</th> </br><br>
	</div>	
	<div class = "text-center" style='text-align: left; font-size: 12px; height: 150px; width: 400px;'>	
			<b><th class="text-center"  >EMP NUMBER: </th>  </b>
			<th class="text-center">{$value['emp_number']}</th> </br>
			
			<b><th class="text-center">NATURE OF EMP:</th> </b>
			<th class="text-center">{$value['nature_of_empl']}</th> <br>
			
			<b><th class="text-center"  >DATE OF INCIDENT:</th>  </b>
			<th class="text-center">{$value['date_of_Incident']}</th> </br>
			
			<b><th class="text-center">TIME OF INCIDENT:</th> </b> 
			<th class="text-center">{$value['time_of_Incident']}</th> <br>
			
			<b><th class="text-center">LOCATION OF INCIDENT:</th> </b>
			<th class="text-center">{$value['location_Incident']}</th> <br>
			
			<b><th class="text-center">WITNESS NAME/S:</th> </b>
			<th class="text-center">{$value['witnesses_name']}</th> <br>
			
			<b><th class="text-center"  >DESCRIBE INCIDENT: </th>  </b>
			<th class="text-center">{$value['describe_Incident']}</th> </br>
			
			<b><th class="text-center">POLICIES VIOLATED:</th> </b>
			<th class="text-center">{$value['policies_violated']}</th> <br>
			
			<b><th class="text-center"  >RESOLUTION REQUIRED:</th>  </b>
			<th class="text-center">{$value['resolution_Req']}</th> </br>
			
			<b><th class="text-center">ASSIGNED FOR:</th> </b> 
			<th class="text-center">{$value['assign_dept']}</th> <br>
			
			<b><th class="text-center">REMARK:</th> </b>
			<th class="text-center">{$value['remark']}</th> <br>
			
		
		</div>			 
                


			<div class="info-box-content">
                <table style="width: 400px">
				
                    <th style=" color:green" class="text-center"></th>     
				
                </table>
 			</div>
 
          
		  </div>
     
        </div>
                    
END;
                    
        }
   ?>







</div>
</div>
</form>
</div>



<script>
var elem = document.documentElement;
function openFullscreen() {
  if (elem.requestFullscreen) {
    elem.requestFullscreen();
  } else if (elem.webkitRequestFullscreen) { /* Safari */
    elem.webkitRequestFullscreen();
  } else if (elem.msRequestFullscreen) { /* IE11 */
    elem.msRequestFullscreen();
  }
}

function closeFullscreen() {
  if (document.exitFullscreen) {
    document.exitFullscreen();
  } else if (document.webkitExitFullscreen) { /* Safari */
    document.webkitExitFullscreen();
  } else if (document.msExitFullscreen) { /* IE11 */
    document.msExitFullscreen();
  }
}

 $(function () {
        
        
       $("body").addClass('sidebar-collapse sidebar-mini');
 
        $(".select2").select2();
        //get_style();
        
    });



</script>
 

 
 
 

