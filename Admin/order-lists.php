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
  <body>

    <div class="container-fluid">
    <div class="row">
      <?php
     include "sidenav.php";
     ?>

      <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="topbar d-flex justify-content-between align-items-center mb-3">
          <i class="fa-regular fa-circle-left fa-xl" style="color: #ee9643;"></i>
          <h2 class="m-0"> Order Lists</h2>
          <span></span>
        </div>
  
  <div class="table-responsive ">
    <table class="table table-bordered table-striped mt-3">
      <thead>
        <tr>
          <th>No</th>
          <th>Order Id</th>
          <th>Customer Name</th>
          <th> E-mail</th>
          <th> Address</th>
          <th>Phone No</th>
          <th>Product Name</th>
          <th>Pet Name</th>
          <th>Service</th>
          <th>Order Date</th>
          <th>Qty</th>
          <th>Amount</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>001</td>
          <td>Chris</td>
          <td>chris@gamil.com</td>
          <td>Yangon</td>
          <td>09-*****</td>
          <td>Ringo</td>
          <td></td>
          <td></td>
          <td>12/7/2025</td>
          <td>1</td>
          <td>20$</td>
           <td><a href="#" type="submit" class="btn btn-outline-success ">Edit</a>
               <a href="#" type="submit" class="btn btn-outline-danger">Delete</a>
              </td>
        </tr>
        <tr>
           <td>2</td>
          <td>002</td>
          <td>Sara</td>
          <td>sara@gamil.com</td>
          <td>Yangon</td>
          <td>09-*****</td>
          <td></td>
          <td>Fi Fi</td>
          <td>Care</td>
          <td>15/7/2025</td>
          <td>1</td>
          <td>75$</td>
           <td><a href="#" type="submit" class="btn btn-outline-success ">Edit</a>
               <a href="#" type="submit" class="btn btn-outline-danger">Delete</a>
              </td>
        </tr>
        <tr>
          <td>3</td>
          <td>003</td>
          <td>Sara</td>
          <td>sara@gamil.com</td>
          <td>Yangon</td>
          <td>09-*****</td>
          <td></td>
          <td>Brown</td>
          <td>Dental</td>
          <td>19/7/2025</td>
          <td>1</td>
          <td>20$</td>
           <td><a href="#" type="submit" class="btn btn-outline-success ">Edit</a>
               <a href="#" type="submit" class="btn btn-outline-danger">Delete</a>
              </td>
        </tr>
      </tbody>
    </table>
  </div>         
</main>

  </div>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>