<?php
class Database{
    public function connect(){
        $db = new mysqli('localhost', 'root', '', 'iot');
        if($db->connect_error){
            die("Connection failed: " . $db->connect_error);
        }
        $db->set_charset("utf8");
        return $db;
    }
}
?>