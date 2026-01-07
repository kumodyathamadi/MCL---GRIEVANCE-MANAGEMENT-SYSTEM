 <script type="text/javascript">
 
 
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

<?php

               require_once('controllers/system_db.php');
                $systemAccess = new system_db();
               
			   
			   	$order_id = $_GET["order_id"];
				$item = $_GET["item"];
				$design_referance = $_GET["design_referance"];
				$buyer = $_GET["buyer"];
				$department = $_GET["department"];
				$seasion = $_GET["seasion"];
				$image = $_GET["image"];
				
				
             $arrayttl = $systemAccess->img_lib_display($order_id, $item, $design_referance, $buyer, $department, $seasion, $image);


    
    
foreach ($arrayttl as $value2) {
   
   
   $order_id = $order_id;
    $item = $item;
    $design_referance = $design_referance;
    $buyer = $buyer;
    $department = $department;
    $seasion = $seasion;
    $image = $image;
	
	

    echo <<<END
<section class="bg-light py-4 my-5">
   <div class="row">
	<div class="col-lg-12 col-xs-12">
        <div class="box box-default">
            <div class="panel box box-primary">
				
                    
                    <div class="box-body">
                    	<div class="row" class="col-md-12 col-sm-12 col-xs-12" id="machine_list">
                        	<div class="col-md-6 col-sm-12 col-xs-12">
							<div style="display: flex; align-items: center; gap: 1rem;">
                     <img src="uploads/<?php echo $value2['image']; ?>" class="image" style="width: 50%; height: 200px; object-fit: cover; border-radius: 8px;">



                    </div>
                   </div>
                  </div>
				</div>
				
				
					<div class="box-body">
                    	<div class="row" class="col-md-12 col-sm-12 col-xs-12" id="machine_list">
                        	<div class="col-md-6 col-sm-12 col-xs-12">
							<div style="display: flex; align-items: center; gap: 1rem;">
                        <label for="order_id" style="white-space: nowrap;">ORDER ID:</label>
                        <input id="order_id" name="order_id" disabled 
                               style="text-align: center; width: 50%;" 
                              value="{$value2['order_id']}"
                               type="text" 
                               class="form-control red_high">
                    </div>
                        	</div>
                    </div>
				</div>
					
					
					
					<div class="box-body">
                    	<div class="row" class="col-md-12 col-sm-12 col-xs-12" id="machine_list">
                        	<div class="col-md-6 col-sm-12 col-xs-12">
							<div style="display: flex; align-items: center; gap: 1rem;">
                        <label for="item" style="white-space: nowrap;">ITEM:</label>
                        <input id="item" name="item" disabled 
                               style="text-align: center; width: 50%;" 
                               value="{$value2['item']}"
                               type="text" 
                               class="form-control red_high">
                    </div>
                        	</div>
                    </div>
				</div>
				
				
				<div class="box-body">
                    	<div class="row" class="col-md-12 col-sm-12 col-xs-12" id="machine_list">
                        	<div class="col-md-6 col-sm-12 col-xs-12">
							<div style="display: flex; align-items: center; gap: 1rem;">
                        <label for="design_referance" style="white-space: nowrap;">DESIGN REFERENCE:</label>
                        <input id="design_referance" name="design_referance" disabled 
                               style="text-align: center; width: 50%;" 
                              value="{$value2['design_referance']}"
                               type="text" 
                               class="form-control red_high">
                    </div>
                        	</div>
                    </div>
				</div>
				
				
				
				
				<div class="box-body">
                    	<div class="row" class="col-md-12 col-sm-12 col-xs-12" id="machine_list">
                        	<div class="col-md-6 col-sm-12 col-xs-12">
							<div style="display: flex; align-items: center; gap: 1rem;">
                        <label for="buyer" style="white-space: nowrap;">BUYER:</label>
                        <input id="buyer" name="buyer" disabled 
                               style="text-align: center; width: 50%;" 
                              value="{$value2['buyer']}"
                               type="text" 
                               class="form-control red_high">
                    </div>
                        	</div>
                    </div>
				</div>
				
				
				<div class="box-body">
                    	<div class="row" class="col-md-12 col-sm-12 col-xs-12" id="machine_list">
                        	<div class="col-md-6 col-sm-12 col-xs-12">
							<div style="display: flex; align-items: center; gap: 1rem;">
                        <label for="department" style="white-space: nowrap;">DEPARTMENT:</label>
                        <input id="department" name="department" disabled 
                               style="text-align: center; width: 50%;" 
                              value="{$value2['department']}"
                               type="text" 
                               class="form-control red_high">
                    </div>

                        	</div>
                    </div>
				</div>
				
				
				
				<div class="box-body">
                    	<div class="row" class="col-md-12 col-sm-12 col-xs-12" id="machine_list">
                        	<div class="col-md-6 col-sm-12 col-xs-12">
							 <div style="display: flex; align-items: center; gap: 1rem;">
                        <label for="seasion" style="white-space: nowrap;">SEASON:</label>
                        <input id="seasion" name="seasion" disabled 
                               style="text-align: center; width: 50%;" 
                               value="{$value2['seasion']}"
                               type="text" 
                               class="form-control red_high">
                    </div>
                        	</div>
                    </div>
				</div>
				
				
				
				

            	</div>
            </div>
        </div>
    </div>
</section>
END;
}

?>
    
    
   



<style>
  /* Section Styling */
section.bg-light {
    background-color: #f8f9fa;
}

/* Card Styling */
.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    padding: 1rem;
    transition: all 0.3s ease;
    transform: translateY(0);
    background-color: #ffffff;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
    background-color: #f0f8ff; /* Light blue tint on hover */
    cursor: pointer;
}


/* Image */
.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 1rem;
}

/* Input Row (Label + Input) */
.card div[style*="display: flex"] {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 0.75rem;
}

/* Label */
.card label {
    min-width: 130px; /* or adjust based on label width */
    font-weight: 500;
    color: #333;
    white-space: nowrap;
}

/* Input */
.card input.form-control {
    flex: 1;
    padding: 0.375rem 0.75rem;
    border-radius: 6px;
    border: 1px solid #ced4da;
    background-color: #e9ecef;
    font-weight: bold;
    color: #495057;
    text-align: center;
}

/* Red highlight class for inputs */
.red_high {
    border: 1px solid #0076ff !important;
    background-color: #bed1e6 !important;
    color: #333 !important;
}


    </style>