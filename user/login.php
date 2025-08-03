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
form span{
    color: red;
}
</style>
<?php
include "../Admin/dbcon.php";
 if(isset($_POST['login'])){
        $name =$_POST['uname'];
        $email =$_POST['uemail'];
        $pass = $_POST['upass'];
        $role = $_POST['urole'];
        $sql ="SELECT * FROM CUSTOMER WHERE CUS_NAME='$name' and  CUS_EMAIL='$email' AND CUS_PASSWORD='$pass' AND ROLE='$role'";
        $result =mysqli_query($conn,$sql);
        if(mysqli_num_rows($result)>0){
            $data = mysqli_fetch_assoc($result);
            if($name == $data ['CUS_NAME'] and $pass == $data['CUS_PASSWORD'] and $role == "user"){
                $_SESSION['uid']=$data['CUS_ID'];
                $_SESSION['login']= true;
                header ("location:index.php");

            }else if($name==$data['CUS_NAME'] and $pass == $data['CUS_PASSWORD'] and $role == "Admin"){
                $_SESSION['admin']= true;
                 header ("location:../Admin/dashbook.php");
            
            }else {
                    echo("<script> alert('Can't  find your account');</script>");

            }
        }else{
                     echo("<script> alert('Can't  find your account');</script>");
           
        }  
     }
     ob_end_flush();
  
?>
  <body>
    <?php
   include "nav.php";
   ?>
<div class="container">
     <form action="" method="post">
       <div class="text-center mb-4">
      <h2><i class="fa-solid fa-paw"></i> Petty Paw</h2>
      <h4>Login Account</h4>
    </div>
     <div class="mb-3">
        <label for="inputtext " class="form-label">Name:</label>
        <input type="text" name="uname" id="" class="form-control"  placeholder="Enter Your Name">
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">E_mail:</label>
      <input type="email" id="email" name="uemail" class="form-control" placeholder="Enter E_mail" >
    </div>
    <div class="mb-3">
      <label for="password1" class="form-label">Password</label>
      <input type="password" id="password1" name="upass" class="form-control" placeholder="Enter Password" >
    </div>
     <select name="urole" class="form-select mb-4" aria-label="Default select example">
        <option selected value="user">User</option>
        <option value="Admin">Admin</option>
     </select>
      <b>Forget Your Password?</b>
      <button type="submit" name="login" class="btn btn-outline-warning w-100 mt-4 mb-4">Login</button>
      <p>Don't You have an account <a href="register.php">Sign Up</a>here</p>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>