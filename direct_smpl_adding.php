



<script type="text/javascript">

    var dt;
    var oTable;
    var op_category_val;
    var row_id_table = -1;
    var row_counttt;
    var gp_status;
    var LIMITED_IN;

    $(document).ready(function() { 
    $("#myForm").submit(function(){
     $("#pb").width('0%');
    setTimeout("sendRequest()", 1000);
    
    
    });
	
	
	
	
	$("#myForm_cad").submit(function(){
     $("#pb_cad").width('0%');
    setTimeout("sendRequest_cad()", 1000);
    
    
    });

});


function sendRequest() {
    $.getJSON("progress.php",
        {
            method:"get_upload_progress"          
        },
          
        function(a){
          var vprog =a['vprog']+'%';
            $("#pb").width(vprog);
            if(a['done']==1)
            {    
                
            note('Saved Succesfully...', 'shane_done');
         
       /*            $.getJSON("controllers/getDBUp.php",
        {
            method:"get_video_link"
        },
          
        function(a){
        $("#video_id").val(a[0]['id']);
        var link ='uploads/'+a[0]['actual_image_name'];
        change(link);
        });     
            */}
            else
            {    
            setTimeout("sendRequest()", 1000);
            }
            
        });   
}





    $(function () {
        //Initialize Select2 Elements
        $(".select2").select2();


    });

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

	
    get_factory_of_logged_in_user();
	get_maximum_barcode();
   
    get_buyer_data();
	
	
	
    function get_factory_of_logged_in_user() {
        $.getJSON("controllers/getDBUp_dana.php",
                {
                    method: "get_factory_of_logged_in_user"
                },
                function (a) {
					$("#u_name").val(a[0]['idname']);
                    $("#dev_merch").val(a[0]['Number']);
					
                });
    }


   
	 
	
	function get_buyer_data()
      {
     
       $.getJSON("controllers/getDBUp_dana.php",
        {
            method:"get_buyer_data"
        }, 
          
        function(a){
            $("#buyer >option").remove();
			
            $("#buyer").append(new Option("Select Buyer Name...","-1"));
            for(var b in a)
            {
                $("#buyer").append(new Option(a[b]['val'],a[b]['val']));
            }   
            $("#buyer").trigger("updateResults");    
        });
      }
	  
	  
	
	  
	  function get_departments()
      {
		  
	var buyer = $('#buyer').val();
     
       $.getJSON("controllers/getDBUp_dana.php",
        {
            method:"get_dept_data",
			buyer:buyer
        }, 
          
        function(a){
            $("#dept >option").remove();
			
            $("#dept").append(new Option("Select Department...","-1"));
            for(var b in a)
            {
                $("#dept").append(new Option(a[b]['val'],a[b]['val']));
            }   
            $("#dept").trigger("updateResults");    
        });
      }
	  
	  
	  
	   function get_seasons()
      {
		  
	var buyer = $('#buyer').val();
     
       $.getJSON("controllers/getDBUp_dana.php",
        {
            method:"get_sesion_data",
			buyer:buyer
        }, 
          
        function(a){
            $("#season >option").remove();
			
            $("#season").append(new Option("Select Seasion...","-1"));
            for(var b in a)
            {
                $("#season").append(new Option(a[b]['val'],a[b]['val']));
            }   
            $("#season").trigger("updateResults");    
        });
      }
	  
	  








	  
	  
	  $.getJSON("controllers/getDBUp_dana.php",
 {
              method:"get_type"
 },
          
          function(a){
              $("#sample_type >option").remove();
              $("#sample_type").append(new Option("Select Type...",""));
			 
              for(var b in a)
                  {
             $("#sample_type").append(new Option(a[b]['val'],a[b]['val']));                
        }
           $("#sample_type").trigger("liszt:updated");            
}); 
	  
	  
	  
	  
	  $.getJSON("controllers/getDBUp_dana_com_shop.php",
        {
            method:"get_item_list"          
        },
          
        function(a){
            $("#item_id >option").remove();
            $("#item_id").append(new Option("Select Item Type...","-1"));
            for(var b in a)
            {
                $("#item_id").append(new Option(a[b]['item'],a[b]['item']));
            }   
            $("#item_id").trigger("updateResults");    
        });
		
		

  
  

  
  
 var oTable; 
 var oTable2;
 

	function get_total_qty(){
		
		 var smpl_library = $('#smpl_library').val();
		 var send_factory = $('#send_factory').val();
		 var wash_send_smpl = $('#wash_send_smpl').val();
		 var send_buyer_qty = $('#send_buyer_qty').val();
		 var send_bying_ofz_qty = $('#send_bying_ofz_qty').val();
		
		 
		 
		 
		 var total_qty = parseFloat(smpl_library)+parseFloat(send_factory)+parseFloat(wash_send_smpl)+parseFloat(send_buyer_qty)+parseFloat(send_bying_ofz_qty);
		 
		 
		
		
		 $("#total_smpl").val(total_qty);
		 
		 
		 
		 
		 
		
		}
	
	
	 function add_smpl()
      {
		  
       
		  
	var order_id = $('#order_id').val();
    var design_reference = $('#design_referance').val();
   	var buyer = $('#buyer').val();
	var dept = $('#dept').val();
	var seasion = $('#season').val();	
     var sample_type = $("#sample_type").val();
	 var dev_merch = $("#dev_merch").val();
	 var Sample_QTY_d = $("#smpl_qty").val();
	var item_type = $('#item_id').val();
	var smpl_library = $('#smpl_library').val();
	var send_factory = $('#send_factory').val();
	var wash_send_smpl = $('#wash_send_smpl').val();
	var send_buyer_qty = $('#send_buyer_qty').val();
	var send_bying_ofz_qty = $('#send_bying_ofz_qty').val();
	var total_smpl = $('#total_smpl').val();
	var flag = $('#flag').val();
			
	
	 
	 

	 
		if (
			order_id == '' ||
			 design_reference == '' ||
			  buyer =='-1' || 
			  dept =='-1'|| 
			  seasion =='-1' || 
			  sample_type =='-1' || 
			  Sample_QTY_d == '' || 
			  item_type == ''
		){
				   
		   alert('Please Check the Details....!');
		 
		 
		 }
		 
	else{  
	  
       
       $.getJSON("controllers/getDBUp_dana.php",
        {
           method:"add_smpl_tempory",
		   order_id:order_id,
           design_reference:design_reference,
           buyer:buyer,
		   dept:dept,
		   seasion:seasion,
		   flag:flag,
		   sample_type:sample_type,
		   Sample_QTY_d:Sample_QTY_d,
		   item_type:item_type,
		   smpl_library:smpl_library,
		   send_factory:send_factory,
		   wash_send_smpl:wash_send_smpl,
		   send_buyer_qty:send_buyer_qty,
		   send_bying_ofz_qty:send_bying_ofz_qty,
		   total_smpl:total_smpl
		   
		   
	
		
		
        }, 
          
        function(a){ 
		
		
            $.unblockUI();
            if(a=='1')
            {
		note('Saved Succesfully...', 'shane_done');
				get_maximum_barcode();
              
            }
            else
            {    
            note('Unccesfully Saved', 'error');
           }

        });
        
	}
      }
	  
	  function get_maximum_barcode() {
		
        $.getJSON("controllers/getDBUp_dana_com_shop.php",
                {
                    method: "get_maximum_barcode"
                },
                function (a) {
					$("#order_id").val(a[0]['order_id']);
                   
					
                });
    }
	
	
	
	
	  
	 
		  
		  
		
			  
			
				  
				  
				
					  
					  
					  
		
	  
	  
	  

</script> 




<div class="row">
    <div class="col-lg-12 col-xs-12">
    <div class="progress progress-striped active">
                                        <div id="pb" class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">
                                         </div>
                                   
                         </div>
                         
                         
                         
        
                         
  </div> 
     </div>
     
     
    <section class="content">
     <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">Sample Details</h3>

          
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row">
                

                <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Buyer:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                            

                              <select name="buyer" id="buyer" onchange="get_departments()" class="form-control select2" style="width: 100%;">
                                    <option value="0">choose a option...</option>
                                </select>
                            
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
                
                <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Department:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                            
                            
                              <select name="dept" id="dept" onChange="get_seasons();" class="form-control select2" style="width: 100%;">
                                    <option value="0">choose a option...</option>
                                </select>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
             
                
                <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Season:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                            <select name="season" id="season" class="form-control select2" style="width: 100%;">
                                    <option value="0">choose a option...</option>
                                </select>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
            
              
                
                   
                
                <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Design Reference:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                            
                            
                           <input type="text" id="design_referance" name="design_referance" class="form-control" style="color:#000000;"/>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
            
                <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Dev Merch:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                       <input type="text" disabled id="u_name" name="u_name" value="" class="form-control"/>
                             <input type="hidden" id="dev_merch" name="dev_merch" value=""/>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
                   <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Sample Type:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                             <select name="sample_type" id="sample_type"  class="form-control select2" style="width: 100%;">
                                  <option value="0">choose a option...</option>
                                   
                                </select>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
            
            
                    
            
            
                    <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Barcode:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                            
                            
                           <input type="text" id="order_id" name="order_id" class="form-control" style="color:#000000;" disabled/>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
      
            
                        <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Sample QTY:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
 <input type="number" id="smpl_qty" name="smpl_qty"  class="form-control" style="color:#000000;"/>
 
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
          
          
          
            
            
                          <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">ITEM TYPE:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
 <select name="item_id" id="item_id"  class="form-control select2" style="width: 100%;">
                                    <option value="0">choose a option...</option>
                                </select>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
            
            
            
            
            
            
 <div class="col-md-12">             
                   <div class="col-md-6">                
                    <div class="box-header">
                        <h3 class="box-title">Image:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                            <form action="controllers/upload.php/" method="POST" id="myForm" enctype="multipart/form-data" target="hidden_upload" role="form">
                           
                           <input type="hidden" value="myForm" name="<?php echo ini_get("session.upload_progress.name"); ?>">
                            <div class="form-group">
                             <label>UPLOAD YOUR SAMPLE IMAGE (.jpg , .png)</label>
                             
                                <input name="userfile" id="userfile" type="file"></div>
                                
                                
                                <button type="submit" class="btn btn-primary">Upload</button>
                               
         </form>
         
           <iframe id="hidden_upload" name="hidden_upload" style="display:none" ></iframe>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            

            
       
 </div>           
                   
                
                
                 
                
                
            </div>
            
            
            <div class="row">      
                   <div class="col-md-4" >                
                    <div class="box-header">
                        <h7 class="box-title"></h7>
                    </div>
                    <div class="form-group">
                     <table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">SAMPLE COUNT</th>
      
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">SAMPLE LIBRARY</th>
      <td> <input type="number" id="smpl_library" name="smpl_library" value="0" class="form-control" style="background-color:#FF6E2C; color:#000000;" onChange="get_total_qty();"/></td>
      
    </tr>
   
    <tr>
      <th scope="row">SEND FACTORY</th>
       <td> <input type="number" id="send_factory" name="send_factory" value="0" class="form-control" style="background-color:#FF6E2C; color:#000000;"  onChange="get_total_qty();"/></td>
    </tr>
    
       <tr>
      <th scope="row">SEND WASHING</th>
       <td> <input type="number" id="wash_send_smpl" name="wash_send_smpl" value="0" class="form-control" style="background-color:#FF6E2C; color:#000000;" onChange="get_total_qty()";/></td>
    </tr>
   
  </tbody>
</table>
                    </div>
                    
            </div>
            
            <div class="col-md-4" >                
                    <div class="box-header">
                        <h7 class="box-title"></h7>
                    </div>
                    <div class="form-group">
                     <table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">SAMPLE COUNT</th>
      
    </tr>
  </thead>
  <tbody>
 
    <tr>
      <th scope="row">SEND BUYER</th>
      <td> <input type="number" id="send_buyer_qty" name="send_buyer_qty" value="0" class="form-control" style="background-color:#FF6E2C; color:#000000;" onChange="get_total_qty()";/></td>
    </tr>
 
     <tr>
      <th scope="row">SEND BUYING OFFICE</th>
       <td> <input type="number" id="send_bying_ofz_qty" name="send_bying_ofz_qty" value="0" class="form-control" style="background-color:#FF6E2C; color:#000000;" onChange="get_total_qty()"; /></td>
    </tr>
  
     <tr>
      <th scope="row">T O T A L</th>
       <td> <input type="number" id="total_smpl" name="total_smpl" value="0" class="form-control" style="background-color:#FB0000; color:#000000;" /></td>
    </tr>
  </tbody>
</table>
                    </div>
                    
            </div>   
            
            
            
        </div>
          <div class="box-footer">
            <button type="button" class="btn btn-success" onClick="add_smpl();">Add Item</button>   
        </div>
        
        </div>
        
        
        
   
    </section>



   