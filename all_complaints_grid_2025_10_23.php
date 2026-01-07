<script type="text/javascript">

    var dt;
    var oTable;
	var oTable2;
    var op_category_val;
    var row_id_table = -1;
    var row_counttt;
    var gp_status;
    var LIMITED_IN;
    var di = 0;
	
		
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
	





//for table 1


//$(document).ready(function() {
//    oTable2 =  $("#dataTables-example").dataTable({
//		"bJQueryUI": true,
//		"sPaginationType": "full_numbers",
//		"sDom": '<""l>t<"F"fp>',
//                "sAjaxSource": 'controllers/data.php?tableID=1',
//				 "aaSorting": [[1,'asc'],[0,'asc']],
//                         "fnPreDrawCallback": function( oSettings ) {
//  
//   
//    }, "fnDrawCallback": function() {
//		
//		var allNodes = oTable2.fnGetNodes();
//				$('td:eq(7)',oTable2.fnGetNodes()).click(function() {
//				var sp= oTable2.fnGetData(this.parentNode)[7];   
//				window.open('http://192.168.150.80/MCL_SUPPORT/up/'+sp,'Video', 'width=300, height=300');
//					 
//				});        
//
//;        
//
//
//				
//			},          
//                "bServerSide": true,
//                "bDeferRender": true,
//                "bAutoWidth": false,
//                "bScrollCollapse": true,
//                "sScrollX":"100%"
//	});
//	
//	
//	
//
// 
// 
//  });







delete_option();



   function delete_option()
    {

			var id = $('#id').val();
			
			//alert(id);
			 
			$.getJSON("controllers/getDBUp_emp_grievance.php",
                {
                    method: "load_all_the_complains",
                   	id:id
                },
                function (a) {$("#dataTables-example").find("tr:not(:first)").remove();
				for (var b in a) {
					$('#dataTables-example').append(
						"<tr>" +
							"<td style='text-align: center'>" + a[b]['id'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['emp_name'] + "</td>" +
							"<td style='text-align: left'>" + a[b]['date_submitted'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['emp_number'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['nature_of_empl'] + "</td>" +
							"<td style='text-align: left'>" + a[b]['date_submitted'] + "</td>" +
							"<td style='text-align: left'>" + a[b]['time_of_Incident'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['location_Incident'] + "</td>" +
							
							"<td style='text-align: center'>" + a[b]['witnesses_name'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['describe_Incident'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['policies_violated'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['resolution_Req'] + "</td>" +
							"<td style='text-align: left'>" + a[b]['issued_approval'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['issued_approval_date'] + "</td>" +
							
							"<td style='text-align: left'>" + a[b]['hrm_name'] + "</td>" +
							"<td style='text-align: center'>" + a[b]['hrm_date'] + "</td>" +
							
							
							"<td style='text-align: center'>" +
								"<button type='button' class='deletebtn' onclick='remove_Question_ask(" + a[b]['id'] + ")' title='Remove '>" +
									"<i class='fa fa-trash' style='color:red;'></i>" +
								"</button>" +
							"</td>" +
						"</tr>"
					);
				}
				});
    }







    function remove_Question_ask(id) {

        var r = confirm("Do You Wish To Delete This Grievance ?");
        if (r == true) {




            $.getJSON("controllers/getDBUp_emp_grievance.php",
                    {
                        method: "remove_Question_askkkk",
                        id:id
                    },
                    function (a) {
						 if (r == true) {
							 note('Deleted Succesfully...', 'shane_done');
					
                           
                        } else {
							  note('Not Deleted...', 'error');
                           
                           
                        }
                    }
					
					);
        } else {


        }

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
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">




    <div class="row" >
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                          <h3 style="color:#4C24D3; font-family:'Poppins', sans-serif; font-weight:700; letter-spacing:1px;">
                         		 Complaint Management Center
                        </h5>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body" style="height:100%;">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                    
                                          	<th class="head1"  style="width:20%;">ID</th>
                                            <th class="head1"  style="width:20%;">EMP NAME</th>
                                            <th class="head1"  style="width:20%;">DATE SUBMITTED</th>
                                            <th class="head1"  style="width:20%;">EMP NUMBER</th>
                                            <th class="head1"  style="width:20%;">NATURE OF EMP</th>
                                            <th class="head1"  style="width:20%;">DATE OF INCIDENT</th>
                                            <th class="head1"  style="width:20%;">TIME OF INCIDENT</th>                                        
                                            <th class="head1"  style="width:20%;">LOCATION OF INCIDENT</th>
                                            <th class="head1"  style=width="20%">WITNESSES NAME</th>           
                                            <th class="head1"  style="width:20%;">INCIDENT IN BRIEF</th>
                                            <th class="head1"  style="width:20%;">VIOLATED POLICIES</th>
                                            <th class="head1"  style="width:20%;">RESOLUTION REQUIRED</th>
                                        
                                            <th class="head1"  style="width:20%;">ISSUED APPROVAL PERSON</th>
                                            <th class="head1"  style=width="20%">ISSUED APPROVAL DATE</th>
                                            <th class="head1"  style="width:20%;">HRM NAME</th>
                                            <th class="head1"  style=width="20%">HRM DATE</th>
                                            <th class="head1"  style=width="20%">ACTION</th>
                                            
                                        

                                        </tr>
                                    </thead>
                                   <tbody id="tableBody " style='background-color:#BDE2F4;'>
        </tbody>
                                        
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
                    <div class="panel panel-default">
                        <div class="panel-heading">
                           GRIEVANCE ASSIGN TO DEPARTMENTS
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                           <div class="row">
                        
                           
                         <div class="col-lg-2 col-xs-6">
                        
                            <div class="form-group">
                                <label>EMP NAME</label>
                                <div class="form-group">
                                    <input id="SENT_BY" readonly name="SENT_BY" style="background-color:#1F76FC; color:black;text-align: center; width: 90%;" type="text" class="form-control red_high">
                                </div>
                            </div>
                            
                            
                        </div>    
                        
                        
                          <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>EMP NUMBER</label>
                                <div class="form-group">
                                   <input id="SENT_TO" readonly name="SENT_TO" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        
                           <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>NATURE OF DEPT</label>
                                <div class="form-group">
                                    <input id="SECTION" readonly name="SECTION" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        
                          <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>DATE OF INCIDENT</label>
                                <div class="form-group">
                                    <input id="DEPARTMENT" readonly name="DEPARTMENT" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        
     
                        
                           <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>LOC OF INCIDENT</label>
                                <div class="form-group">
                                    <input id="PROBLEM" readonly name="PROBLEM" style="background-color:; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>

                        
                         <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>WITNESS NAME</label>
                                <div class="form-group">
                                    <input id="time_ago" readonly name="time_ago" style="background-color:; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>INCIDENT OF BRIEFLY</label>
                                <div class="form-group">
                                    <input id="time_ago" readonly name="time_ago" style="background-color:; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>VIOLATED POLICIES</label>
                                <div class="form-group">
                                    <input id="PROBLEM" readonly name="PROBLEM" style="background-color:; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>

                        
                         <div class="col-md-6">
                            <div class="form-group">
                                <label>REQUIRED RESOLUTION</label>
                                <div class="form-group">
                                    <input id="time_ago" readonly name="time_ago" style="background-color:; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        <div class="col-lg-3 col-xs-4">
                            <div class="form-group">
                                <label>ISSUED APPROVAL PERSON</label>
                                <div class="form-group">
                                    <input id="time_ago" readonly name="time_ago" style="background-color:; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        <div class="col-lg-3 col-xs-4">
                            <div class="form-group">
                                <label>HR PERSON</label>
                                <div class="form-group">
                                    <input id="time_ago" readonly name="time_ago" style="background-color:; text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>ASSIGN TO </label>
                                <div class="form-group">
                                  
                                    
                                    <div class="form-group" style="text-align: center; width: 90%;">
                                    <select name="priority" id="priority">
                                     <option value="-1">SELECT DEPARTMENT</option>
                                      <option value="11">HIGH PRIORITY</option>
                                      <option value="22">MEDUIM PRIORITY</option>
                                      <option value="33">LOW PRIORITY</option>
                                      
                                    </select>
                                    
                                     
                                </div>
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                        
                       
                        
                        
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>REMARK : </label>
                                <div class="form-group">
                                    <input id="issue_type" name="issue_type" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        
                     
                     
                        </div>
                        
                          
                        
                        
                                <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label></label>
                                <div class="form-group">
                                
                                
									
									
									
							 <?php 
							  require_once("class.login.php");
							
							 $user_level = $_SESSION['userlevel'];
							 //echo $user_level.'ddddddddddddd';
							  
							 if($user_level=='2'){
								 
								// echo $user_level.'kkkkkkk';
							  ?>
  
  						
                       <center>
                         
                       <button type="button" class="btn btn-warning" onClick="assign_task_by_member();" style="align-content:center; background-color:#3510CC; height:40px; width:100px; font-size:20px;">SAVE</button> 
                       </center>
   <?php 
   
 }
   
   ?>              
                       
                                     
                                </div>
                            </div>
                        </div>
                        
                
                        
               
               
                                   
                                   <input id="IMG_NAME" readonly name="IMG_NAME" style="text-align: center; width: 90%;"  type="hidden" class="form-control red_high"> 
                                   
                                   <input id="sketch" readonly name="sketch" style="text-align: center; width: 90%;"  type="hidden" class="form-control red_high"> 
               
                            </div>

                           
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
   

