<?php
include_once '../Config/Database.php';

class User{
    private $id;
    private $name;
    private $email;
    private $db;
    public function __construct(){
        $this->db = (new Database())->getConnection();
    }

    public function setUserDta($id, $name, $email){
        $this->id = $id;
        $this->name =  $name;
        $this->email = $email;
    }

    public function getName(){
        return $this->name;
    }

    public function getEmail(){
        return $this->email;
    }
    
    public function getAllUsers(){
        $sql = "select * from users";
        return $this->db->query($sql);
    }
}
?>