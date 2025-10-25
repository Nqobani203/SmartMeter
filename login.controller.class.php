<?php

class LoginController extends Login{
    private $meterID;
    private $password;

    public function __construct($password, $meterID){
        $this->password = $password;
        $this->meterID = $meterID;
    }
    public function loginUser(){
        if($this->emptyInput()==false){
            header("Location:login.php?error=emptyinput");
            exit();
        }
        else{
            $this->getUser($this->meterID, $this->password);
        }
    }
    private function emptyInput(){ //handling error
        $result = false;
        if(empty($this->password || $this->meterID)){
            $result = false;
        }
        else{
            $result = true;
            return $result;
        }
    }

}