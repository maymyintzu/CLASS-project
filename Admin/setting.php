<?php
session_start();
include "dbcon.php";
if (!isset($_SESSION['uid'])) {
    header("Location: ../user/login.php");
    exit();
}
$admin_id = $_SESSION['uid'];

$query = mysqli_query($conn, "SELECT * FROM customer WHERE admin_id = $admin_id");
$data = mysqli_fetch_assoc($query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $siteName = mysqli_real_escape_string($conn, $_POST['siteName']);
    $adminEmail = mysqli_real_escape_string($conn, $_POST['adminEmail']);

    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    mysqli_query($conn, "UPDATE admin SET site_name='$siteName', admin_email='$adminEmail' WHERE admin_id=$admin_id");

    if (!empty($currentPassword) && !empty($newPassword) && !empty($confirmPassword)) {
        if ($newPassword !== $confirmPassword) {
            echo "<script>alert('New password and confirm password do not match.');</script>";
        } else {
            $getPass = mysqli_query($conn, "SELECT admin_password FROM admin WHERE admin_id = $admin_id");
            $row = mysqli_fetch_assoc($getPass);
            if (password_verify($currentPassword, $row['admin_password'])) {
                $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                mysqli_query($conn, "UPDATE admin SET admin_password='$newHash' WHERE admin_id = $admin_id");
                echo "<script>alert('Password changed successfully.');</script>";
            } else {
                echo "<script>alert('Current password is incorrect.');</script>";
            }
        }
    }

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE admin_id = $admin_id");
    $data = mysqli_fetch_assoc($query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Settings</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #FFF2D9;
      font-family: 'Segoe UI', sans-serif;
    }
    .container {
      max-width: 700px;
      margin: 40px auto;
      background-color: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h3 {
      color: #746C5E;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .btn-orange {
      background-color: #EE9643;
      color: white;
      border: none;
    }
    .btn-orange:hover {
      background-color: #d5781d;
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
  <h3>Admin Settings</h3>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Site Name</label>
      <input type="text" name="siteName" class="form-control" value="<?= htmlspecialchars($data['site_name']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Admin Email</label>
      <input type="email" name="adminEmail" class="form-control" value="<?= htmlspecialchars($data['admin_email']) ?>" required>
    </div>

    <hr>
    <h5>Change Password (optional)</h5>

    <div class="mb-3">
      <label class="form-label">Current Password</label>
      <input type="password" name="currentPassword" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">New Password</label>
      <input type="password" name="newPassword" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Confirm New Password</label>
      <input type="password" name="confirmPassword" class="form-control">
    </div>

    <button type="submit" class="btn btn-orange mt-3">Save Settings</button>
  </form>
  </main>
  </div>
</div>

</body>
</html>
