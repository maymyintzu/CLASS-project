<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pet Shop Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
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

    .dashboard-card {
      background-color: #EE9643;
      color: white;
      border-radius: 10px;
      box-shadow: 5px 3px gray;
    }

    .table th {
      background-color: #EE9643;
      color: white;
    }

    .topbar {
      background-color: #746C5E;
      padding: 15px;
      color: white;
    }

    .total {
      border-radius: 20px;
      background-color: #c7c6c6;
    }

    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }
    }
  </style>
</head>
<body>

  <div class="container-fluid">
    <div class="row">
       <?php
     include "sidenav.php";
     ?>
      <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="topbar d-flex justify-content-between align-items-center">
          <i class="fa-regular fa-circle-left fa-xl" style="color: #ee9643;"></i>
          <h2 class="m-0">Overview Content</h2>
          <span></span>
        </div>

        <div class="row mt-4 g-4">
          <div class="col-md-4">
            <div class="dashboard-card p-4">
              <h5>Total Products</h5>
              <p class="fs-4">120</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="dashboard-card p-4">
              <h5>Total Sales</h5>
              <p class="fs-4">$5,400</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="dashboard-card p-4">
              <h5>Customers</h5>
              <p class="fs-4">350</p>
            </div>
          </div>
        </div>

        <div class="row mt-5 g-4">
          <div class="col-md-8">
            <h4>Booking Lists</h4>
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Customer</th>
                  <th>Pet</th>
                  <th>Service</th>
                  <th>Amount</th>
                </tr>
              </thead>
              <tbody>
                <tr><td>#001</td><td>Chris</td><td>Minnie</td><td>Vaccination</td><td>$150</td></tr>
                <tr><td>#002</td><td>Chris</td><td>Minnie</td><td>Care</td><td>$150</td></tr>
                <tr><td>#003</td><td>Jhon</td><td>Brown</td><td>Dental</td><td>$150</td></tr>
                <tr><td>#004</td><td>Sare</td><td>Minnie</td><td>Vaccination</td><td>$150</td></tr>
              </tbody>
            </table>
          </div>

          <div class="col-md-4">
            <div class="total p-3">
              <div class="d-flex justify-content-between align-items-center">
                <h4>Total Visitor</h4>
                <div class="dropdown">
                  <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">Monthly</button>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Daily</a></li>
                    <li><a class="dropdown-item" href="#">Yearly</a></li>
                  </ul>
                </div>
              </div>
              <div class="d-flex justify-content-between mt-3">
                <h5>22345</h5>
                <button class="btn btn-info">+22%</button>
              </div>
              <div class="progress mt-3" style="height: 30px;">
                <div class="progress-bar bg-success" style="width: 45%"></div>
                <div class="progress-bar bg-danger" style="width: 25%"></div>
              </div>
              <div class="mt-3 d-flex align-items-center">
                <div class="rounded-circle bg-success me-2" style="width: 20px; height: 20px;"></div>
                <span>Website Visitor</span>
              </div>
              <div class="mt-2 d-flex align-items-center">
                <div class="rounded-circle bg-danger me-2" style="width: 20px; height: 20px;"></div>
                <span>Shop Visitor</span>
              </div>
            </div>
          </div>
        </div>

        <div class="mt-5">
          <h4>Recent Orders</h4>
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>#001</td>
                <td>Alice</td>
                <td>Dog Food</td>
                <td>4/5/2025</td>
                <td><span class="badge bg-success">Delivered</span></td>
              </tr>
              <tr>
                <td>#002</td>
                <td>Bob</td>
                <td>Cat Toy</td>
                <td>7/5/2025</td>
                <td><span class="badge bg-warning text-dark">Pending</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
