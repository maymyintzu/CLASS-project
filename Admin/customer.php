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
 if(isset($_POST['save'])){
  $name = $_POST['cus_name'];
  $pass = $_POST['cus_pw'];
  $email = $_POST['cus_email'];
  $add = $_POST['cus_address'];
  $ph = $_POST ['cus_ph'];

  $sql= "INSERT INTO CUSTOMER (CUS_NAME,CUS_PASSWORD,CUS_EMAIL,CUS_ADDRESS,CUS_PHNO) VALUES ('$name','$pass','$email','$add','$ph')";
  mysqli_query($conn,$sql);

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
    <form action=""  method="post">

    <div class="mb-3">
      <label for="CusName" class="form-label">Customer Name</label>
      <input type="text" class="form-control" id="CusName" placeholder=" Enter Name" name="cus_name" required />
    </div>

   <div class="mb-3">
      <label for="Password" class="form-label"> Password</label>
      <input type="password" class="form-control" id="CusPassword" placeholder="Enter  password" name="cus_pw" />
    </div>
    
    <div class="mb-3">
      <label for="Email" class="form-label">Email</label>
      <input type="email" class="form-control" id="Email" placeholder="customer@pettypaw.com" name="cus_email" required />
    </div>   

   <div class="mb-3">
      <label for="Address" class="form-label">Address</label>
      <input type="text" class="form-control" id="Address" placeholder=" Enter Address" name="cus_address" required />
    </div>

    <div class="mb-3">
      <label for="productName" class="form-label"> Phone number</label>
      <input type="text" class="form-control" id="CusPhone" placeholder=" Enter Phone" name="cus_ph" required />
    </div>

    <button type="submit" class="btn btn-primary" name="save">Save</button>

  </form>

  <div class="mb-3 mt-2">
    <label for="Entities" class="form-label"><h5>Show Entities</h5></label>
    <input type="number" class="form-control" style="width: 80px;" id="Entities" placeholder="0" />
  </div>
  <div class="table-responsive ">
    <table class="table table-bordered table-striped mt-3">
      <thead>
        <tr>
          <th>No</th>
          <th>Customer ID</th>
          <th>Name</th>
          <th> Password</th>
          <th> E-mail</th>
          <th> Address</th>
          <th>Phone No</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
           <?php
        $sql ="SELECT * FROM CUSTOMER;";
        $res=mysqli_query($conn,$sql);
        $i=1;
        while ($data = mysqli_fetch_assoc($res)){
         ?>
         <tr>
          <td><?php echo $i++;?></td>
          <td><?php echo $data['CUS_ID'];?></td>
          <td><?php echo $data['CUS_NAME'];?></td>
          <td><?php echo $data['CUS_PASSWORD'];?></td>
          <td><?php echo $data['CUS_EMAIL'];?></td>
          <td><?php echo $data['CUS_ADDRESS'];?></td>
          <td><?php echo $data['CUS_PHNO'];?></td>
          <td><a href="cus_edit.php?id=<?php echo $data['CUS_ID'];?>" type="submit" class="btn btn-outline-success">Edit</a>
               <a href="cus_delete.php?id=<?php echo $data['CUS_ID'];?>" type="submit" class="btn btn-outline-warning">Delete</a></td>
         <?php } ?> 
          </tr>   
      </tbody>
    </table>
  </div>         
</main>

  </div>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const entitiesInput = document.getElementById('Entities');
    const tableBody = document.querySelector('table tbody');
    const rows = tableBody.querySelectorAll('tr');

    function showEntries(count) {
      rows.forEach((row, index) => {
        if (count === 0 || index < count) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }
    showEntries(0);

    entitiesInput.addEventListener('input', () => {
      let val = parseInt(entitiesInput.value);
      if (isNaN(val) || val < 0) val = 0; 
      showEntries(val);
    });
  });
</script>
</html>