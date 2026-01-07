 <script type="text/javascript">

    var oTable;
//    var op_category_val;
    var row_id_table = -1;
//    var row_counttt;
//    var LIMITED_IN;


    $.fn.dataTableExt.oApi.fnReloadAjax = function (oSettings, sNewSource, fnCallback, bStandingRedraw)
    {
        if (sNewSource !== undefined && sNewSource !== null) {
            oSettings.sAjaxSource = sNewSource;
        }

        // Server-side processing should just call fnDraw
        if (oSettings.oFeatures.bServerSide) {
            this.fnDraw();
            return;
        }

        this.oApi._fnProcessingDisplay(oSettings, true);
        var that = this;
        var iStart = oSettings._iDisplayStart;
        var aData = [];

        this.oApi._fnServerParams(oSettings, aData);

        oSettings.fnServerData.call(oSettings.oInstance, oSettings.sAjaxSource, aData, function (json) {
            /* Clear the old information from the table */
            that.oApi._fnClearTable(oSettings);

            /* Got the data - add it to the table */
            var aData = (oSettings.sAjaxDataProp !== "") ?
                    that.oApi._fnGetObjectDataFn(oSettings.sAjaxDataProp)(json) : json;

            for (var i = 0; i < aData.length; i++)
            {
                that.oApi._fnAddData(oSettings, aData[i]);
            }

            oSettings.aiDisplay = oSettings.aiDisplayMaster.slice();

            that.fnDraw();

            if (bStandingRedraw === true)
            {
                oSettings._iDisplayStart = iStart;
                that.oApi._fnCalculateEnd(oSettings);
                that.fnDraw(false);
            }

            that.oApi._fnProcessingDisplay(oSettings, false);

            /* Callback user function - for event handlers etc */
            if (typeof fnCallback == 'function' && fnCallback !== null)
            {
                fnCallback(oSettings);
            }
        }, oSettings);
    };


    $(document).ready(function () {
        


        oTable = $("#userdefined_values").dataTable({
            "bJQueryUI": true,
            "sPaginationType": "full_numbers",
            "sDom": '<""l>t<"F"fp>',
            "sAjaxSource": 'controllers/data.php?tableID=2',
            "fnPreDrawCallback": function (oSettings) {
            }, "fnDrawCallback": function () {




            },
            bFilter: true, bInfo: true, bPaginate: true, bLengthChange: true,
            "bServerSide": true,
            "bDeferRender": true,
            "bAutoWidth": false,
            "bScrollCollapse": true,
            "sScrollX": "100%",
            "aaSorting": [[1, "DESC"]],
            "aLengthMenu": [[10, 25, 50, 100, 200], [10, 25, 50, 100, 200]],
            "aoColumnDefs": [{"bVisible": false, "aTargets": [0]}]
        });

 });
    
		
 $(function () {
             
		 
		 $.getJSON("controllers/getDBUp_emp_grievance.php",
                {
                    method: "get_search_depat_vise_assign_dept"
                },
				
                function (a) {
                   
                                $("#dept_issue_goes >option").remove();
                                $("#dept_issue_goes").append(new Option("Select an Option...", "-1"));
                                for (var b in a)
                                {
                                    $("#dept_issue_goes").append(new Option(a[b]['VAL'],a[b]['ID']));
                                }
                                $("#dept_issue_goes").trigger("updateResults");
                            });

      
        
        
        $(".select2").select2();
        //get_style();
        
    });





 
   function load_list() {
     
		
        var dept_issue_goes = encodeURIComponent($('#dept_issue_goes').val());
		
		//alert(dept_issue_goes);

       $('#dv4').load("controllers/griv_grid_display.php?&dept_issue_goes=" + dept_issue_goes + "",

                function () {
                   $.unblockUI();

                }
        );  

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



<style>

    .red_high{
        color: black;
        font-weight: bold;
    }


    .font_deco{

        font-size: 12px;
    }



</style>

<div class="row">
    <!-- SELECT2 EXAMPLE -->
    <div class="col-lg-12">
    </div>
    <div class="col-lg-12 col-xs-12">
        <div class="box box-default">
            <div class="panel box box-primary">
                <h4 class="box-title">&nbsp;&nbsp; Complaint Dashboard</h4>
                <div class="box-body">
                    <div class="col-lg-3 text-center" id="names_pic">
                        <div class="form-group" style="width: 250px;" >
                            <label>DEPARTMENT</label>
                            
                            <div class="input-group">
                            
                                <select id='dept_issue_goes' name="dept_issue_goes"  class="form-control select2"   style="width:300px;">
                                  <option selected="-1">SELECT YOUR DEPARTMENT</option>
                                                        
                                 </select>
                    
                            </div>
        
    </div>
                    </div>
                    
                    
                  
                 

				
                    <div class="col-lg-1 text-center" style="display: flex; justify-content: space-between;">
                        <a class="btn btn-app"  onclick="load_list()"><i class="fas fa-search" style="justify-content: space-between;"></i>Search</a>
                    </div>
                	</div>
               


                <div id="dv4" style="
                     width: auto; 
                     height: auto; 
                     margin-top: 10px;
                     overflow-x:scroll;
                     overflow-Y:scroll;
                     float:inherit;" align="center">
                </div>
                
                
            </div>
        </div>
    </div>
</div>
    
    

