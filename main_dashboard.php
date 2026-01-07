<script>


$(function () {
        //Initialize Select2 Elements
        $(".select2").select2();

 });

get_all_total_tickets_count();
get_all_new_tickets_count();
get_all_solved_tickets_counts();
get_all_pending_tickets_counts();

  
 
  
 	  
	function show_details()
    {
        
        $('#det').click();
        
    }
	   


    function get_all_total_tickets_count() {
		
		
        $.getJSON("controllers/get_DBUP_dashboard.php",
                {
                    method: "get_total_tickets_count"
                },
                function (a) {

                    document.getElementById("total_tickets").innerHTML = a[0]['total_tickets'];
		           
                });
    }



    function get_all_new_tickets_count() {
		
		
        $.getJSON("controllers/get_DBUP_dashboard.php",
                {
                    method: "get_new_tickets_count"
                },
                function (a) {

                    
		            document.getElementById("new_tickets").innerHTML = a[0]['new_tickets'];
                   
                });
    }





    function get_all_solved_tickets_counts() {
		
		
        $.getJSON("controllers/get_DBUP_dashboard.php",
                {
                    method: "get_solved_tickets_count"
                },
                function (a) {

                    document.getElementById("solved_tickets").innerHTML = a[0]['solved_tickets'];
					
                });
    }






    function get_all_pending_tickets_counts() {
		
		
        $.getJSON("controllers/get_DBUP_dashboard.php",
                {
                    method: "get_pending_tickets_count"
                },
                function (a) {

					document.getElementById("pending_tickets").innerHTML = a[0]['pending_tickets'];
                });
    }






    function reset_the_data(){
            get_all_total_tickets_count();
			get_all_new_tickets_count();
			get_all_solved_tickets_counts();
			get_all_pending_tickets_counts();
     
    }

setInterval(reset_the_data, 60000);



</script>


<!-- Main content -->    
    
    
    <form id="cut_add" name="cut_add" class="form">
  <!-- TODAY CARD -->
  <div class="card">
    <div class="card-header">
      <h4 class="card-title">TICKET CENTER DASHBOARD</h4>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col">
          <div class="stat-card bg-aqua">
            <div class="inner">
              <h3 id="total_tickets">-</h3>
              <h2>TOTAL TICKETS</h2>
            </div>
            <div class="icon">
            <img src="./bg_imgs/total.png" alt="" />
          
            </div>
          </div>
        </div>

        <div class="col">
          <div class="stat-card bg-green">
            <div class="inner">
              <h3 id="new_tickets">-</h3>
              <h2>NEW TICKETS</h2>
            </div>
            <div class="icon">
              <img src="./bg_imgs/img__2_-removebg-preview.png" alt="" />
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col">
          <div class="stat-card bg-yellow">
            <div class="inner">
              <h3 id="solved_tickets">-</h3>
              <h2>SOLVED TICKETS</h2>
            </div>
            <div class="icon">
              <img src="./bg_imgs/img__3_-removebg-preview.png" alt="" />
            </div>
          </div>
        </div>

        <div class="col">
          <div class="stat-card bg-red">
            <div class="inner">
              <h3 id="pending_tickets">-</h3>
              <h2>PENDING TICKETS</h2>
            </div>
            <div class="icon">
              <img src="./bg_imgs/img-removebg-preview.png" alt="" />
            </div>
          </div>
        </div>
      </div>
    </div>
    
    
     <div class="container">
  
  
  <button type="button" class="btn btn-dark" style="background:#050404; color:#FFFFFF; width:15%;" value="+ RAISE TICKET " onClick="show_details();">+ RAISE TICKET</button>
</div>

  

  </div>

  


</form>


<style>
  

    .card {
      background: #fff;
      border-radius: 12px;
      margin: 20px auto;
      padding: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      max-width: 1200px;
    }
  
    .card-header {
      border-bottom: 2px solid #f1f1f1;
      padding-bottom: 8px;
      margin-bottom: 15px;
    }
  
    .card-title {
      margin: 0;
      font-size: 40px;
      font-weight: bold;
      color: #333;
      text-align: center;
    }
  

    .row {
      display: flex;
      flex-wrap: wrap;
      gap: 55px;
    }
  
 
    .row + .row {
      margin-top: 20px;
    }
  
    .col {
      flex: 1 1 calc(25% - 15px);
      min-width: 200px;
    }
  
    /* Stat cards */
    .stat-card {
      position: relative;
      color: #fff;
      border-radius: 10px;
      padding: 20px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
      transition: transform 0.2s ease, box-shadow 0.3s ease;
    }
  
    .stat-card:hover {
      transform: translateY(-9px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }
  
    .stat-card .inner h3 {
      font-size: 28px;
      margin: 0;
    }
  
    .stat-card .inner h2 {
      font-size: 18px;
      margin-top: 6px;
    }
  
    .stat-card .icon {
      position: absolute;
      top: 10px;
      right: 15px;
      opacity: 0.2;
    }
  
    .stat-card .icon img {
      width: 80px;
      height: 80px;
    }
  
    /* Color backgrounds */
    .bg-aqua {
      background: #17a2b8;
    }
    .bg-green {
      background: #28a745;
    }
    .bg-yellow {
      background: #c507ff;
      color: #fff;
    }
    .bg-red {
      background: #dc3545;
    }

.container {
  text-align: center;   
  margin-top: 40px;     
}

.container .btn {
  background-color: #070707;
  color: #fff;
  font-size: 16px;
  padding: 16px 30px;
  border: none;
  cursor: pointer;
  border-radius: 5px;
  text-align: center;
  display: inline-flex;    
  align-items: center;    
  gap: 8px;                  
}

.container .btn:hover {
  background-color: rgb(97, 97, 95);
  color: white;
}


.btn i {
  margin-right: 8px; 
}

  </style>










