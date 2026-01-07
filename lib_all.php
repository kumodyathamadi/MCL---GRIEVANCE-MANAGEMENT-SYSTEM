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

 

 
        $.getJSON("controllers/getDBUp_dana.php",
                {
                    method: "get_all_smpl_img"
                   
                },
                function (a) {


                    $('#sample_list').empty();
                    $("#sample_list").find("tr:not(:first)").remove();
                    for (var b in a)
					
					
					
                    
  $('#sample_list').append("<div id='machine_item' class='col-md-4 col-sm-12 col-xs-12'> \n\ <h5> BARCODE - "+ a[b]['barcode'] + "</h5> \n\<h6> STYLE - "+ a[b]['style'] + "</h6> \n\ <h6> <p>BUYER -"+ a[b]['int_buyer'] + " </p> </h6>\n\<h6> <p>DEPARTMENT -"+ a[b]['department'] + " </p> </h6>\n\<h6> <p>SEASION -"+ a[b]['seasion'] + " </p> </h6>\n\ <p> LIBRARY QTY - "+ a[b]['LIB_QTY'] + " </p>\n\ <img src=uploads/"+ a[b]['actual_image_name'] + " class='img-rounded' alt='Cinque Terre' width='150' height='150'>  </div>");
    

                    
			
                    
             
                    
                    
         
                    
                });
    
    
     


   


</script> 




<div class="row">
  



  <div class="col-lg-12 col-xs-12">
        <div class="box box-default">
            <div class="panel box box-primary">
                <div class="box-header with-border">
                    <h4 class="box-title">
                        SAMPLE LIBRARY
                    </h4>
                </div>
                <div class="box-body">

                    <div class="row" class="col-md-12 col-sm-12 col-xs-12" id="sample_list">

                        <div id="lib_list" class="col-md-6 col-sm-12 col-xs-12">
                            
                        </div>


                    </div>


                </div>
            </div>


            <!--                  <div id="collapseOne" class="panel-collapse collapse in">-->
            <div class="box-body">



            </div>
        </div>

    </div>
    




</div>


