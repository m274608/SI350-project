<?php
session_start();

// Admin only (same check as your rentals page)
if (empty($_SESSION['admin'])) {
    echo "Login <a href='https://midn.cs.usna.edu/~m274608/SI350/project/login.html'>here</a>";
    exit;
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$file = "reviews.txt";

if (!file_exists($file)) {
    echo "Could not find $file";
    exit;
}

$lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$data = [];

foreach ($lines as $i => $line) {
    $line = trim($line);
    if ($line === '') continue;

    // Skip the header line
    if ($i === 0 && stripos($line, 'email') === 0) continue;

    // Tab-separated; limit of 2 keeps spaces inside the review intact
    $parts = explode("\t", $line, 2);

    // Fallback: split on the first run of whitespace
    if (count($parts) < 2) {
        $parts = preg_split('/\s+/', $line, 2);
    }

    if (count($parts) < 2) continue;   // no review text, skip

    $data[] = [
        'email'  => trim($parts[0]),
        'review' => trim($parts[1]),
    ];
}

// ---------- Details view: a row was clicked ----------
if (isset($_GET['row'])) {
    $id = (int)$_GET['row'];
    echo "<title>Review Details</title>";
    if (!isset($data[$id])) {
        echo "That review doesn't exist. <a href='?'>Back</a>";
        exit;
    }
    $r = $data[$id];
    echo "<h2>Review Details</h2>";
    echo "<p><b>Email:</b> " . htmlspecialchars($r['email']) . "</p>";
    echo "<p><b>Review:</b><br>" . nl2br(htmlspecialchars($r['review'])) . "</p>";
    echo "<a href='?'>&larr; Back to all reviews</a>";
    exit;
}

// ---------- Table view ----------
$count = count($data);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Reviews</title>
</head>
<body>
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
        <a class="nav-link" href="/~m274608/SI350/project/writereview.php">Write Reveiw/Extension</a>
      </li>
    </ul>
  </div>
</nav>



<style>
    table { border-collapse: collapse; }
    th, td { border: 1px solid #000; padding: 5px; }
    tr.clickable { cursor: pointer; }
    tr.clickable:hover { background: #e8f0fe; }
    tr.clickable a { color: inherit; text-decoration: none; }
</style>

<?php if ($count === 0): ?>
    <p>No reviews found.</p>
<?php else: ?>
    <p><b>All reviews, <?= $count ?> total (click a row for the full text)</b></p>
    <table>
        <tr><th>Email</th><th>Review</th></tr>
        <?php foreach ($data as $id => $row): ?>
            <tr class="clickable" onclick="window.location='?row=<?= $id ?>'">
                <td><a href="?row=<?= $id ?>"><?= htmlspecialchars($row['email']) ?></a></td>
                <td><?= htmlspecialchars($row['review']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>