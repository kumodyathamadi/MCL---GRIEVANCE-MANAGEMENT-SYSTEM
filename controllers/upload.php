<?php
require_once("../class.login.php");
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_FILES["userfile"])) {             
$folder = "../uploads/"; 

                        $name = $_FILES['userfile']['name']; //get the name of the image
                        list($txt, $ext) = explode(".", $name); //extract the name and extension of the image
			$actual_image_name =  str_replace(" ", "_", $txt)."_".time().".".$ext; //actual image name going to store in your folder
			$tmp = $_FILES['userfile']['tmp_name']; 
			move_uploaded_file($tmp, $folder.$actual_image_name); //move the file to the folder
                                            
             $_SESSION['actual_image_name']=$actual_image_name;      
			 
			  $actual_image_name.'kkkkkkkkk'  ;      
}                     
?>