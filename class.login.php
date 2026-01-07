<?php
//For security reasons, don't display any errors or warnings. Comment out in DEV.
error_reporting(0);
//start session
session_name("grievance");
session_start();

class logmein {
    //table fields
    var $user_table = 'user_master';          //Users table name
    var $user_column = 'Number';     //USERNAME column (value MUST be valid email)
    var $pass_column = 'Password';      //PASSWORD column
    //encryption
    var $encrypt = true;       //set to true to use md5 encryption for the password
 
    //connect to database
    function dbconnect(){
        require_once('controllers/ConnectionManager.php');
        $newDb = new ConManagerMain();
        $newDb->mytb='grievance';
        $newDb->getConnection();
        return $newDb->db;
    }

    //login function
    function login($username, $password){
        //conect to DB
        $this->dbconnect();
        //make sure table name is set
        if($this->user_table == ""){
            $this->user_table = $table;
        }
        //check if encryption is used
        if($this->encrypt == true){
            $password = md5($password);
        }
        //execute login via qry function that prevents MySQL injections
        $result = $this->qry("SELECT * FROM ".$this->user_table." WHERE ".$this->user_column."='?' AND ".$this->pass_column." = '?' AND flag=1;", $username, $password);
        $row=$result->fetch_array();
        if($row != "Error"){
                if($row[$this->user_column] !="" && $row[$this->pass_column] !=""){
                $_SESSION['loggedin'] = $row[$this->pass_column];
                $_SESSION['Number'] = $row[Number];
                $_SESSION['Cluster'] = $row[Cluster];
                 $_SESSION['userlevel'] = $row[userlevel];
                
                $_SESSION['DesignationName'] = $row[DesignationName];
                $_SESSION['Department'] = $row[Department];
                $_SESSION['Line'] = $row[Line];
                $_SESSION['section'] = $row[section];
                $_SESSION['d_i'] = $row[d_i];
                $_SESSION['Company'] = $row[Company];
                $_SESSION['grade'] = $row[grade];
                $_SESSION['Location'] = $row[Location];
                $_SESSION['DateOfApp'] = $row[DateOfApp];
                $_SESSION['DateResigned'] = $row[DateResigned];
                $_SESSION['tc_no'] = $row[tc_no];
                $_SESSION['Gender'] = $row[Gender];
                $_SESSION['Name'] = $row[Name];
                $_SESSION['MobileNo'] = $row[MobileNo];
                $_SESSION['KnownName'] = $row[KnownName];
                $_SESSION['EmailAddress'] = $row[EmailAddress];
                $_SESSION['location_id'] = $row[location_id];
                $_SESSION['section_id'] = $row[section_id];
                return true;
            }else{
                session_destroy();
                return false;
            }
        }else{
            return false;
        }
    }

    //prevent injection
    function qry($query) {
      $data=$this->dbconnect();
      $args  = func_get_args();
      $query = array_shift($args);
      $query = str_replace("?", "%s", $query);
      array_unshift($args,$query);
      $query = call_user_func_array('sprintf',$args);
      $result = $data->query($query);
      return $result;
    }

    //logout function
  
    function logout()
    {
        session_destroy();
        return;
    }

    //check if loggedin
    function logincheck($logincode)
    {
        $result = $this->qry("SELECT * FROM ".$this->user_table." WHERE ".$this->pass_column." = '?';" , $logincode);
        $rownum = $result->num_rows;
            
        if($rownum > 0)
            {
                return true;
            }
            
            else               
               
             {
                return false;
             }
    }
}
?>