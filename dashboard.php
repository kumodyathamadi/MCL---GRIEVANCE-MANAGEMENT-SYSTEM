<script>


    $(function () {
        //Initialize Select2 Elements
        $(".select2").select2();

    });

   get_dev_smpl_quantities();
 
  
   


    function get_dev_smpl_quantities() {
		
		
        $.getJSON("controllers/getDBUp_dana.php",
                {
                    method: "get_smpl_one_quantities"
                },
                function (a) {

                    document.getElementById("total_smpl_qty").innerHTML = a[0]['last_day_smpl_qty'];
                    
                    document.getElementById("last_date").innerHTML = a[0]['Date'];
                   // document.getElementById("drop_smpl").innerHTML = a[0]['drop_smpl'];
					//document.getElementById("reject_smpl").innerHTML = a[0]['reject_smpl'];
                });
    }
	
	

	
	
    
    

	
	        
	

    function reset_the_data(){
            get_dev_smpl_quantities();
  
   
	
        
    }

setInterval(reset_the_data, 60000);



</script>


<!-- Main content -->


    <form id="cut_add" name="cut_add" class="form">

         <div class="panel box box-primary">
                  <div class="box-header with-border">
                      <h4 class="box-title">
                        LAST DAY TOTAL SAMPLE QTY
<!--                      <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                        Day : 07-11-2017
                      </a>-->
                    </h4>
                  </div>
             
<!--                  <div id="collapseOne" class="panel-collapse collapse in">-->
                    <div class="box-body">
                    
                        

        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-maroon">
                    <div class="inner">
                        <h3 id="total_smpl_qty">-</h3>

                        <p>TOTAL SAMPLE QTY</p>
                        <p id="last_date"></p>
                    </div>
                    <div class="icon">

                        <img src="bg_imgs/cloth.png" alt=""/>
                    </div>
                    <!--<a href="http://192.168.150.80/pms_pt/index.php?page=Day%20Cutting%20Progress&tableID=" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>-->
                </div>
            </div>
            <!-- ./col -->
         
            <!-- ./col -->
            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-blue">
                    <div class="inner">
                        <h3 id="confirm_smpl">-</h3>

                        <p>CONFIRM</p>
                    </div>
                    <div class="icon">
                        <img src="bg_imgs/line_out_icon.png" alt=""/>
                    </div>
                    <!--<a href="http://192.168.150.80/pms_pt/index.php?page=pms_issuing_progress&tableID=" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>-->
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-orange">
                    <div class="inner">
                        <h3 id="drop_smpl">-</h3>

                        <p>DROP</p>
                    </div>
                    <div class="icon">
                        <img src="bg_imgs/trolly_icon.png" alt=""/>
                    </div>
                    <!--<a href="http://192.168.150.80/pms_pt/index.php?page=day_line_out&tableID=" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>-->
                </div>
            </div>
            
            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-green">
                    <div class="inner">
                        <h3 id="reject_smpl">-</h3>

                        <p>REJECT</p>
                    </div>
                    <div class="icon">
                        <img src="bg_imgs/rej_cloth.png" alt=""/>
                    </div>
                  <!-- <a id="last_days3"  href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>-->
                </div>
                 
            </div>
            <!-- ./col -->
        </div>
        <!-- /.row -->
        <!-- Main row -->
 
    
        <!-- /.row (main row) -->

 
                        
                        
                        
                    </div>
                  </div>
               
    
    
    
     
               
    </form>
    



<!-- /.content -->
<script>





</script>































<!--<script>
 




</script>


 Main content 
    <section class="content">
        
        <div class="row">
            
            
            
      </div>
       <div class="row">
        <div class="col-md-12">
           AREA CHART 
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title"></h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
              </div>
            </div>
            <div class="box-body center">
                
        
              <div class="col-lg-10 text-center">
                <img align="center" src="bg_imgs/source.gif" alt=""/>
            
             </div>
            </div>
             /.box-body 
          </div>
           /.box 

          
     -->
    
    
    
    
    
    
    </section>
    <!-- /.content -->
   <script>
 
      
      
      
      
</script>












