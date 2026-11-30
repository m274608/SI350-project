<?php
session_start();
if (empty($_SESSION['admin'])) {
    header("Location: login.html");
    exit;
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        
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
        <a class="nav-link" href="/~m274608/SI350/project/admin.php">Admin Only</a>
      </li>
              <li class="nav-item">
        <a class="nav-link" href="/~m274608/SI350/project/writereview.php">Write Reveiw/Extension</a>
      </li>
    </ul>
  </div>
</nav>

<div class="container text-center mt-5">

    <h1>Welcome to the Admin page</h1>
    <ul>
      <li>Click <a href="/~m274608/SI350/project/rentals.php">here</a> to review rentals
</li>

  <li> Click <a href="/~m274608/SI350/project/reviews.php">here</a> to look at reviews
</li>



</div>

</body>
</html>