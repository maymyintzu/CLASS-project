<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  </head>
  <style>
@import url('https://fonts.googleapis.com/css2?family=Kavoon&display=swap');

body {
 background-color: #EE9643;
}
.navbar{
  background-color: #FFF2D9;
}
.navbar-brand {
    font-family: "Kavoon", serif;
}
.nav-item{
   font-family: "Open Sans", sans-serif;
   padding-left: 20px;
}
.nav-link:hover{
  color: #EE9643;
}
.nav-item .btn1{
  border-radius: 20px;
  border-color: #EE9643;
  color: #EE9643;
  padding-left: 20px;
  padding-right: 20px;
    
}
.nav-item .btn2{
  padding-left: 20px;
  padding-right: 20px;
  margin-right: 0px;
  background-color: #EE9643;
  border-style: none;
  color: white;
   border-radius: 20px;
    
}
.nav-item .btn1:hover,.nav-item .btn2:hover{
  box-shadow: 5px 5px gray;
}
nav .dropdown-menu{
  border-color: #EE9643;
  box-shadow: 5px 3px gray;
}
 nav .dropdown-menu .dropdown-item:hover{
  background-color: #EE9643;
}
form {
  margin: 30px auto;
  max-width: 600px;
  padding: 30px;
  background-color: white;
  border-radius: 10px;
  box-shadow: 5px 10px rgba(40, 39, 39, 0.1);
}
form h2{
    font-family: "Kavoon", serif;
    color: #EE9643;

}
form .btn:hover{

    background-color: #EE9643;
}


</style>

  <body>
   <?php
   include "nav.php";
include "../Admin/dbcon.php";
if(isset($_POST['signup'])){
    $name =$_POST['uname'];
    $email = $_POST['uemail'];
    $pass = $_POST['upass'];
    $phno = $_POST['uphno'];
    $address = $_POST['uaddress'];
    $role = "user";

    $sql ="INSERT INTO CUSTOMER (CUS_NAME,CUS_EMAIL,CUS_PASSWORD,ROLE,CUS_PHNO,CUS_ADDRESS)
    VALUES('$name','$email','$pass','$role','$phno','$address')";
    mysqli_query ($conn,$sql);
    echo "<script> alert('Account register completed');</script>";

   }

   ?>
<div class="container">
   <form action="" method="post">
    <div class="text-center mb-4">
      <h2><i class="fa-solid fa-paw"></i> Petty Paw</h2>
      <h4>Register Here</h4>
    </div>
     <div class="mb-3">
        <label for="inputtext " class="form-label">Name:</label>
        <input type="text" name="uname" id="" class="form-control"  placeholder="Enter Your Name">
    </div>
    <div class="mb-3">
        <label for="inputemail " class="form-label">Email:</label>
        <input type="email" name="uemail" id="" class="form-control"  placeholder="Enter Your Email">
    </div>
    <div class="mb-3">
      <label for="password1" class="form-label">Password</label>
      <input type="password" id="password1" class="form-control" aria-describedby="passwordHelp1">
      <div id="passwordHelp1" class="form-text">
        Your password must be 8–20 characters long, contain letters and numbers, and must not contain spaces, special characters, or emoji.
      </div>
    </div>

    <div class="mb-3">
      <label for="password2" class="form-label">Confirm Password</label>
      <input type="password" name="upass" id="password2" class="form-control" aria-describedby="passwordHelp2">
      <div id="passwordHelp2" class="form-text">
        Please re-enter your password.
      </div>
    </div>
    <div class="mb-3">
        <label for="inputtext " class="form-label">Phone No:</label>
        <input type="text" name="uphno" id="" class="form-control"  placeholder="Enter Your Phone No">
    </div>
    <div class="mb-3">
        <label for="inputtext " class="form-label">Address:</label>
        <input type="text" name="uaddress" id="" class="form-control"  placeholder="Enter Your Address">
    </div>

    <button type="submit" name="signup" class="btn btn-outline-warning w-100">Register</button>
  </form>
</div>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>



