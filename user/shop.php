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

body,.navbar{
  background-color: #FFF2D9;
}
#sell-era ,#best-seller,#special-item {
  min-height: 100vh;
  padding-top: 60px;
  padding-bottom: 60px;
}
#category {
    padding-top: 60px;
  padding-bottom: 60px;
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
#sell-era .title{
    display: flex;
    justify-content: space-between;
}
#sell-era .text{
    text-align: center;
    padding-top: 40px;
    flex-wrap: wrap;
}

#sell-era img{
    position: absolute;
    z-index: -1;
    width: 80%;
    height: 80vh;
    top: 30vh;
    left: 10%;
    right: 10%;
    border-radius: 20px;
}

#sell-era .btn{
    background-color: black;
    color: #EE9643;
    border-radius: 20px;
    margin-top: 200px;
}
#category .btns{
    margin-bottom: 20px;
}
#category .btn1,.btn2,.btn3{
    background-color: #EE9643;
    border-radius: 20px;
    padding-left: 20px;
    padding-right: 20px;
    border-style: none;
    box-shadow:  5px 3px gray;
}
#category .btn4{
    background-color: black;
    color: #EE9643;
    border-radius: 20px;
    padding-left: 20px;
    padding-right: 20px;
    border-style: none;
    box-shadow: 5px 3px gray;
    flex-wrap: wrap;

}
#category .dropdown-menu{
  border-color: #EE9643;
  box-shadow: 5px 3px gray;
}
 #category .dropdown-menu .dropdown-item:hover{
  background-color: #EE9643;
}
#best-seller .card{
  background-color: rgb(202, 199, 199);
  margin-top: 50px;
  border-radius: 20px;
  box-shadow: 5px 5px  rgb(134, 134, 134) ;
}
#best-seller .card-body a{
  color: #EE9643;
}
#best-seller .card-img-top{
  padding: 40px;
}
#best-seller .card:hover {
  transform: scale(1.02);
  transition: 0.3s ease;
  
}
#best-seller .title{
    display: flex;
    justify-content: space-between;
}
#special-item  .card{
  background-color: rgb(202, 199, 199);
  margin-top: 50px;
  border-radius: 20px;
  box-shadow: 5px 5px  rgb(134, 134, 134) ;
}
#special-item .card-img-top{
  padding: 40px;
}
#special-item .card:hover {
  transform: scale(1.02);
  transition: 0.3s ease;
  
}
#special-item .more-btn{
  display: flex;
  justify-content: end;
}
#special-item .more-btn button{
  background-color: aqua;
    border-style: none;
   margin-right: 20px;
}

footer{
  width: 100%;
  min-height: 50vh;  
  background-color: #746C5E;
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  text-align: center;
}
.paw li,.polices li,.contact-us li,.findus li{
 list-style: none;
 padding: 10px;
}
.paw .name{
      font-family: "Kavoon", serif;
      font-size: larger;
      padding-top: 30px;

}
.polices ul,.contact-us ul,.findus ul{
 padding-top: 30px;
}
</style>
  <body>
     <?php
   include "../Admin/dbcon.php";
   include "nav.php";
   ?>

<section id="sell-era">
    <div class="container-fluid">
        <div class="row">
            <div class="title">
                 <h3>Special Offers</h3>
            </div>
            <div class="text">
                <img src="../img/dog.jpg" alt="">
                <h2>Today Dog Food Best Offer</h2>
                <b>30% off</b><br>
                <b>Today 12:00PM to 5:00PM</b><br>
                <button type="button" class="btn">Order Now</button>
            </div>
        </div>
    </div>
</section>

<section id="category">
    <div class="container-fluid">
        <div class="row justify-content-center">
         <div class="category-buttons mb-3 text-center">
  <button class="btn btn-dark category-btn" data-category="all">All  </button>
<button class="btn btn-outline-dark category-btn" data-category="food">
    <img src="../img/icons8-pet-food-30.png" alt=""> Food</button>
</button>
  <button class="btn btn-outline-dark category-btn" data-category="toys">
    <img src="../img/icons8-dog-bone-30.png" alt=""> Toys </button>
  </button>
  <button class="btn btn-outline-dark category-btn" data-category="accessories">    
     <img src="../img/icons8-pet-accessories-30.png" alt=""> Accessories</button>
</button>
</div>

     </div>
 </div>
</section>

<section id="best-seller">
    <div class="container-fluid">
        <div class="row">
            <div class="title">
                <h3>Best Seller Items</h3>
            </div>
            <?php
            $sql="SELECT * FROM PRODUCT  LIMIT 4;";
            $res=mysqli_query($conn,$sql);
            while($data=mysqli_fetch_assoc($res)){
            ?>
     

<?php
$catMap = [1 => 'accessories', 2 => 'food', 3 => 'toys'];
$categoryName = isset($catMap[$data['PRODUCT_CAT']]) ? $catMap[$data['PRODUCT_CAT']] : 'unknown';
?>
<div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4 product_card" data-category="<?= $categoryName ?>">
  <div class="card">
    <img src="../img/<?php echo $data['PRODUCT_IMG'] ?>" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title"><?php echo $data['PRODUCT_NAME'] ?></h5>
      <p class="card-text"><?php echo $data['PRODUCT_DET'] ?></p><br>
      <div class="row">
        <div class="col-lg-9"><b><?php echo $data['PRODUCT_PRICE'] ?>$</b></div>
            <div class="col-lg-3"><button onclick="addCart('<?php echo $data['PRODUCT_ID'] ?>','<?php echo $data['PRODUCT_NAME'] ?>','<?php echo $data['PRODUCT_IMG'] ?>','<?php echo $data['PRODUCT_PRICE'] ?>' )"><i class="fa-solid fa-cart-shopping"></i></button></div> 
      </div>
    </div>
  </div>
</div>
<?php } ?>

        </div>
  </div>
</section>

<section id="special-item">
    <div class="container-fluid">
        <div class="row">
            <h3>Special For U</h3>

    <?php
            $sql="SELECT * FROM PRODUCT  LIMIT 8;";
            $res=mysqli_query($conn,$sql);
            while($data=mysqli_fetch_assoc($res)){
            ?>
     
<?php
$catMap = [1 => 'accessories', 2 => 'food', 3 => 'toys'];
$categoryName = isset($catMap[$data['PRODUCT_CAT']]) ? $catMap[$data['PRODUCT_CAT']] : 'unknown';
?>
<div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4 product_card special-card" data-category="<?= $categoryName ?>">
  <div class="card">
    <img src="../img/<?php echo $data['PRODUCT_IMG'] ?>" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title"><?php echo $data['PRODUCT_NAME'] ?></h5>
      <p class="card-text"><?php echo $data['PRODUCT_DET'] ?></p><br>
      <div class="row">
        <div class="col-lg-9"><b><?php echo $data['PRODUCT_PRICE'] ?>$</b></div>
            <div class="col-lg-3"><button onclick="addCart('<?php echo $data['PRODUCT_ID'] ?>','<?php echo $data['PRODUCT_NAME'] ?>','<?php echo $data['PRODUCT_IMG'] ?>','<?php echo $data['PRODUCT_PRICE'] ?>' )"><i class="fa-solid fa-cart-shopping"></i></button></div> 
      </div>
    </div>
  </div>
</div>

           <?php } ?>
 <div class="more-btn">
    <button type="button">More  >>></button>
  </div>

    </div>
    </div>
</section>

<?php
include "footer.php";
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('.category-btn');
    const moreButton = document.querySelector('.more-btn button');

    const specialCards = document.querySelectorAll('.special-card');
    let visibleSpecialCount = 4;
    let currentFilter = 'all';

    function updateSpecialCards() {
      let shown = 0;
      specialCards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        const match = currentFilter === 'all' || cardCategory === currentFilter;

        if (match && shown < visibleSpecialCount) {
          card.style.display = 'block';
          shown++;
        } else {
          card.style.display = 'none';
        }
      });

      const totalMatch = Array.from(specialCards).filter(card => {
        const cat = card.getAttribute('data-category');
        return currentFilter === 'all' || cat === currentFilter;
      }).length;

      moreButton.style.display = (visibleSpecialCount < totalMatch) ? 'inline-block' : 'none';
    }

    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        filterButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentFilter = btn.getAttribute('data-category');
        visibleSpecialCount = 4;
        updateSpecialCards();
      });
    });

    moreButton.addEventListener('click', () => {
      visibleSpecialCount += 4;
      updateSpecialCards();
    });

    updateSpecialCards(); // initial load
  });
  function addCart (pro_id,pro_name,pro_img,pro_price){
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  let existingProduct =cart.find (item=>item.pro_id=== pro_id);
  if(existingProduct){
    existingProduct.pro_qty +=1;
  }else {
    cart.push({
      pro_id:pro_id,
      pro_name:pro_name,
      pro_price : pro_price,
      pro_img : pro_img,
      pro_qty :1
    })
  }
  localStorage.setItem('cart',JSON.stringify(cart))
  alert (pro_name + ' is added to cart');
  
}
</script>

</body>
</html>