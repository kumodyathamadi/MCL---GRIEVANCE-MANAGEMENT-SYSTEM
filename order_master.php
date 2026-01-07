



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


function sendRequest_cad() {
    $.getJSON("progress.php",
        {
            method:"get_upload_progress_cad"          
        },
          
        function(a){
          var vprog =a['vprog']+'%';
            $("#pb_cad").width(vprog);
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
	
   
    get_buyer_data();
	get_dev_type();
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
            $("#buyer_id >option").remove();
			
            $("#buyer_id").append(new Option("Select Buyer Name...","-1"));
            for(var b in a)
            {
                $("#buyer_id").append(new Option(a[b]['val'],a[b]['id']));
            }   
            $("#buyer_id").trigger("updateResults");    
        });
      }
	  
	  
	
	  
	  function get_departments()
      {
		  
	var buyer = $('#buyer_id').val();
     
       $.getJSON("controllers/getDBUp_dana.php",
        {
            method:"get_dept_data_master",
			buyer:buyer
        }, 
          
        function(a){
            $("#department_id >option").remove();
			
            $("#department_id").append(new Option("Select Department...","-1"));
            for(var b in a)
            {
                $("#department_id").append(new Option(a[b]['val'],a[b]['id']));
            }   
            $("#department_id").trigger("updateResults");    
        });
      }
	  
	  
	  
	   function get_seasons()
      {
		  
	var buyer = $('#buyer_id').val();
     
       $.getJSON("controllers/getDBUp_dana.php",
        {
            method:"get_sesion_data_master",
			buyer:buyer
        }, 
          
        function(a){
            $("#season_id >option").remove();
			
            $("#season_id").append(new Option("Select Seasion...","-1"));
            for(var b in a)
            {
                $("#season_id").append(new Option(a[b]['val'],a[b]['id']));
            }   
            $("#season_id").trigger("updateResults");    
        });
      }
	  
	  
	   function get_dev_type()
      {
		  
	
     
       $.getJSON("controllers/getDBUp_dana.php",
        {
            method:"get_dev_type"
        }, 
          
        function(a){
            $("#dev_type >option").remove();
			
            $("#dev_type").append(new Option("Select Dev type...","-1"));
            for(var b in a)
            {
                $("#dev_type").append(new Option(a[b]['val'],a[b]['id']));
            }   
            $("#dev_type").trigger("updateResults");    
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
             $("#sample_type").append(new Option(a[b]['val'],a[b]['id']));                
        }
           $("#sample_type").trigger("liszt:updated");            
}); 
	  
	  
function get_garment_classification()
      {
       $.getJSON("system/common/get_garment_classification_for_select.php",
        {
            method:"get_garment_classification"
        }, 
          
        function(a){
            $("#garment_classification_id >option").remove();
            $("#garment_classification_id").append(new Option("Select Garment Classification...","-1"));
            for(var b in a)
            {
                $("#garment_classification_id").append(new Option(a[b]['val'],a[b]['id']));
            }   
            $("#garment_classification_id").trigger("updateResults");    
        });
      }
	  
	  
	  
	  $.getJSON("system/common/get_pro_type_for_select.php",
        {
            method:"get_pro_type"          
        },
          
        function(a){
            $("#pro_type >option").remove();
            $("#pro_type").append(new Option("Select Product Type...","-1"));
            for(var b in a)
            {
                $("#pro_type").append(new Option(a[b]['val'],a[b]['id']));
            }   
            $("#pro_type").trigger("updateResults");    
        });
      

  
  function get_text_value(){
	 
	 
	 var pro_type = $("#pro_type").val();
	 
	// alert(pro_type);
	 var item_new = $("#item").val();
	 
	$.getJSON("controllers/getDBUp_dana.php",
        {
            method:"get_pro_type_new_dana",
			pro_type:pro_type,
			
			          
        },
          
        function(a){
			
			var utc = a[0]['val'];
          //alert(utc);
		   $('#item').val(utc);   
        });
	 
	 
	 
	 
	 }
	 
	 
	 
	  function set_readonly()
      {
      
       $("#design_reference").attr('readonly', 'true');
       load_costing_order_userdefined_values();
      }
	  
	  
	  function load_costing_order_userdefined_values()
      {
     var design_reference = $("#design_reference").val();
     var buyer_id = $("#buyer_id").val();
     
       $.getJSON("controllers/getDBUp_order_book.php",
        {
            method:"load_costing_order_userdefined_values",
            design_reference:design_reference,
            buyer_id:buyer_id
        }, 
          
        function(a){          
oTable2.fnReloadAjax('controllers/data.php?tableID=2&design_reference='+design_reference); 
        });
      } 
  
  
 var oTable; 
 var oTable2;
 
$(document).ready(function(){  

oTable = $("#item_table").dataTable({
		"sPaginationType": "full_numbers",
                "sAjaxSource": 'controllers/data.php?tableID=3',
                         "fnPreDrawCallback": function( oSettings ) {
    }, "fnDrawCallback": function() {

        
    },          
                "bServerSide": true,
                "bDeferRender": true,
                "bAutoWidth": false,
                "bScrollCollapse": true,
                "aoColumnDefs": [{ "bVisible": false, "aTargets": [0] }]
	});




 
  oTable2 = $("#userdefined_values").dataTable({
                "sAjaxSource": 'controllers/data.php?tableID=2',
                         "fnPreDrawCallback": function( oSettings ) {
    }, "fnDrawCallback": function() {

   $('td:eq(1)',oTable2.fnGetNodes()).editable( 'controllers/getDBUp_order_book.php?method=update_costing_order_userdefined_values', {
               data: function(value, settings){
               return '';
                },
                "callback": function( sValue, y ) {
			var aPos = oTable2.fnGetPosition( this );
			oTable2.fnUpdate( sValue, aPos[0], aPos[1] );
		},
		"submitdata": function ( value, settings ) {
			return {
				"row_id": oTable2.fnGetData(this.parentNode)[0],
				"column": oTable2.fnGetPosition( this )[2]
			};
		},
		"height": "14px"
}); 
    },          bFilter: false, bInfo: false, bPaginate: false, bLengthChange: false,  
                "bServerSide": true,
                "bDeferRender": true,
                "bAutoWidth": false,
                "bScrollCollapse": true,
                "aoColumnDefs": [{ "bVisible": false, "aTargets": [0] }],
                "aoColumns" : [{},{sClass: "alignRight"},{},{}  
    ],
	}); 
	
	}); 
	
	
	
	 function add_orders()
      {
		  
         block();
		  
		  
     var design_reference = $("#design_reference").val();
     var buyer_id = $("#buyer_id").val();
     var department_id = $("#department_id").val();
     var season_id = $("#season_id").val();
     
      
     
	 var sample_type = $("#sample_type").val();
	 if(sample_type==''){
		  sample_type ='BUYING';
		                }
						
	 var garment_classification_id = $("#garment_classification_id").val();
	 
     var tech_pack_received_date = $("#tech_pack_received_date").val();
	 
	
     var all_date = $("#art_work_received_date").val();
	 
	
	
     var buying_sample_dispatch_date = $("#buying_sample_dispatch_date").val();
	 
     var buying_sample_request_date = $("#buying_sample_request_date").val();
	 
     var costing_request_date = $("#costing_request_date").val();
       var item = $("#item").val();
	 
       var main_fabric_type = $("#main_fabric_type").val(); 
       var pro_type = $("#pro_type").val();
	   
       var pkg_ho_main_fab = $("#pkg_ho_main_fab").val();
       var pkg_ho_other_fab = $("#pkg_ho_other_fab").val();
       var dev_merch = $("#dev_merch").val();
      
	  
	  var tech_pack_received_date=all_date;
	  
	  var art_work_received_date=all_date;
	   
	  var buying_sample_dispatch_date=all_date;
	 
	  var buying_sample_request_date=all_date;
	  
      var costing_request_date=all_date;
	 
      var pkg_ho_main_fab=all_date;
	  
      var pkg_ho_other_fab=all_date;
	  
      var Dev_Submitted_Date = $("#Dev_Submitted_Date").val();
	  
	  
	  var dev_type = $("#dev_type").val();
	  
	  var Sample_QTY_d = $("#Sample_QTY_d").val();
	  
	  var Tech_pack_Rec_Date = $("#Tech_pack_Rec_Date").val();
	  
	  var Hand_Over_Date = $("#Hand_Over_Date").val();
	  
	  
       
       $.getJSON("controllers/getDBUp_dana.php",
        {
            method:"add_orders_new_dana",
            design_reference:design_reference,
            buyer_id:buyer_id,
            department_id:department_id,
            season_id:season_id,
			sample_type:sample_type,
			garment_classification_id:garment_classification_id,
            tech_pack_received_date:tech_pack_received_date,
            art_work_received_date:art_work_received_date,
            buying_sample_dispatch_date:buying_sample_dispatch_date,
            buying_sample_request_date:buying_sample_request_date,
            costing_request_date:costing_request_date,
            item:item,
            main_fabric_type:main_fabric_type,
            pro_type:pro_type,
            pkg_ho_main_fab:pkg_ho_main_fab,
            pkg_ho_other_fab:pkg_ho_other_fab,
            dev_merch:dev_merch,
			Dev_Submitted_Date:Dev_Submitted_Date,
			dev_type:dev_type,
			Sample_QTY_d:Sample_QTY_d,
			Tech_pack_Rec_Date:Tech_pack_Rec_Date,
			Hand_Over_Date:Hand_Over_Date
            
           
           
        }, 
          
        function(a){ 
		
		
            $.unblockUI();
            if(a=='1')
            {
		note('Saved Succesfully...', 'shane_done');
				
              
            }
            else
            {    
            note('Unccesfully Saved', 'error');
           }
oTable.fnReloadAjax('controllers/data.php?tableID=3&design_reference='+design_reference); 

//$('#dv2323').load("controllers/send_crm_mail.php?sleep=1");
        });
        
         
      }

</script> 




<div class="row">
    <div class="col-lg-12 col-xs-12">
    <div class="progress progress-striped active">
                                        <div id="pb" class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">
                                         </div>
                                   
                         </div>
                         
                         
                         
                           <div class="progress progress-striped active">
           <div id="pb_cad" class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">
                                         </div>
                         </div>
                         
  </div> 
     </div>
     
     
    <section class="content">
     <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">Order Details</h3>

          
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
                            

                              <select name="buyer_id" id="buyer_id" onchange="get_departments()" class="form-control select2" style="width: 100%;">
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
                            
                            
                              <select name="department_id" id="department_id" onchange="get_seasons()" class="form-control select2" style="width: 100%;">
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
                            <select name="season_id" id="season_id" onchange="get_garment_classification()"  class="form-control select2" style="width: 100%;">
                                    <option value="0">choose a option...</option>
                                </select>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
            
               <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Main Fabric Type:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-university"></i>
                            </div>
                         <select name="main_fabric_type" id="main_fabric_type"  class="form-control select2" style="width: 100%;">
                                    <option value="">choose a option...</option>
                                    <option value="Jersey" >Jersey</option>
                                    <option value="Woven" selected>Woven</option>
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
                            
                            
                           <input type="text" id="design_reference" name="design_reference" class="form-control" style="background-color:#F84B4B; color:#000000;"/>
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
                                
                                    <option value="0">BUYING</option>
                                </select>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
            
            
                        <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Garment Classification:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
 <select onchange="set_readonly()" name="garment_classification_id" id="garment_classification_id"  class="form-control select2" style="width: 100%;">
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
            
                   <div class="col-md-6">                
                    <div class="box-header">
                        <h3 class="box-title">CAD:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
   <form action="controllers/upload_cad.php/" method="POST" id="myForm_cad" enctype="multipart/form-data" target="hidden_upload" role="form">
                           
                           <input type="hidden" value="myForm_cad" name="<?php echo ini_get("session.upload_progress.name"); ?>">
                            <div class="form-group">
                             <label>UPLOAD YOUR CAD (.pdf)</label>
                             
                                <input name="userfile_cad" id="userfile_cad" type="file"></div>
                                
                                
                                <button type="submit" class="btn btn-primary">Upload</button>
                                 
         </form>
         
           
         
         
         
         
       <iframe id="hidden_upload" name="hidden_upload" style="display:none" ></iframe> 
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
       
 </div>           
                   
                
                
                 
                
                
            </div>
        </div>
        
        
        </div>
        
   
    </section>



    <section class="content">
     <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">Item Details</h3>

          
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row">
                

                <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Product Type:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                            <select name="pro_type" id="pro_type" class="form-control select2" style="width: 100%;" onChange="get_text_value();" />
                                    <option value="0">choose a option...</option>
                                </select>
                            
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
                
                <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Item:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                        <input type="text" id="item" name="item" class="form-control" disabled style="background-color:#3F4FFF; color:#000000;"/>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
                <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Date:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-university"></i>
                            </div>
                         <input type="text" id="art_work_received_date" name="art_work_received_date" value="<?php echo date('Y-m-d');  ?>" class="datepicker" disabled/>
                        </div>
                <!-- /.input group -->
              </div>
                </div>
                
                <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Dev Submitted Date:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                             <input type="text" id="Dev_Submitted_Date" name="Dev_Submitted_Date" value="" class="datepicker"/>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
            
                
                <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Tech pack Rec Date:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                          <input type="text" id="Tech_pack_Rec_Date" name="Tech_pack_Rec_Date" value="" class="datepicker"/>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
                <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Hand Over Date:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
<input type="text" id="Hand_Over_Date" name="Hand_Over_Date" value="" class="datepicker"/>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
                   <div class="col-md-3">                
                    <div class="box-header">
                        <h3 class="box-title">Development Type:</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-tint"></i>
                            </div>
                              <select name="dev_type" id="dev_type" data-placeholder="Please Select.." class="form-control select2">
                                            <option value="-1">Select Status</option> 
											<option value="1">Customer Tech Pack</option>    
											<option value="2">Own Development </option> 
                                            <option value="3">Collaboration </option>
                                             

                                          </select>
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
 <input type="number" id="Sample_QTY_d" name="Sample_QTY_d"  class="form-control" style="background-color:#F84B4B; color:#000000;"/>
                        </div>
                        <!-- /.input group -->
                    </div>
            </div>
            
            
         
                   
                
                
                 
                
                
            </div>
        </div>
        
        <div class="box-footer">
            <button type="button" class="btn btn-success" onClick="add_orders();">Add Item</button>   
        </div>
        </div>
        
   
    </section>


<section class="content">
<div class="col-md-6">
 <div class="head">
                    <div class="icon"><i class="icosg-clipboard1"></i></div>
                    <h4>Order Userdefined Fields</h4>                       
                </div>        
     <div class="box box-default">
<div class="block-fluid">
                        <table id="userdefined_values" cellpadding="0" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th width="20%">ID</th>
                                    <th width="25%">Field</th>
                                    <th width="30%">Value</th>
                                    <th width="25%">Original Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                                  
                            </tbody>
                        </table>                    
                    </div> 
                    </div>
                    </div>
                    
       <div class="col-md-6">
                <div class="head">
                    <div class="icon"><i class="icosg-clipboard1"></i></div>
                    <h4>Order Items</h4>                       
                </div>                
                    <div class="block-fluid">
                        <table id="item_table" class="aTable" cellpadding="0" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" class="checkall"/></th>
                                    <th width="15%">Item</th>
                                    <th width="15%">Color</th>
                                    <th width="25%">Fabric Quality</th>
                                    <th width="25%">Fabric Mill</th>
                                    <th width="20%">Fabric MOQ</th>
                                </tr>
                            </thead>
                            <tbody>
                                                  
                            </tbody>
                        </table>                    
                    </div> 
            </div>                   
                    
                    </section>