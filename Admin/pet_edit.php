<?php
include "dbcon.php";
if (isset($_GET['id'])) {
  $id = $_GET['id'];
}

// Handle form submission
if (isset($_POST['save'])) {
  $name = $_POST['pet_name'];
  $new_img = $_POST['new_img'];
  $old_img = $_POST['old_img'];
  $pet_cat = $_POST['pet_cat'];
  $pet_gender = $_POST['pet_gender'];
  $pet_price = $_POST['pet_price'];

  $img = $new_img !== '' ? $new_img : $old_img;

  $sql = "UPDATE PET SET PET_NAME='$name', PET_IMG='$img', PET_CAT='$pet_cat', PET_GENDER='$pet_gender', PET_PRICE='$pet_price' WHERE PET_ID='$id'";
  mysqli_query($conn, $sql);
  header("Location: pet.php");
  exit;
}

// Fetch pet data
$sql = "SELECT * FROM PET WHERE PET_ID='$id'";
$res = mysqli_query($conn, $sql);
$pet = mysqli_fetch_assoc($res);
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Pet</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background-color: #FFF2D9; }
    .sidebar { min-height: 100vh; background-color: #746C5E; padding-top: 20px; }
    .sidebar a { color: #fff; padding: 12px 20px; display: block; text-decoration: none; }
    .sidebar a:hover { background-color: #EE9643; }
    .topbar { background-color: #746C5E; padding: 15px; color: white; }
    h4 { font-family: 'Kavoon', serif; color: #746C5E; margin-bottom: 20px; }
    form { max-width: 600px; background: white; padding: 25px; border-radius: 15px; box-shadow: 0 0 12px rgb(0 0 0 / 0.1); }
    .table th { background-color: #EE9643; }
    button.btn-primary { background-color: #EE9643; border: none; border-radius: 20px; padding: 10px 30px; font-weight: 600; }
    button.btn-primary:hover { background-color: #d87c18; }
    @media (max-width: 768px) { .sidebar { display: none; } }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <?php include "sidenav.php"; ?>

    <main class="col-md-10 ms-sm-auto px-md-4">
      <div class="topbar d-flex justify-content-between align-items-center mb-3">
        <a href="pet.php" class="text-white"><i class="fa-solid fa-arrow-left"></i> Back</a>
        <h2 class="m-0">Edit Pet</h2>
        <span></span>
      </div>

      <form action="" method="post">
        <div class="mb-3">
          <label class="form-label">Pet ID</label>
          <input type="number" value="<?php echo $pet['PET_ID']; ?>" class="form-control" name="id" readonly />
        </div>

        <div class="mb-3">
          <label class="form-label">Pet Name</label>
          <input type="text" value="<?php echo $pet['PET_NAME']; ?>" class="form-control" name="pet_name" required />
        </div>

        <div class="mb-3">
          <label class="form-label">Image</label>
          <input type="file" name="new_img" class="form-control">
          <input type="hidden" name="old_img" value="<?php echo $pet['PET_IMG']; ?>">
          <br>
          <?php if ($pet['PET_IMG']): ?>
            <img src="../img/<?php echo $pet['PET_IMG']; ?>" width="100" />
          <?php endif; ?>
        </div>

        <div class="mb-3">
          <label class="form-label">Category</label>
          <select class="form-select" name="pet_cat" required>
            <option disabled>Select Category</option>
            <?php
            $cat_sql = "SELECT * FROM PET_CAT";
            $cat_result = mysqli_query($conn, $cat_sql);
            while ($cat = mysqli_fetch_assoc($cat_result)) {
              $selected = ($pet['PET_CAT'] == $cat['PET_CATID']) ? "selected" : "";
              echo "<option value='{$cat['PET_CATID']}' $selected>{$cat['PETCAT_NAME']}</option>";
            }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Gender</label>
          <input type="text" value="<?php echo $pet['PET_GENDER']; ?>" class="form-control" name="pet_gender" required />
        </div>

        <div class="mb-3">
          <label class="form-label">Price</label>
          <input type="number" value="<?php echo $pet['PET_PRICE']; ?>" class="form-control" name="pet_price" required />
        </div>

        <button type="submit" class="btn btn-primary" name="save">Save</button>
      </form>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
