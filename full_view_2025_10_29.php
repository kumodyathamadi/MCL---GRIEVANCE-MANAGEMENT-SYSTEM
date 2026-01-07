<script type="text/javascript">

    var dt;
    var oTable;
    var op_category_val;
    var row_id_table = -1;
    var row_counttt;
    var gp_status;
    var LIMITED_IN;
    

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
	
	$(document).ready(function() {
    oTable =  $("#dataTables-example").dataTable({
		"bJQueryUI": true,
		"sPaginationType": "full_numbers",
		"sDom": '<""l>t<"F"fp>',
                "sAjaxSource": 'controllers/data.php?tableID=3',
				 "aaSorting": [[1,'asc'],[0,'asc']],
                         "fnPreDrawCallback": function( oSettings ) {
  
   
    }, "fnDrawCallback": function() {
		
		var allNodes = oTable.fnGetNodes();
		
/*		$('td:eq(9)',oTable.fnGetNodes()).click(function() {
var sp= oTable.fnGetData(this.parentNode)[9];   
window.open('http://192.168.150.80/MCL_STS/uploads/'+sp,'Video', 'width=300, height=300');
     
});        

$('td:eq(10)',oTable.fnGetNodes()).click(function() {
var sp= oTable.fnGetData(this.parentNode)[10];   
window.open('http://192.168.150.80/MCL_STS/smpl_cad/'+sp,'Video', 'width=300, height=300');
     
}); */       


				
			},          
                "bServerSide": true,
                "bDeferRender": true,
                "bAutoWidth": false,
                "bScrollCollapse": true,
                "sScrollX":"100%"
	});
	
 
  });
    


   


</script> 

<style>
    
    .head1 {
        background-color: #6A6767;
        color: white;
        font-weight: bold;
    }
    
</style>


    <div class="row" >
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                          EMPLOYEE COMPLAINT DASHBOARD
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body" style="height:100%;">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>

                                          	<th class="head1"  style="width:20%;">EMPLOYEE NAME</th>
                                            <!--<th class="head1"  style="width:20%;">EMPLOYEE NO</th>
                                            <th class="head1"  style="width:20%;">NATURE OF EMPLOYEE</th>
                                            <th class="head1"  style="width:20%;">INCIDENT DATE</th>
                                            <th class="head1"  style="width:20%;">INCIDENT LOCATION</th>
                                            <th class="head1"  style="width:20%;">WITNESSES NAME</th>
                                            <th class="head1"  style="width:20%;">DESCRIBE INCIDENT</th>
                                            <th class="head1"  style="width:20%;">POLICIES VIOLATED</th>
                                            <th class="head1"  style="width:20%;">RES REQ</th> 
                                            <th class="head1"  style="width:20%;">GRV. ASSIGN TO</th>
                                            <th class="head1"  style="width:20%;">REMARK</th>-->
                                          
                                            
                                        </tr>
                                    </thead>
                                    <tbody style='background-color: #C260BA;'>
                                        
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


