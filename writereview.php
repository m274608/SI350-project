<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
if (empty($_SESSION['email'])) {
    header("Location: login.html");
    exit;}
  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $log_entry = implode("\t", [ 
      $_SESSION['email'],
      $_POST['review'] ?? '']). PHP_EOL;



  file_put_contents("reviews.txt", $log_entry, FILE_APPEND | LOCK_EX);


}
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
        <li class="nav-item">
        <a class="nav-link" href="/~m274608/SI350/project/index.html">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/~m274608/SI350/project/Surfboards.html">Surfboards</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/~m274608/SI350/project/login.html">Login</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/~m274608/SI350/project/logout.php">Logout</a>
      </li>
        <li class="nav-item">
        <a class="nav-link" href="/~m274608/SI350/project/account.php">Account</a>
      </li>
        <li class="nav-item">
        <a class="nav-link" href="/~m274608/SI350/project/contactus.html">Contact Us</a>
      </li>
        <li class="nav-item">
        <a class="nav-link" href="/~m274608/SI350/project/admin.php">Admin Page</a>
      </li>
            <li class="nav-item">
        <a class="nav-link" href="/~m274608/SI350/project/writereview.php">Admin Page</a>
      </li>
    </ul>
  </div>
</nav>
<form method="post" action="writereview.php">

<h3 class="text-center mb-4">Please leave a review or request an extension. If you want an extension include your account email and which board you want extended<br>
  <textarea name="review" rows="3" cols="25" value="<?php echo htmlspecialchars($_POST['review']); ?>"></textarea>
  <br> <input type="submit" value="Submit Form">
  <input type="reset" value="Clear Form">
  <br>
 
</form>

