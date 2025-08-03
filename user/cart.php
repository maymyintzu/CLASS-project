<?php
session_start();
include "../Admin/dbcon.php";
    include "nav.php";


//     if(!isset($_SESSION['login'])){
//      exit;
//     }else if(isset($_SESSION['login'])){
//      $cus_id =$_SESSION['uid'];
//  }

$cus_id = 11;
 if(isset($_POST['save'])){
      date_default_timezone_set('asia/yangon');
      $order_date = date("Y-m-d h:i:s");
      $total = $_POST['total'];

      $sql1 = "INSERT into orders (ORDER_DATE,TOTAL_AMOUNT, CUS_ID) values ('$order_date', '$total', '$cus_id')";
      mysqli_query($conn, $sql1);

      $order_id = mysqli_insert_id($conn);

      $pro_id = $_POST['pro_id'];
      $qty = $_POST['qty'];
      $amount = $_POST['amount'];

      for ($i=0; $i < count($pro_id); $i++) { 
        $sql2 = "INSERT into ORDER_DETAILS (QTY,PRODUCT_AMOUNT,ORDER_ID,PRODUCT_NAME) 
                  values ('$qty[$i]','$amount[$i]','$order_id', '$pro_id[$i]' )";
        mysqli_query($conn, $sql2) ;

      // --- balance
      $find_bal = "SELECT * FROM balance WHERE pro_id = '$pro_id[$i]' ORDER BY bl_id DESC LIMIT 1";
      $balance_found = mysqli_query($conn, $find_bal);

      if ($balance_found) {
          $balance_data = mysqli_fetch_assoc($balance_found);
          $balance = $balance_data['BALANCE'];

          $latest_balance = $balance - $qty[$i];

          $update_balance = "INSERT INTO balance (bl_date, income_qty, balance, pro_id, safe_qty) 
                              VALUES ('$order_date', '0', '$latest_balance', '$pro_id[$i]', '$qty[$i]')";
          mysqli_query($conn, $update_balance);
      } else {
          echo "<script>alert('Balance not found for product ID: $pro_id[$i]');</script>";
      }
        
      }

      echo ("<script>
        function done(){
          localStorage.clear();
        }
        done();
        alert('Order Done');

      </script>");      
    }

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SportCart</title>
    <link rel="stylesheet" href="Sport.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  </head>
  <style>
body,.navbar{
  background-color: #FFF2D9;
}


.navbar-brand,#shop-pet,#pet-product h3,#service h1,#review h1{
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
.dropdown-menu{
  border-color: #EE9643;
  box-shadow: 5px 3px gray;
}
.dropdown-menu .dropdown-item:hover{
  background-color: #EE9643;
}
  </style>

  
  <body onload="loadData()">
  <div class="container my-5">
    
    <h1 class="mb-4 text-center">Shopping Cart</h1>
    <form action="" method="post">
    <table class="table table-bordered">
      <thead class="table-dark">
        <tr>
          <th scope="col">Product</th>
          <th scope="col">Price</th>
          <th scope="col">Quantity</th>
          <th scope="col">Total</th>
          <th scope="col">Action</th>
        </tr>
      </thead>

      <tbody id="cart-items">
        <!-- Example Product Row -->
        
        <!-- Add more products dynamically here -->
      </tbody>
    </table>

    <div class="text-end">
      <h4>Total Amount: $<input type="text" name="total" style="border: none; outline: none;" id="total_all" value=""></h4>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
          Check Order
      </button>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-body">
          <h3 class="text-center my-3">Order Detail</h3>
          <h5 class="my-5">Total Amount: $<span id="check_total"></span></h5>
          <input class="btn btn-outline-primary" type="submit" name="save" value="Order Now">
        </div>
      </div>
    </div>
  </div>
  </form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    function loadData() {      
          let tbody = document.querySelector('tbody');
          tbody.innerHTML = ``;
          let total_all = 0;

          if (cart.length === 0) {
            tbody.innerHTML = `
              <h3 class="text-center my-5">Empty cart...</h3>
            `;
          } else {
            cart.forEach(item => {
              const total_each = item.pro_price * item.pro_qty; 
              total_all += total_each; 

              tbody.innerHTML += `
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="../img/${item.pro_img}" class="img-thumbnail me-3" style="width: 100px;" alt="Product Image">
                      <span>${item.pro_name}</span>
                      <input type="hidden" value="${item.pro_id}" name="pro_id[]" id="pro_id">
                    </div>
                  </td>
                  <td>$${item.pro_price}</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <button onclick="changeQty('decrease', '${item.pro_id}')" class="btn btn-sm btn-outline-secondary decrement">-</button>
                      <input name="qty[]" type="text" class="form-control text-center mx-2 qty-input" style="width: 60px;" value="${item.pro_qty}">
                      <button onclick="changeQty('increase', '${item.pro_id}')" class="btn btn-sm btn-outline-secondary increment">+</button>
                    </div>
                  </td>
                  <td class="item-total">$<input name="amount[]" class="total-each" type="number" readonly style="border: none; outline: none;" value="${total_each.toFixed(2)}"></td>
                  <td>
                    <button onclick="removeItem('${item.pro_id}')" class="btn btn-danger btn-sm remove">Remove</button>
                  </td>
                </tr>
              `;
            });

            document.querySelector('#total_all').value = total_all.toFixed(2);
            document.querySelector('#check_total').textContent = total_all.toFixed(2);
          }
        }

        function changeQty(status, id) {
          const index = cart.findIndex(item => item.pro_id == id);

          if (index !== -1) {
            if (status === 'decrease') {
              cart[index].pro_qty -= 1;
            } else if (status === 'increase') {
              cart[index].pro_qty += 1;
            }

            if (cart[index].pro_qty <= 0) {
              cart.splice(index, 1);
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            loadData(); 
          }
        }


        function removeItem(id) {
          const index = cart.findIndex(item => item.pro_id == id);
          cart.splice(index, 1);
          localStorage.setItem('cart', JSON.stringify(cart));
          loadData(); 
        }

        // Load data on page load
        document.addEventListener('DOMContentLoaded', loadData);

      

</script>

<?php 
    include('footer.php');
?>
</body>
</html>