<script type="text/javascript">

    $(document).ready(function() { 
		$("#myForm").submit(function(){
		 $("#pb").width('0%');
		setTimeout("sendRequest()", 1000);
    
    
    });



});



//SAVE THE FORM TO DB

function submit_your_grievance() {
	
	
    var emp_name = $('#emp_name').val();
    var date_submitted = $('#date_submitted').val();
    var emp_number = $('#emp_number').val();
    var nature_of_empl = $('#nature_of_empl').val();
    var date_of_Incident = $('#date_of_Incident').val();
    var time_of_Incident = $('#time_of_Incident').val();
    var location_Incident = $('#location_Incident').val();
    var witnesses_name = $('#witnesses_name').val();
    var describe_Incident = $('#describe_Incident').val();
    var policies_violated = $('#policies_violated').val();
    var resolution_Req = $('#resolution_Req').val();
   // var issued_approval = $('#issued_approval').val();
//    var issued_approval_date = $('#issued_approval_date').val();
//    var hrm_name = $('#hrm_name').val();
//    var hrm_date = $('#hrm_date').val();
	
	
	

    if (date_submitted == '' ||
describe_Incident == '' ) {
        alert("You must fill in the required fields ... !");
        return false; 
		
    }




    $.getJSON("controllers/getDBUp_emp_grievance.php", {
		
        method: "submit_my_grievance",
		
		
        emp_name: emp_name,
        date_submitted: date_submitted,
        emp_number: emp_number,
        nature_of_empl: nature_of_empl,
        date_of_Incident: date_of_Incident,
        time_of_Incident: time_of_Incident,
        location_Incident: location_Incident,
        witnesses_name: witnesses_name,
        describe_Incident: describe_Incident,
        policies_violated: policies_violated,
        resolution_Req: resolution_Req
        //issued_approval: issued_approval,
//        issued_approval_date: issued_approval_date,
//        hrm_name: hrm_name,
//        hrm_date: hrm_date
		
		
		
		
    }, function (a) {
		
		
		
        if (a == '1') {
            note('Saved Successfully...', 'shane_done');
			
			
			
            $('#emp_name').val('');
            $('#date_submitted').val('');
            $('#emp_number').val('');
            $('#nature_of_empl').val('');
            $('#date_of_Incident').val('');
            $('#time_of_Incident').val('');
            $('#location_Incident').val('');
            $('#witnesses_name').val('');
            $('#describe_Incident').val('');
            $('#policies_violated').val('');
            $('#resolution_Req').val('');
            //$('#issued_approval').val('');
//            $('#issued_approval_date').val('');
//            $('#hrm_name').val('');
//            $('#hrm_date').val('');
        } else {
            note('Not Saved...', 'error');
        }
    });

    $.unblockUI();
    return false;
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
	
	





  
  
 //GET ALL EMP NO'S
 
 
// $.getJSON("controllers/getDBUp_emp_grievance.php",
// {
//              method:"get_all_employee_numbers"
// },
//          
//          function(a){
//              $("#emp_number >option").remove();
//              $("#emp_number").append(new Option("Select Type...",""));
//              for(var b in a)
//                  {
//             $("#emp_number").append(new Option(a[b]['val'],a[b]['id']));                
//        }
//           $("#emp_number").trigger("updateResults");       
//});
 
 
 
 
 
   
 //GET EMP NAME
 
 
// $.getJSON("controllers/getDBUp_emp_grievance.php",
// {
//              method:"get_employee_name"
// },
//          
//          function(a){
//              $("#emp_name >option").remove();
//              $("#emp_name").append(new Option("Select Type...",""));
//              for(var b in a)
//                  {
//             $("#emp_name").append(new Option(a[b]['val'],a[b]['id']));                
//        }
//           $("#emp_name").trigger("liszt:updated");            
//});

 
         
      
</script> 



<div class="center">
  <div class="container py-5">
    <div class="card mx-auto" style="max-width: 850px;">

      <!-- Header -->
      <div class="form-header">
      <br>
        <h1><i class="fa-solid fa-user-gear me-2"></i>සේවක ගැටළු ඉදිරිපත් කිරීමේ පෝරමය</h1>
        <p>කරුණාකර ඔබේ දුක්ගැනවිල්ල පිළිබඳ විස්තර පහතින් සපයන්න.</p>
        <div class="divider"></div>
       <br>
      </div>

      <!-- Form -->
      <div class="p-4 p-md-5 bg-white">
        <form onsubmit="return submit_your_grievance()">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">සේවකයාගේ නම</label>
              <div class="input-group">
                <span class="input-group-text"></span>
               <input type="text" id="emp_name"  name="emp_name" class="form-control" style="width: 300px;">
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">ඉදිරිපත් කරනු ලබන දිනය</label>
              <div class="input-group">
                <span class="input-group-text"></span>
                <input type="date" id="date_submitted" style="width: 300px;" class="form-control" required>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">සේවක අංකය</label>
              <div class="input-group">
                <span class="input-group-text"></span>
               
                <input type="text" id="emp_number"  name="emp_number" class="form-control" style="width: 300px;">
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">රැකියවේ ස්වභාවය</label>
              <div class="input-group" >
                <span class="input-group-text"></span>
                <select class="form-select" id="nature_of_empl" style="width: 300px;">
                  <option value="-1">Select One.....</option>
                  <option value="1">ස්ථිර </option>
                  <option value="2">කොන්ත්‍රාත් </option>
                  <option value="3">අර්ධකාලීන </option>
                  <option value="4">තාවකාලික </option>
                  <option value="5">සීමාවාසික පුහුණුව</option>
                </select>
              </div>
            </div>
          </div>

          <div class="section-title" style="font-size:20px">ගැටළුවට හේතු වූ සිද්ධිය</div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">සිදුවීම සිදු වූ දිනය </label>
              <div class="input-group">
                <span class="input-group-text"></span>
                <input type="date" id="date_of_Incident" class="form-control" style="width: 300px;">
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">සිදුවීම සිදු වූ වේලව </label>
              <div class="input-group">
                <span class="input-group-text"></span>
                <input type="time" id="time_of_Incident" class="form-control" style="width: 300px;">
              </div>
            </div>
            
        

            <div class="col-12">
              <label class="form-label">සිදුවීම සිදු වූ ස්ථානය</label>
              <div class="input-group">
                <span class="input-group-text"></span>
                <input type="text" id="location_Incident" class="form-control" placeholder="" style="width: 300px;">
              </div>
            </div>

            <div class="col-12">
              <label class="form-label">සාක්ෂිකරුවන්ගේ නම්</label>
              <div class="input-group">
                <span class="input-group-text"></span>
                <input type="text" id="witnesses_name" class="form-control" placeholder="" style="width: 300px;">
              </div>
            </div>

            <div class="col-12">
              <label class="form-label">සිදුවීම් විස්තරය</label>
              <div class="input-group">
                <span class="input-group-text"></span>
                <textarea class="form-control" id="describe_Incident" rows="4" placeholder="සිද්ධිය විස්තරාත්මකව විස්තර කරන්න" style="width: 750px;"></textarea>
              </div>
            </div>

            <div class="col-12">
              <label class="form-label">උල්ලංඝනය කිරීම්</label>
              <div class="input-group">
                <span class="input-group-text"></span>
                
                 <input type="text" id="policies_violated" class="form-control" placeholder="උල්ලංඝනය කළ ඕනෑම ප්‍රතිපත්තියක් සඳහන් කරන්න" style="width: 750px;">
              </div>
            </div>

            <div class="col-12">
              <label class="form-label">විසදුම් </label>
              <div class="input-group">
                <span class="input-group-text"></span>
                 <input type="text" id="resolution_Req" class="form-control" placeholder="" style="width: 750px;">
              </div>
            </div>
          </div>

          
          

           
           
          </div>

<br>
          <div class="text-center mt-5">
            <button type="submit" class="btn btn-primary btn-lg px-4" onClick="">
             Submit Grievance
            </button>
          </div>
          <br><br>
        </form>
      </div>
    </div>
  </div>
 </div>
    
  
  
  
  
  
  
  
  
  
  
  
  <style>
  .center {
  margin: auto;
  width: 80%;
  
}
    body {
      background-color:#E5F5F4;
      font-family: 'Segoe UI', sans-serif;
    }

    .card {
      border: none;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
      border-radius: 12px;
      overflow: hidden;
	  border-style: solid;
 	 border-color:#3da9fc;
    }

    .form-header {
      background: linear-gradient(135deg, #0b74da, #3da9fc);
      color: #fff;
      text-align: center;
      padding: 2rem 1rem;
      position: relative;
    }

    .form-header h1 {
      font-weight: 600;
      font-size: 2.6rem;
      margin-bottom: 0.3rem;
    }
	
	.form-header p {
      font-weight: 400;
      font-size: 1.4rem;
      
    }

    .divider {
      height: 4px;
      width: 60px;
      background: #fff;
      border-radius: 2px;
      margin: 1rem auto 0;
      opacity: 0.9;
    }

    label {
      font-size: 1.2rem;
      font-weight: 500;
    }

    .input-group-text {
      background-color:#C8EDF7;
      border-color: #d7e6f5;
      color: #0b74da;
    }
	
	
.p-4.p-md-5.bg-white {
  background-color: #e7f1ff;   
  padding-left: 40px !important;
  padding-right: 20px;        
  padding-top: 30px;
  padding-bottom: 30px;
}

    .form-control, .form-select {
      border-radius: 8px;
      border-color: #d7e6f5;
    }

    .btn-primary {
      background-color: #0b74da;
      border-color: #0b74da;
      border-radius: 8px;
      padding: 10px 18px;
    }

    .btn-primary:hover {
      background-color:#050774;
      border-color: #095eb0;
    }

    .section-title {
      color: #0b74da;
      font-weight: 600;
      margin-top: 1.8rem;
      margin-bottom: 1rem;
      font-size: 1.1rem;
      border-left: 4px solid #0b74da;
      padding-left: 10px;
    }
  </style>