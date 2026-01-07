<?php 
  require_once("class.login.php");
  $user_level = $_SESSION['userlevel'];
  $emp_no = $_SESSION['Number'];
  $KnownName = $_SESSION['KnownName'];


 ?> 



<script type="text/javascript">

    var dt;
    var oTable;
    var op_category_val;
    var row_id_table = -1;
    var row_counttt;
    var gp_status;
    var LIMITED_IN;
	var oTable2;
   
 $(document).ready(function() {
    oTable =  $("#dataTables-example").dataTable({
		"bJQueryUI": true,
		"sPaginationType": "full_numbers",
		"sDom": '<""l>t<"F"fp>',
                "sAjaxSource": 'controllers/data.php?tableID=8',
                         "fnPreDrawCallback": function( oSettings ) {
 
   
    }, "fnDrawCallback": function() {
		
		
		var allNodes = oTable.fnGetNodes();
		
		$('td:eq(10)',oTable.fnGetNodes()).click(function() {
var sp= oTable.fnGetData(this.parentNode)[10];   
window.open('http://192.168.150.80/MCL_STS/uploads/'+sp,'Video', 'width=300, height=300');
     
});        

$('td:eq(11)',oTable.fnGetNodes()).click(function() {
var sp= oTable.fnGetData(this.parentNode)[11];   
window.open('http://192.168.150.80/MCL_STS/smpl_cad/'+sp,'Video', 'width=300, height=300');
     
});        

		

        
    },          
                "bServerSide": true,
                "bDeferRender": true,
                "bAutoWidth": false,
                "bScrollCollapse": true,
                "sScrollX":"100%"
	});
	
	
	 
    oTable2 =  $("#dataTables-example-cad").dataTable({
		"bJQueryUI": true,
		"sPaginationType": "full_numbers",
		"sDom": '<""l>t<"F"fp>',
                "sAjaxSource": 'controllers/data.php?tableID=9',
                         "fnPreDrawCallback": function( oSettings ) {
 
   
    }, "fnDrawCallback": function() {
		
		
		
		
		var allNodes = oTable2.fnGetNodes();
		
		 $.unblockUI();
		
		},       "bServerSide": true,
                "bDeferRender": true,
                "bAutoWidth": false,
                "bScrollCollapse": true,
                "sScrollX":"100%"
	});
	
	
	
 
	
	
 
 
 
 $("#dataTables-example tbody").on('click','tr', function () {

           var aData = oTable.fnGetData( this );
		
         if ( $(this).hasClass('row_selected') ) {
            $(this).removeClass('row_selected');
          
        }
        else {
            oTable.$('tr.row_selected').removeClass('row_selected');
            $(this).addClass('row_selected');
            //window.open('http://192.168.150.80/MCL_STS/uploads/'+aData[5],'Video', 'width=300, height=300');
		   
		    var order_id = aData[0];
			var design_referance = aData[1];
			var buyer = aData[2];
			var dept = aData[3];
			var seasion = aData[4];
			
			
			var fab_type = aData[5];
			
			
			
			 
			var smpl_qty =  aData[6];
			var dev_type =  aData[7];
			
			var d_item =  aData[9];
			var actual_image_name =  aData[10];
            var sketch =  aData[11];            
			
			$("#order_id").val(order_id);
			$("#design_referance").val(design_referance);
			$("#buyer").val(buyer);
			$("#dept").val(dept); 
			
			
			 
		    $("#seasion").val(seasion);
			
			 
			//$("#actual_image_name").attr("src","uploads/"+actual_image_name);  
			
			$("#IMG_NAME").val(actual_image_name);
			$("#sketch").val(sketch);
			
			$("#fab_type").val(fab_type);
			
			
			
			$("#smpl_qty").val(smpl_qty);
			$("#dev_type").val(dev_type);
			
			$("#item_d").val(d_item);
			
			
			
			
			
          }
                                             	
    } );
	

	
	
 
  });
  
  
	
  
  
  function update_request_data(){
	 block();
	 
	 
	   
	    var order_id = $('#order_id').val();
	    var design_referance = $('#design_referance').val();
		var buyer = $('#buyer').val();
		var dept = $('#dept').val();
		
		
		
		
		var seasion = $('#seasion').val();
		var fab_type = $('#fab_type').val();
		
       
		var actual_image_name = $('#IMG_NAME').val();
		var sketch = $('#sketch').val();
		
		
		var smpl_qty = $('#smpl_qty').val();
		var dev_type = $('#dev_type').val();
		
		var costing_ap_status = $('#costing_ap_status').val();
		var item_d = $('#item_d').val();
	
	
   
        if ( order_id ==''
		        ||design_referance == ''
                || buyer == ''
                || dept == ''
				|| seasion == ''
				|| fab_type == ''
				
				|| smpl_qty==''
				|| dev_type == ''
				
				|| costing_ap_status == '-1'
				|| item_d ==''
				|| actual_image_name ==''
				|| sketch == ''
               
                ) {

            alert("Please Check The Details...!");
        } else {
			
			
	 if (confirm("Do You Wish to Approve This Coting...!") == true) {   		
			
            $.getJSON("controllers/getDBUp_dana_com_shop.php",
                    {
                        method: "costing_approve_new_dana",
						order_id:order_id,
						design_referance:design_referance,
						buyer:buyer,
						dept:dept,
						seasion:seasion,
						fab_type:fab_type,
						
						smpl_qty:smpl_qty,
						dev_type:dev_type,
						
						costing_ap_status:costing_ap_status,
						item_d:item_d,
						actual_image_name:actual_image_name,
						sketch:sketch
                    },
                    function (a) {
						
						
						

                        if (a == '1') {
							
							
                            note('Saved Succesfully...', 'shane_done');
							
							 $('#order_id').val('');
                            $("#design_referance").val(''); 
							$("#buyer").val('');
							$("#dept").val('');
							$("#seasion").val('');  
							
							$("#fab_type").val(''); 
							$("#dev_submitted_date").val(''); 
							$("#smpl_qty").val('');
							$("#dev_type").val('');
							$("#tech_pack_rec_date").val('');
							$("#hand_over_date").val(''); 
							
							
							 oTable.fnReloadAjax('controllers/data.php?tableID=8');
							oTable2.fnReloadAjax('controllers/data.php?tableID=9'); 
                            
							
							
							


                                   
							
                         /* $("#request_from").change();
                            $("#sub_location").val("-1");
                            $("#sub_location").change();*/
                         //   load_tale();
						    //location.reload();
							
                           
							
							 
							
                           
                        } else {
                            note('Not Saved...', 'error');
                           
                           
                        }
                    });
					
					
		}
        }
        $.unblockUI();
    
	
	 }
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
</script> 




    <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                          SAMPLE CONFIRM LIST
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                      
                                           
                                            <th class="head1"  style="width:20%;">ID</th>
                                            <th class="head1"  style="width:20%;">DESIGN REFERANCE</th>
                                            <th class="head1"  style="width:20%;">BUYER</th>
                                            <th class="head1"  style="width:20%;">DEPARTMENT</th>
                                            <th class="head1"  style="width:20%;">SEASION</th>
                                           
                                            <th class="head1"  style="width:20%;">FAB TYPE</th>
                                            
                                            <th class="head1"  style="width:20%;">SMPL QTY</th>
                                            <th class="head1"  style="width:20%;">DEV TYPE</th>
                                           
                                            <th class="head1"  style="width:20%;">STATUS</th>
                                            <th class="head1"  style="width:20%;">ITEM</th>
                                            <th class="head1"  style="width:20%;">IMAGE</th>
                                            <th class="head1"  style="width:20%;">CAD</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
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
            
        <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                           APPROV OR REJECT
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                           <div class="row">
                                <div class="col-lg-2 col-xs-6">
                        
                            <div class="form-group">
                                <label>ORDER ID</label>
                                <div class="form-group">
                                    <input id="order_id" readonly name="order_id" style="background-color:#E403B2; color:black; text-align: center; width: 90%;" type="text" class="form-control red_high">
                                </div>
                            </div>
                            
                            
                        </div>
                           
                             <div class="col-lg-2 col-xs-6">
                        
                            <div class="form-group">
                                <label>DESIGN REFERANCE</label>
                                <div class="form-group">
                                    <input id="design_referance" readonly name="design_referance" style="background-color:#E97401; color:black;text-align: center; width: 90%;" type="text" class="form-control red_high">
                                </div>
                            </div>
                            
                            
                        </div>
                        
                        
                          <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>BUYER</label>
                                <div class="form-group">
                                    <input id="buyer" readonly name="buyer" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        
                           <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>DEPARTMENT</label>
                                <div class="form-group">
                                    <input id="dept" readonly name="dept" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        
                          <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>SEASION</label>
                                <div class="form-group">
                                    <input id="seasion" readonly name="seasion" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        
                           <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>FAB TYPE</label>
                                <div class="form-group">
                                    <input id="fab_type" readonly name="fab_type" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        
                           <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>ITEM</label>
                                <div class="form-group">
                                    <input id="item_d" readonly name="item_d" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                </div>
                            </div>
                        </div>
                        

                        
                        
                           <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>SAMPLE QTY</label>
                                <div class="form-group">
                                    <input id="smpl_qty" readonly name="smpl_qty" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                             <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>DEV TYPE</label>
                                <div class="form-group">
                                    <input id="dev_type" readonly name="dev_type" style="text-align: center; width: 90%;"  type="text" class="form-control red_high">
                                    
                                     
                                </div>
                            </div>
                        </div>
                        
                        
                    

                        
                             <div class="col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label style="background-color:red;">CAD CONF / REJECT</label>
                                <div class="form-group">
                                    <select name="costing_ap_status" id="costing_ap_status" class="form-control" style="width:100%;">
                                    <option value="-1">choose a option...</option>
                                    <option value="CONFIRM">CONFIRM</option>
                                    <option value="REJECT">REJECT</option>
                                </select>

                                </div>
                            </div>
                        </div>
                        
                           
                                   
                                   <input id="IMG_NAME" readonly name="IMG_NAME" style="text-align: center; width: 90%;"  type="hidden" class="form-control red_high"> 
                                   
                                   <input id="sketch" readonly name="sketch" style="text-align: center; width: 90%;"  type="hidden" class="form-control red_high"> 

                      
                            
                              
                            </div>
                            
                            
                        
                       
                        <div class="row">
                        
                        
                    
                         <div class="col-lg-2 col-xs-6">
                        
                           <button type="button" class="btn btn-primary" onClick="update_request_data();" >SAVE</button>    
                            
                            
                        </div>
                        
                        
                       
                        
                        
                           
                          </div>
                            <!-- /.table-responsive -->
                           
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>   
            
            
            
                <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                           COSTING APPROVE & REJECT LIST
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example-cad">
                                    <thead>
                                        <tr>
                                      
                                           
                                            <th class="head1"  style="width:20%;">ID</th>
                                            <th class="head1"  style="width:20%;">DESIGN REFERANCE</th>
                                            <th class="head1"  style="width:20%;">BUYER</th>
                                            <th class="head1"  style="width:20%;">DEPARTMENT</th>
                                            <th class="head1"  style="width:20%;">SEASION</th>
                                            <th class="head1"  style="width:20%;">FAB TYPE</th>
                                            
                                            <th class="head1"  style="width:20%;">SMPL QTY</th>
                                            <th class="head1"  style="width:20%;">DEV TYPE</th>
                                           
                                            <th class="head1"  style="width:20%;">INSERT DATE</th>
                                            <th class="head1"  style="width:20%;">STATUS</th>
                                            <th class="head1"  style="width:20%;">ITEM</th>
                                            
                                          
                                       
 
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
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
            

