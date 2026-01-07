<script type="text/javascript">


   $(document).ready(function() { 
  $("#myForm").submit(function(e){
    e.preventDefault(); // prevent the form from reloading page
    $("#pb").width('0%');
    setTimeout(sendRequest, 1000);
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


//SAVE THE FORM TO DB

 function add_department(){
 		var loccation = $('#loccation').val();
	    var departments = $('#departments').val();
	   

   
        if ( departments ==''
		        ||loccation == ''
               
                ) {

            alert("Please fill the required fields...!");
        } else {
			
            $.getJSON("controllers/getDBUp_add_master_data.php",
                    {
                        method: "add_departments_to_master_data",
						loccation:loccation,
						departments:departments
						
						
                    },
                    function (a) {
						 if (a == '1') {
							 note('Saved Succesfully...', 'shane_done');
			   
			   				 $('#loccation').val('');
							 $('#departments').val('');
							 
												
                           
                        } else {
                            note('Not Saved...', 'error');
                           
                           
                        }
                    });
					
					
		
        }
        $.unblockUI();
    
  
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

     
<form id="myForm" onsubmit="return false;">   
  <center>
    <div class="form-container animated-form">
      <h2 style="color:#000000; font-weight:600;">DEPARTMENTS</h2>

      <table class="styled-table">
        <tr>
          <td class="label">LOCATION *</td>
          <td>
            <select id="loccation" name="loccation" class="input-field"> 
              <option value="-1">Select One.....</option>
              <option value="1">DICKWELLA</option>
              <option value="2">PITIGALA</option>
              <option value="3">CENTRAL</option>
            </select>
          </td>
        </tr>

        <tr>
          <td class="label">DEPARTMENT *</td>
          <td>
            <input id="departments" name="departments" class="form-control select2" style="width: 100%;" />
          </td>
        </tr>

        <tr>
          <td colspan="2" style="text-align:center; padding-top:15px;">
            <button type="button" class="btn btn-primary" onclick="add_department();">SUBMIT</button>
          </td>
        </tr>
      </table>
    </div>
  </center>
</form>


<style>
/* Basic styling for the body and centering the form */

body {
  background-image: url('./bg_imgs/background.jpeg" ');
  background-repeat: no-repeat;
  background-attachment: fixed;  
  background-size: cover;
}


@keyframes progressAnim {
  from { width: 20%; }
  to { width: 100%; }
}

/* Container for the entire form */
.form-container {
  background-color:#E3E3E3;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 650px;
  border: 5px solid black;
  box-sizing: border-box;
}

/* Styling for the form's heading */
.form-container h2 {
  text-align: center;
  color: #333;
  margin-top: 0;
  margin-bottom: 30px;
  font-size: 2em;
  font-weight: 900;
  border-bottom: 2px solid #007bff;
  padding-bottom: 10px;
}

/* Styling for the table and its cells */
.styled-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 15px;
}

.styled-table td.label {
  font-weight: 600;
  font-size:16px;
  color:#000000;
  padding: 0 15px 0 0;
  white-space: nowrap;
  vertical-align: top;
}

.styled-table tr {
  margin-bottom: 15px;
}

/* General styling for all input fields (text, select, textarea) */
.input-field,
.textarea-field,
.form-control.select2 {
  width: 100%;
  padding: 9px;
  border: 1px solid #ccc;
  border-radius: 6px;
  box-sizing: border-box;
  font-size: 13px;
  transition: border-color 0.3s, box-shadow 0.3s;
}

.input-field:focus,
.textarea-field:focus,
.form-control.select2:focus {
  border-color: #007bff;
  box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
  outline: none;
}

.textarea-field {
  resize: vertical;
  min-height: 100px;
}

/* Styling for the file upload section */
.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  font-weight: 600;
  color:#FFFFFF;
  margin-bottom: 8px;
}

input[type="file"] {
  border: 1px solid #ddd;
  padding: 10px;
  border-radius: 8px;
  background-color: #f9f9f9;
}


.btn-primary {
  background-color: #007bff;
  color: #fff;
}

.btn-primary:hover {
  background-color: #0056b3;
  transform: translateY(-2px);
}



/* Animation for form entry */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animated-form {
  animation: fadeInUp 0.8s ease-in-out;
}

/* Subtle scaling animation for buttons */
.animated-btn {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.animated-btn:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
}

/* Better shadow for the form */
.form-container {
  animation: fadeInUp 1s ease;
  transition: all 0.3s ease-in-out;
}

/* Responsive tweaks */
@media screen and (max-width: 768px) {
  .form-container {
    padding: 20px;
    max-width: 95%;
  }
  .styled-table td.label {
    font-size: 14px;
  }
  .btn, .btn2 {
    font-size: 14px;
    padding: 10px 20px;
  }
}

/* Glow on focus */
input:focus, select:focus, textarea:focus {
  outline: none;
  border-color: #0066ff;
  box-shadow: 0 0 8px rgba(0, 102, 255, 0.3);
}

</style>