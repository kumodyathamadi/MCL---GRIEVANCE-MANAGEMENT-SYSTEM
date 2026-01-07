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
            </div>   
            
            

   

