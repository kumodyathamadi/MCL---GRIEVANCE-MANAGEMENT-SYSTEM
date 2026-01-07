<?php
require_once("../class.login.php");
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_FILES["userfile_cad"])) {             
$folder = "../smpl_cad/"; 

                        $name = $_FILES['userfile_cad']['name']; //get the name of the image
                        list($txt, $ext) = explode(".", $name); //extract the name and extension of the image
			$actual_image_name_cad =  str_replace(" ", "_", $txt)."_".time().".".$ext; //actual image name going to store in your folder
			$tmp = $_FILES['userfile_cad']['tmp_name']; 
			move_uploaded_file($tmp, $folder.$actual_image_name_cad); //move the file to the folder
                                            
             $_SESSION['actual_image_name_cad']=$actual_image_name_cad;      
			 
			  //$actual_image_name.'kkkkkkkkk'  ;      
}                     
?>