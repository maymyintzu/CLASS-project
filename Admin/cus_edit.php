<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> product</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <style>
     body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #FFF2D9;
    }
    .sidebar {
      min-height: 100vh;
      background-color: #746C5E;
      padding-top: 20px;
    }

    .sidebar a {
      color: #fff;
      display: block;
      padding: 12px 20px;
      text-decoration: none;
    }

    .sidebar a:hover {
      background-color: #EE9643;
      color: #fff;
    }
    .topbar {
      background-color: #746C5E;
      padding: 15px;
      color: white;
    }
    h4 {
      font-family: 'Kavoon', serif;
      color: #746C5E;
      margin-bottom: 20px;
    }
    form  {
      max-width: 600px;
      background: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 0 12px rgb(0 0 0 / 0.1);
    }
    .table th{
      background-color: #EE9643;
    }
    
    button.btn-primary {
      background-color: #EE9643;
      border: none;
      border-radius: 20px;
      padding: 10px 30px;
      font-weight: 600;
    }
    button.btn-primary:hover {
      background-color: #d87c18;
    }
     @media (max-width: 768px) {
      .sidebar {
        display: none;
      }
      
    }
  </style>
  <?php
 include "dbcon.php";
 if (isset($_GET['id'])){
  $id=$_GET['id'];
 }

 if(isset($_POST['save'])){
  $name = $_POST['cus_name'];
  $pass = $_POST['cus_pw'];
  $email = $_POST['cus_email'];
  $add = $_POST['cus_address'];
  $ph = $_POST ['cus_ph'];

  $sql= "UPDATE CUSTOMER SET CUS_NAME='$name', CUS_PASSWORD='$pass', CUS_EMAIL='$email',CUS_ADDRESS='$add',CUS_PHNO='$ph' WHERE CUS_ID='$id'";
  mysqli_query($conn,$sql);
  header("Location: customer.php");


 }

  ?>
  <body>

    <div class="container-fluid">
    <div class="row">
       <?php
     include "sidenav.php";
     ?>

      <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="topbar d-flex justify-content-between align-items-center mb-3">
          <i class="fa-regular fa-circle-left fa-xl" style="color: #ee9643;"></i>
          <h2 class="m-0"> Customer Lists</h2>
          <span></span>
         </div>

         <?php
            $sql = "SELECT * FROM CUSTOMER WHERE CUS_ID='$id';";
            $res = mysqli_query($conn,$sql);
            while($row=mysqli_fetch_assoc($res)){

          ?>
        
    <form action=""  method="post">

    <div class="mb-3">
      <label for="CusName" class="form-label">Customer Name</label>
      <input type="text" class="form-control" value="<?php echo $row['CUS_NAME']  ?> "  id="CusName" placeholder=" Enter Name" name="cus_name" required />
    </div>

   <div class="mb-3">
      <label for="Password" class="form-label"> Password</label>
      <input type="password" class="form-control" value="<?php echo $row['CUS_PASSWORD']  ?> "  id="CusPassword" placeholder="Enter  password" name="cus_pw" />
    </div>
    
    <div class="mb-3">
      <label for="Email" class="form-label">Email</label>
      <input type="email" class="form-control"value="<?php echo $row['CUS_EMAIL']  ?> "  id="Email" placeholder="customer@pettypaw.com" name="cus_email" required />
    </div>   

   <div class="mb-3">
      <label for="Address" class="form-label">Address</label>
      <input type="text" class="form-control" value="<?php echo $row['CUS_ADDRESS']  ?> "  id="Address" placeholder=" Enter Address" name="cus_address" required />
    </div>

    <div class="mb-3">
      <label for="productName" class="form-label"> Phone number</label>
      <input type="text" class="form-control" value="<?php echo $row['CUS_PHNO']  ?> "  id="CusPhone" placeholder=" Enter Phone" name="cus_ph" required />
    </div>

    <button type="submit" class="btn btn-primary" name="save">Save</button>

  </form>
 <?php }  ?>
  
  </div>         
</main>

  </div>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>