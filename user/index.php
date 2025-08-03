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
#information-era,
#shop-pet,
#pet-product,
#service,
#review {
  min-height: 100vh;
  padding-top: 60px;
  padding-bottom: 60px;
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

#information-era h1{
   font-family: "Kavoon", serif;
   padding-top: 30px;
}
#information-era span ,#service span{
  color: #EE9643;
}
#information-era .btn{
  padding-left: 20px;
  padding-right: 20px;
  background-color: #EE9643;
  border-radius: 20px;
  box-shadow: 5px 3px gray;
}
#information-era .cd-img{
  border-top-left-radius: 80px;
  border-bottom-right-radius: 80px;
  width: 100%;
}


#shop-pet img{
  width: 80%;
  height: 50vh;
  margin-top: 30px;
  margin-left: 25px;
  border-radius: 20px;
  box-shadow: 3px 5px rgb(134, 134, 134);
  display: flex;
justify-content: center;
}
#pet-product .btn{
  margin-top: 20px;
  margin-left: 20px;
  border-radius: 20px;
  background-color: #EE9643;
  box-shadow: 5px 3px gray;
  color: white;
}
#pet-product .card{
  background-color: rgb(202, 199, 199);
  margin-top: 50px;
  border-radius: 20px;
  box-shadow: 5px 5px  rgb(134, 134, 134) ;
}
#pet-product .card-body a{
  color: #EE9643;
}
#pet-product .card-img-top{
  padding: 40px;
}
#pet-product .card:hover {
  transform: scale(1.02);
  transition: 0.3s ease;
}

#pet-product .more-btn{
  display: flex;
  justify-content: end;
}
#pet-product .more-btn button{
  background-color: aqua;
    border-style: none;
   margin-right: 20px;
}

#review .box{
  background-color: #EE9643;
  position: absolute;
  z-index: -1;
  width: 80%;
  height: 50vh;
  top: 610vh;
  left :120px;
  border-radius: 20px;
}
#review .box,.arrow1,.arrow2,.middle-content{
  display: flex;
  justify-content:space-between;
  align-items: center;
  padding: 10px;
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
   include "nav.php";
   ?>

<section id="information-era">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-6 col-md-6 col-sm-6">
    <h1>Find A <span class="part">Pet</span> For U</h1><br>
    <p>Pettypaw focus on emphasizing quality products and
execellent customer services.</p>
    <button type="button" class="btn">Find Friend</button>
  </div>
  <div class="col-lg-6 col-md-6 col-sm-6  col-12 mt-3">
    <img class="cd-img" src="../img/cat-dog.jpg" alt="">
  </div>
    </div>
  </div>
</section>

<section id="shop-pet">
  <div class="container-fluid mt-5 mb-5">
    <h3>Shop By Pet</h3>
    <div class="row">
     
        <div class="col-lg-3 col-md-6  ">
          <img src="../img/download (3).jpeg" alt="">
          </div>
          <div class="col-lg-3 col-md-6 ">
             <img src="../img/rabbit (2).jpeg" alt="">
          </div>
         <div class="col-lg-3 col-md-6">
            <img src="../img/cat bg blue.jpeg" alt="">
         </div>
          <div class="col-lg-3 col-md-6 ">
             <img src="../img/dog bg red.jpeg" alt="">
          </div>
    </div>
  </div>
</section>

<section id="pet-product">
  <div class="container-fluid  ">
    <h3>Shop By Product</h3>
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
</div>



   <div class="container-fluid ">
  <div class="row" id="product-container">
    <?php
         include "../Admin/dbcon.php";

    $catMap = [1 => 'accessories', 2 => 'food', 3 => 'toys'];
    $sql = "SELECT * FROM PRODUCT LIMIT 7";
    $res = mysqli_query($conn, $sql);
    $count = 0;

    while ($data = mysqli_fetch_assoc($res)):
      $catClass = strtolower($catMap[$data['PRODUCT_CAT']] ?? '');
      $count++;
    ?>
      <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4 product_card <?= $catClass ?> <?= $count > 4 ? 'd-none extra-card' : '' ?>">
        <div class="card h-100">
          <img src="../img/<?= $data['PRODUCT_IMG'] ?>" class="card-img-top" alt="<?= $data['PRODUCT_NAME'] ?>">
          <div class="card-body">
            <h5 class="card-title"><?= $data['PRODUCT_NAME'] ?></h5>
            <p class="card-text"><?= $data['PRODUCT_DET'] ?></p>
            <div class="row align-items-center">
              <div class="col-9"><b><?= $data['PRODUCT_PRICE'] ?>$</b></div>
            <div class="col-lg-3"><button onclick="addCart('<?php echo $data['PRODUCT_ID'] ?>','<?php echo $data['PRODUCT_NAME'] ?>','<?php echo $data['PRODUCT_IMG'] ?>','<?php echo $data['PRODUCT_PRICE'] ?>' )"><i class="fa-solid fa-cart-shopping"></i></button></div> 
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <div class="text-center mt-4">
    <button id="moreBtn" class="btn btn-warning">More >>></button>
  </div>
</div>
  
</section>
<section id="service">
  <div class="container-fluid">
    <div class="row text-center ">
      <h1 class="mb-4" >The Kind Of <span>Service</span> We Provide</h1>
      <p>We care of our pets health  till six months after you bought pets. We care pets FREE!
But Only Our CUSTOMERS.....</p>
     <a href="service.php">CLICK ME</a><span> for more informations..</span>
    </div>
  </div>
</section>

<?php
include "footer.php";
?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script>
let showCount = 4;
let currentFilter = 'all';

const filterButtons = document.querySelectorAll('.category-btn');
const allCards = document.querySelectorAll('.product_card');
const moreBtn = document.getElementById('moreBtn');

function applyFilter(filter) {
  currentFilter = filter;
  let shown = 0;

  allCards.forEach(card => {
    const match = filter === 'all' || card.classList.contains(filter);
    if (match) {
      if (shown < showCount) {
        card.classList.remove('d-none');
        card.classList.remove('extra-card');
      } else {
        card.classList.add('d-none', 'extra-card');
      }
      shown++;
    } else {
      card.classList.add('d-none');
    }
  });
}

filterButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    showCount = 4;
    applyFilter(btn.dataset.category);
  });
});

moreBtn.addEventListener('click', () => {
  const filtered = Array.from(allCards).filter(card =>
    (currentFilter === 'all' || card.classList.contains(currentFilter)) &&
    card.classList.contains('d-none')
  );

  for (let i = 0; i < 4 && i < filtered.length; i++) {
    filtered[i].classList.remove('d-none');
  }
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