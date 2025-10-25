<?php
session_start();
if(isset($_POST['submit'])){
	$_SESSION['meterid']=$_POST['meterID'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="login.css">
  <title>Login | Register</title>
</head> 
<body> 
 
	<div class="container ">

    <!-- Sign Up form -->  
    <div class="container-form signUp">
      <form  class="form" action="register.inc.php" method="post" id="register">
        <h2 class="title">Create an account</h2> 
        <input type="text" class="input" name="name" placeholder="Enter Your Name" required>
        <input type="text" class="input" name="email" placeholder="Enter Your Email" required>
        <input type="text" class="input" name="meterID" placeholder="MeterID" required>
        <input type="text" class="input" name="mobile" placeholder="Mobile number" required>
        <input type="text" class="input" name="address" placeholder="Address" required>
        <input type="password" class="input" name="password" placeholder="Password" required>
        <input type="password" class="input" name="cpassword" placeholder="Confirm Password" required>
        <div class="form-group">
		        <input type="checkbox" name="agree"/>By Clicking the check box, you agree to our<br>
            <a href="privacy-policy.php">Policy Privacy</a>
      </div>
        <button type="submit" name="submit" class="btn">Register</button>
      </form>
    </div>

     <div class="container-form signIn">
      <form  class="form" action="login.inc.php" method="post" id="login">
        <h2 class="title">Login</h2> 
        <input type="text" class="input" name="meterID" placeholder="MeterID" required>
        <input type="email" class="input" name="email" placeholder="Email" >
        <input type="password" class="input" name="Password" placeholder="Password" required>
        <a href="#" class="link">Forgot your Password?</a>
        <button type="submit" name="submit" class="btn">Login</button>
      </form>
    </div>


    <!-- overlay -->
    <div class="container-overlay">
      <div class="overlay">
        <div class="overlay-panel overlay-left">
            <button class="btn" id="signIn">Login</button>
        </div>
        <div class="overlay-panel overlay-right">
          <button class="btn" id="signUp">Register</button>
        </div>
      </div>
    </div>

  </div>
  
  <script src="login.js"></script>
</body>
</html>