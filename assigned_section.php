<script type="text/javascript">

    var dt;
    var oTable;
	var oTable3;
    var op_category_val;
    var row_id_table = -1;
    var row_counttt;
    var gp_status;
    var LIMITED_IN;
    var di = 0;
	// var aData;
	
		
 function block()
    {
        $.blockUI({css: {
                border: 'none',
                padding: '15px',
                backgroundColor: '#000',
                '-webkit-border-radius': '10px',
                '-moz-border-radius': '10px',
                opacity: .5,
                color: '#fff'
            }});
    }
	




details_to_chart();



   function details_to_chart()
    {

			var id = $('#id').val();
			
			//alert(id);
			 
			$.getJSON("controllers/getDBUp_emp_grievance.php",
                {
                    method: "load_complains",
                   	id:id
                },
                function (a) {$("#dataTables-example").find("tr:not(:first)").remove();
				for (var b in a) {
					
					$('#dataTables-example').append(
						"<tr>" +
							"<td style='text-align: center'>" +
								"<button type='button' class='selectbtn' onclick='load_the_detail(" + a[b]['id'] + ")' title='Select '>" +
									"<i class='fa fa-check-square' style='color:purple;'></i>" +
								"</button>" +
							"</td>" +
							
							
							"<td style='text-align: center'>" + a[b]['id'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['emp_name'] + "</td>" +
							
							"<td style='text-align: center'>" + a[b]['emp_number'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['nature_of_empl'] + "</td>" +		
							"<td style='text-align: left'>" + a[b]['date_of_Incident'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['location_Incident'] + "</td>" +							
							"<td style='text-align: center'>" + a[b]['witnesses_name'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['describe_Incident'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['policies_violated'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['resolution_Req'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['assign_dept'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['remark'] + "</td>" +
							
					
							
						"</tr>"
					);
				}
				
				
				
				 
				
				});
    }





 function load_the_detail(id) {
	 
	 //alert(id);
$("#id").val(id);
 			
            $.getJSON("controllers/getDBUp_emp_grievance.php",
                    {
                        method: "get_ddetails",
                        id:id
						
                    },
					function (a) {
						
							  $("#emp_name").val(a[0]['emp_name']);
							   $("#emp_number").val(a[0]['emp_number']);
							    $("#nature_of_empl").val(a[0]['nature_of_empl']);
								 $("#date_of_Incident").val(a[0]['date_of_Incident']);
								  $("#location_Incident").val(a[0]['location_Incident']);
								   $("#witnesses_name").val(a[0]['witnesses_name']);
								    $("#describe_Incident").val(a[0]['describe_Incident']);
									 $("#policies_violated").val(a[0]['policies_violated']);
									  $("#resolution_Req").val(a[0]['resolution_Req']);    
									   $("#assign_dept").val(a[0]['assign_dept']);
									  	$("#remark").val(a[0]['remark']);              
                        
                    }
					
					);
        
		
		//location.reload()

    }




	function get_last_insert(id) {
		
		
		

    var id = $('#id').val();
	//alert(id);
	var emp_name = $('#emp_name').val();
    var emp_number = $('#emp_number').val();
    var nature_of_empl = $('#nature_of_empl').val();
    var date_of_Incident = $('#date_of_Incident').val();
    var location_Incident = $('#location_Incident').val();
    var witnesses_name = $('#witnesses_name').val();
    var describe_Incident = $('#describe_Incident').val();
    var policies_violated = $('#policies_violated').val();
    var resolution_Req = $('#resolution_Req').val();
	var assign_dept = $('#assign_dept').val();
	var remark = $('#remark').val();
	
	var solution = $('#solution').val();
	var backsssol = $('#backsssol').val();
	var res_person = $('#res_person').val();
        

    if (assign_dept == ''
	) {
    alert("Please fill the required fields!");
    return;
}


    if (confirm("ARE YOU SURE ? ")) {
        //block();

        $.getJSON("controllers/getDBUp_emp_grievance.php", {
            method: "this_is_last_insert",
			id:id,
            emp_name: emp_name,
            emp_number: emp_number,
            nature_of_empl: nature_of_empl,
            date_of_Incident: date_of_Incident,
            location_Incident: location_Incident,
            witnesses_name: witnesses_name,
            describe_Incident: describe_Incident,
            policies_violated: policies_violated,
            resolution_Req: resolution_Req,
			assign_dept:assign_dept,
			remark:remark,
			solution:solution,
			backsssol:backsssol,
			res_person:res_person
			
        })
		
		
		
        .done(function (response) {
            if (response == '1') {
                note('Saved Successfully...', 'shane_done');
                
				
            } else {
                note('Not Saved...', 'error');
            }
        })
        
    }
	
	//location.reload()
}














</script> 

<style>
    
    .head1 {
        background-color: #000000;
        color: white;
        font-weight: bold;
    }
	
	
	
	
    /* Common button styles */
    button {
        border: none;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 5px;
        margin: 0 5px;
        transition: background-color 0.3s ease;
    }
    
    /* Edit button styling (blue) */
    .edit-btn {
        background-color: #007bff;
        color: white;
    }
    
    .edit-btn:hover {
        background-color: #0056b3;
    }
    
    /* Delete button styling (red) */
    .delete-btn {
        background-color: #dc3545;
        color: white;
    }
    
    .delete-btn:hover {
        background-color: #c82333;
    }
    
    /* Style for the Font Awesome icons inside the buttons */
    .fa-pen-to-square, .fa-trash-can {
        font-size: 16px;
    }
    

	
	.overlay-container {
    display: none; /* Initially hide the popup */
    position: fixed; /* Keep it in the same place even when scrolling */
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7); /* Dark semi-transparent background */
    z-index: 1000; /* Ensure it's on top of everything */
    justify-content: center; /* Center the form horizontally */
    align-items: center; /* Center the form vertically */
    transition: opacity 0.3s ease-in-out;
  }

  .overlay-container.show {
    display: flex; /* Display the overlay when the 'show' class is added */
  }

  .form-container {
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    position: relative; /* Allows the close button to be positioned */
    width: 90%;
    max-width: 600px;
  }
  
  .panel{
	  height:auto;
	  }
 
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">




    <div class="row" >
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                          <h3 style="color:#4C24D3; font-family:'Poppins', sans-serif; font-weight:700; letter-spacing:1px;">
                         		 Assigned Grievances Overview
                        </h5>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body" style="height:100%;">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                               <th class="head1"  style="width:20%;">SELECT</th>

                                          	<th class="head1"  style="width:20%;">ID</th>
                                            <th class="head1"  style="width:20%;">EMP NAME</th>
                                          
                                            <th class="head1"  style="width:20%;">EMP NUMBER</th>
                                            <th class="head1"  style="width:20%;">NATURE OF EMP</th>
                                            <th class="head1"  style="width:20%;">DATE OF INCIDENT</th>
                                                                                  
                                            <th class="head1"  style="width:20%;">LOCATION OF INCIDENT</th>
                                            <th class="head1"  style=width="20%">WITNESSES NAME</th>           
                                            <th class="head1"  style="width:20%;">INCIDENT IN BRIEF</th>
                                            <th class="head1"  style="width:20%;">VIOLATED POLICIES</th>
                                            <th class="head1"  style="width:20%;">RESOLUTION REQUIRED</th>
                                             <th class="head1"  style="width:20%;">GRV. ASSIGN TO</th>
                                            <th class="head1"  style="width:20%;">REMARK </th>
                              

                                        </tr>
                                    </thead>
                                   <tbody id="tableBody " style='background-color:#8CFDA4;'>
        					</tbody>
                                        
                                   
                                  
                                </table>
                            </div>
                            <!-- /.table-responsive -->
                           
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
    
                <!-- /.col-lg-12 -->
                
                
<!--COMPLAINS ASSIGN SECTION FOR DEPARTMENT -->  
            
            
<div class="row" >
                <div class="col-lg-12">
                   <div class="panel panel-default" >

                        <div class="panel-heading">
                           FOR DEPARTMENT USE :
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body" style="min-height: 500px;">
                           <div class="row">
                        
                           
                         <div class="col-lg-2 col-xs-6">
                        
                            <div class="form-group">
                                <label>EMP NAME</label>
                                <div class="form-group">
                                    <input id="emp_name" readonly name="emp_name" style="background-color:#98E4F4; color:black;text-align: center; width: 90%;" type="text" class="form-control red_high">
                                     <input id="id" readonly name="id" style="background-color:; color:black;text-align: center; width: 90%;" type="hidden" class="form-control red_high">
                                </div>
                            </div>
                            
                            
                        </div>    
                        
                        
                          <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>EMP NUMBER</label>
                                <div class="form-group">
                                   <input id="emp_number" readonly name="emp_number" style="background-color:#98E4F4; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        
                           <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>NATURE OF DEPT</label>
                                <div class="form-group">
                                    <input id="nature_of_empl" readonly name="nature_of_empl" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        
                          <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>DATE OF INCIDENT</label>
                                <div class="form-group">
                                    <input id="date_of_Incident" readonly name="date_of_Incident" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        
     
                        
                           <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>LOC OF INCIDENT</label>
                                <div class="form-group">
                                    <input id="location_Incident" readonly name="location_Incident" style="background-color:#98E4F4; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>

                        
                         <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>WITNESS NAME</label>
                                <div class="form-group">
                                    <input id="witnesses_name" readonly name="witnesses_name" style="background-color:#98E4F4; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>INCIDENT OF BRIEFLY</label>
                                <div class="form-group">
                                    <input id="describe_Incident" readonly name="describe_Incident" style="background-color:#F1F9A1; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>VIOLATED POLICIES</label>
                                <div class="form-group">
                                    <input id="policies_violated" readonly name="policies_violated" style="background-color:#F1F9A1; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>

                        
                         <div class="col-md-6">
                            <div class="form-group">
                                <label>REQUIRED RESOLUTION</label>
                                <div class="form-group">
                                    <input id="resolution_Req" readonly name="resolution_Req" style="background-color:#F1F9A1; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                         <div class="col-md-6">
                            <div class="form-group">
                                <label>THIS ASSIGN TO</label>
                                <div class="form-group">
                                    <input id="assign_dept" readonly name="assign_dept" style="background-color:#F1F9A1; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                         <div class="col-md-6">
                            <div class="form-group">
                                <label>REMARK</label>
                                <div class="form-group">
                                    <input id="remark" readonly name="remark" style="background-color:#F1F9A1; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>

                          <div class="col-md-6">
                            <div class="form-group">
                                <label>SOLUTION</label>
                                <div class="form-group">
                                    <input id="solution" style="background-color:#9FF9C5; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                   
                                </div>
                            </div>
                        </div>
                        
                      
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>FOLLOW UP</label>
                                <div class="form-group">
                                    <input id="backsssol" style="background-color:#9FF9C5; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>

                        
                           <div class="col-md-6">
                            <div class="form-group">
                                <label>SOLUTION GRANTED PERSON</label>
                                <div class="form-group">
                                    <input id="res_person"  style="background-color:#9FF9C5; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                          <!--<div class="row">
                            <div class="col-md-12">
                
                                <div class="widget">
                                    <iframe id="if1" width=0% height="0px" ></iframe> 
                
                                </div>
                                
                            </div>
        				</div>-->

                        
                     
                        
                        
                <div class="col-lg-2 col-xs-6">
                    <div class="form-group">
                       <div class="form-group">
                          <?php 
							  require_once("class.login.php");
							
							 $user_level = $_SESSION['userlevel'];
							 //echo $user_level.'ddddddddddddd';
							  
							 if($user_level=='2'){
								 
								// echo $user_level.'kkkkkkk';
							  ?>
  
                     <center>
                       <div style=" justify-content: center; align-items: center;">
                          <button type="button" class="btn btn-warning"
                            onClick="get_last_insert();"
                            style="border-style: solid; background-color:#F03232; color:#000000;
                                   height:40px; width:230px; font-size:16px;">
                            PROVIDE SOLUTION
                          </button>
					</div>
                    <center>

			   <?php 
               
             }
               
               ?>              
                       
                                     
                                </div>
                            </div>
                        </div>
                        
                
                        
               
               
                          
                            </div>

                           
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
  

