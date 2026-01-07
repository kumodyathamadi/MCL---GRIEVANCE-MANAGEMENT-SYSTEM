<script type="text/javascript">
    $.getJSON("controllers/getDBUp_dana.php",
            {
                method: "get_buyer_data"
            },
            function (a) {
                $("#buyer_id >option").remove();
                $("#buyer_id").append(new Option("Select a Buyer...", "-1"));
                for (var b in a)
                {
                    $("#buyer_id").append(new Option(a[b]['val'], a[b]['val']));
                }
                $("#buyer_id").trigger("updateResults");

            });

 
    
    
 
    
</script> 
<script type="text/javascript">
 
    
    
 $(document).ready(function(){
$("#save_qa").click(function() {    
var buyer_id = $("#buyer_id").val();
var from_date =$("#from_date").val();
var to_date =$("#to_date").val();
var link2 ="stimulsoft/index.php?stimulsoft_client_key=ViewerFx&stimulsoft_report_key=buyer_wise_eff_rpt_view.mrt&buyer_id='"+buyer_id+"'&from_date='"+from_date+"'&to_date='"+to_date+"'";
document.getElementById('if1').setAttribute("src",link2);

});

});

</script>
</head>

<!-- SELECT2 EXAMPLE -->


<!-- /.box -->
<div class="box box-default">
    <div class="box-header with-border">
        <h3 class="box-title">Tag</h3>

        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
        </div>
    </div>
    <!-- /.box-header -->
    <!--        <form id="add_buyer" name="add_buyer" class="form">-->
    <div class="box-body">
        <div class="row"><div class="col-md-12">
                <div class="form-group" style="width: 450px;">
                    <label>BUYER</label>

                    <div class="input-group">
                        <select id="buyer_id" name="buyer_id" class="form-control select2" style="width: 350px;">
                            <option value="-1">Please select a Buyer</option>
                        </select>
                    </div>
                    <!-- /.input group -->
                </div>
                 

      <div class="form-group" style="width: 450px;">
                    <label>From Date</label>

                   <div class="input-group">
                        <input id="from_date" name="from_date" type="text" class="form-control datepicker">

                    </div>
                    <!-- /.input group -->
                </div>
 <div class="form-group" style="width: 450px;">
                    <label>To Date</label>

                   <div class="input-group">
                        <input id="to_date" name="to_date" type="text" class="form-control datepicker">
                    </div>
                    <!-- /.input group -->
                </div>



                </br>
                <div class="widget">
                    <div class="toolbar bottom TAR">
                        <button class="btn btn-primary" id="save_qa" style="width: 200px; background-color: orange">View</button>
                    </div>
                </div></br>
                <div class="widget">
                    <iframe id="if1" width=100% height="550px" src=""></iframe> 

                </div>
                <!-- /.col -->
            </div></div>


        <!--            <button type="button" onclick="delete_process_details_master()" style="width: 200px; float: right; background-color: orangered;" class="btn btn-block btn-success btn-lg">Delete Process Details</button>
        -->

        <!-- /.row -->
    </div>
    <!--        </form>-->
    <!-- /.box-body -->

</div>
<!--PROCESS DETAILS-->




<!--        </form>-->
<!-- /.box-body -->



<!-- Page script -->
<script>
    $(function () {
        //Initialize Select2 Elements
        $(".select2").select2();

    });
</script>