<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
 
  
    
      <link rel="stylesheet" href="css/style.css">
  <script src="js/jquery.min.js" type="text/javascript"></script>
    <script  src="js/index.js"></script>
</head>



<body class="hold-transition login-page">
    
    <body>
  <div class="wrapper">
	<div class="container">
		<h1 href="index.php">Welcome</h1>
 
		
		 
                    <form class="form" name="loginformname" method="post" enctype="application/x-www-form-urlencoded" action="form_action.php">
			<input type="text" name="username" id="username" placeholder="Username">
			<input type="password" id="password" name="password" placeholder="Password">
			<button type="submit" id="login-button">Login</button>
		</form>
	</div>
	
	<ul class="bg-bubbles">
		<li></li>
		<li></li>
		<li></li>
		<li></li>
		<li></li>
		<li></li>
		<li></li>
		<li></li>
		<li></li>
		<li></li>
	</ul>
</div>
 
  

</body>
    
     

<!-- jQuery 2.1.4 -->
<script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
<!-- Bootstrap 3.3.5 -->
<script src="bootstrap/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });
  });
</script>
</body>
</html>
