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
#discount,#category {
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


#discount .box {
  position: relative;
  background-color: #EE9643;
  width: 100%;
  max-width: 100%;
  height: 80vh;
  border-radius: 20px;
  padding: 30px 20px;
  display: flex;
  flex-direction: row;
  align-items: center;
 }

#discount .box h1 {
  font-family: "Kavoon", serif;
  color: white;
  text-align: center;
}

#discount .box button {
  margin-top: 20px;
  margin-left: 200px;
  border-radius: 20px;
  background-color: black;
  border: none;
  padding: 10px 20px;
  color: #EE9643;
  font-weight: bold;
}

#discount .box img {
  width: 100%;
  max-width: 380px;
  height: auto;
  margin-bottom: 85px;
  padding-top: 0px;
}

@media (max-width: 768px) {
  #discount .box {
    flex-direction: column;
    height: auto;
    padding: 30px 15px;
  }

  #discount .box h1 {
    font-size: 1.6rem;
  }

  #discount .box button {
    margin-top: 15px;
  }

  #discount .box img {
    margin-top: 20px;
    margin-bottom: 0;
    max-width: 300px;
  }
}
#category .btns.active {
  background-color: #EE9643;
  color: white;
}

#category .btns{
  padding-left: 20px;
  padding-right: 20px;
  margin-top: 20px;
  margin-left: 20px;
  border-radius: 10px;
  background-color: white;
  box-shadow: 5px 3px gray;
  color:#EE9643;
  border-style: none;
}
#category .btns:hover{
    background-color: #EE9643;
    color: white;
}
#category .btn{
    border-radius: 10px;
    background-color: white;
    color:#EE9643;
    box-shadow: 5px 3px gray;

}
#category .more-btn{
  display: flex;
  justify-content: end;
}
#category .more-btn button{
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
   include "nav.php";
   include "../Admin/dbcon.php";
    if(isset($_GET['id'])){
    $id =$_GET['id'];
}
$sql = "SELECT * FROM PET WHERE PET_CAT ='$id' LIMIT 10";
$res = mysqli_query($conn, $sql);

   ?>


<section id="discount">
  <div class="container">
    <div class="row">
      <div class="box"> 
        <div class="text ">
            <h1>40% Off On Cat Adaptation</h1>
            <button type="button" class="btn">Explore</button>
        </div>  
         <div class="image ">
            <img src="../img/kitty no bg.png" alt="">
         </div>
      </div>
      </div>
    </div>        
  </div>
</section>

<section id="category">
  <div class="container-fluid mt-5 ">
    <h3>Category</h3>
    <div class="row">
    <div class="col-lg-2 col-md-2 mt-3">
  <button type="button" class="btns gender-filter" data-filter="all">All</button>
</div>
<div class="col-lg-2 col-md-2 mt-3">
  <button type="button" class="btns gender-filter" data-filter="male">Male</button>
</div>
<div class="col-lg-2 col-md-2 mt-3">
  <button type="button" class="btns gender-filter" data-filter="female">Female</button>
</div>

    </div>
         <div class="row mt-5">
         <?php
            while($data=mysqli_fetch_assoc($res)){
            ?>

    <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4 pet-card" data-gender="<?php echo strtolower($data['PET_GENDER']); ?>">
  <div class="card">
    <img src="../img/<?php echo $data['PET_IMG'] ?>" class="card-img-top" alt="..." style="height:80vh;">
    <div class="card-body">
      <h5 class="card-title"><?php echo $data['PET_NAME'] ?></h5>
      <p class="card-text"><b><?php echo $data['PET_PRICE'] ?>$</b></p>
      <div class="btn_ d-flex justify-content-around">
        <a href="#" class="btn border-warning"><b><?php echo $data['PET_GENDER'] ?></b></a>
            <div class="col-lg-3"><button onclick="addCart('<?php echo $data['PET_ID'] ?>','<?php echo $data['PET_NAME'] ?>','<?php echo $data['PET_IMG'] ?>','<?php echo $data['PET_PRICE'] ?>' )"><i class="fa-solid fa-cart-shopping"></i></button></div> 

      </div>
    </div>
  </div>
</div>

          <?php } ?>
       </div>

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
    const allCards = document.querySelectorAll('.pet-card');
    const filterButtons = document.querySelectorAll('.gender-filter');
    const moreButton = document.querySelector('.more-btn button');

    let initiallyVisibleCount = 4;

    allCards.forEach((card, index) => {
      card.style.display = index < initiallyVisibleCount ? 'block' : 'none';
    });

    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        const filter = btn.getAttribute('data-filter');
        let visible = 0;

        allCards.forEach(card => {
          const gender = card.getAttribute('data-gender');

          if (filter === 'all' || gender === filter) {
            if (visible < initiallyVisibleCount) {
              card.style.display = 'block';
              visible++;
            } else {
              card.style.display = 'none';
            }
          } else {
            card.style.display = 'none';
          }
        });

        moreButton.style.display = 'inline-block';
      });
    });

    let visibleCount = initiallyVisibleCount;

moreButton.addEventListener('click', () => {
  const activeFilter = document.querySelector('.gender-filter.active')?.getAttribute('data-filter') || 'all';
  let revealed = 0;

  allCards.forEach(card => {
    const gender = card.getAttribute('data-gender');

    if ((activeFilter === 'all' || gender === activeFilter) && card.style.display === 'none' && revealed < initiallyVisibleCount) {
      card.style.display = 'block';
      revealed++;
      visibleCount++;
    }
  });

  const totalVisible = [...allCards].filter(card => card.style.display === 'block').length;
  const totalMatching = [...allCards].filter(card => (activeFilter === 'all' || card.getAttribute('data-gender') === activeFilter)).length;

  if (totalVisible >= totalMatching) {
    moreButton.style.display = 'none';
  }
});


      moreButton.style.display = 'none';
    });

    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        filterButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
      });
    });
    function addCart (pet_id,pet_name,pet_img,pet_price){
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  let existingProduct =cart.find (item=>item.pet_id=== pet_id);
  if(existingProduct){
    existingProduct.pet_qty +=1;
  }else {
    cart.push({
      pet_id:pet_id,
      pet_name:pet_name,
      pet_price : pet_price,
      pet_img : pet_img,
      pet_qty :1
    })
  }
  localStorage.setItem('cart',JSON.stringify(cart))
  alert (pet_name + ' is added to cart');
  
}

</script>

  </body>
</html>