<?php
class ConManagerMain 
{
    public $mytb ='grievance';
    public $pass ='rootsql';
    public $host ='192.168.150.80';
    public $db;
    
    public function getConnection() {
    $this->db = new mysqli($this->host,'root',$this->pass,$this->mytb);
    }
    public function fall($result) {
    $array = array();
     while($row = $result->fetch_assoc())
     {
    $array[] = $row;
     }
     return $array;
    }
    public function fall_er($result) {
    $array = array();
     while($row = $result->fetch_assoc())
     {
    $row = array_map('utf8_encode', $row);     
    $array[] = $row;
     }
     return $array;
    }

}

?>
 