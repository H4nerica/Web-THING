<?php
include_once '../Classes/User.php';

class Guest extends User {
    public function getName(){
        return "Guest".parent::getName();
    }

    public function getEmail(){
        return "Guest Email".parent::getEmail();
    }
}

?>
