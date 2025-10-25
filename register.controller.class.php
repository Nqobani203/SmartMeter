<?php
//manipulating data
class RegisterController extends Register{
    private $name;
    private $email;
    private $address;
    private $password;
    private $cpassword;
    private $meterID;
    private $mobile;

    public function __construct($name, $email, $address, $password, $cpassword, $meterID, $mobile){
        $this->name = $name;
        $this->email = $email;
        $this->address = $address;
        $this->password = $password;
        $this->cpassword = $cpassword;
        $this->meterID = $meterID;
        $this->mobile = $mobile;
    }
    public function registerUser(){
       /* if($this->emptyInput()==false){
            header("Location:login.php?error=emptyinput");
            exit();
        }

        if($this->invalidEmail()==false){
            header("Location:login.php?error=invalidemail");
            exit();
        }
        if($this->pwdMatch()==false){
            header("Location:../login.php?error=passworddontmatch");
            exit();
        }
        if($this->checkOwnerExist()==false){
            header("Location:login.php?error=ownerExists");
            exit();
        }
        if($this->checkMeterExist()==false){
            header("Location:../login.php?error=devicenotfound");
            exit();
        }*/

        //$this->setUser($this->name, $this->address, $this->meterID,  $this->email, $this->password, $this->mobile);
       // protected function setUser($name, $email, $meterID, $adress, $password,$mobile){
        $this->setUser($this->name, $this->email, $this->meterID, $this->address, $this->password, $this->mobile);


        //
    }
                                        //error handling
   /* private function emptyInput(){
        $result = false;
        if(empty($this->mobile || $this->name || $this->email || $this->address || $this->password || $this->cpassword || $this->meterID)){
            $result = false;
        }
        else $result = true;
        return $result;
    }
                                 //validation of email
    private function invalidEmail(){
        $result = false;
        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
            $result = false;
        }
        else $result = true;
        return $result;
    }
                                     //match password
    private function pwdMatch(){
        $result = false;
        if($this->password !== $this->cpassword){
            $result = false;
        }
        else $result = true;
        return $result;
    }

    private function checkOwnerExist(){
        $result = false;
        if(!$this->checkOwner($this->meterID)){
            $result = false;
        }
        else $result = true;
        return $result;
    }

    private function checkMeterExist(){
        $result = false;
        if(!$this->checkMeter($this->meterID)){
            $result = false;
        }
        else $result = true;
        return $result;
    }*/

}