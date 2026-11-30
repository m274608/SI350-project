<?php
session_start();

if (empty($_SESSION['admin'])) {
    echo "Login <a href='https://midn.cs.usna.edu/~m274608/SI350/project/login.html'>here</a>";
    exit;
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$file = "rentals.txt";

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

    // Preferred: tab-separated
    $parts = explode("\t", $line);

    // Fallback: whitespace-separated (e.g. "john@m 5 Gun 4 Days 2026-11-20 150 no")
    if (count($parts) < 7) {
        if (preg_match('/^(\S+)\s+(\d+)\s+(.+?)\s+(\d+\s+Days?)\s+(\d{4}-\d{2}-\d{2})\s+(\d+)\s+(\S+)$/i', $line, $m)) {
            $parts = array_slice($m, 1);
        } else {
            continue; // line doesn't match the expected format
        }
    }

    $data[] = [
        'email'      => trim($parts[0] ?? ''),
        'board_id'   => trim($parts[1] ?? ''),
        'board_name' => trim($parts[2] ?? ''),
        'duration'   => trim($parts[3] ?? ''),
        'start_date' => trim($parts[4] ?? ''),
        'price'      => trim($parts[5] ?? ''),
        'approved'   => trim($parts[6] ?? ''),
    ];
}


if (isset($_GET['row'])) {
    $id = (int)$_GET['row'];
    echo "<title>Booking Details</title>";
    if (!isset($data[$id])) {
        echo "That booking doesn't exist. <a href='?'>Back</a>";
        exit;
    }
    $r = $data[$id];
    echo "<h2>Booking Details</h2>";
    echo "<ul>";
    foreach ($r as $key => $value) {
        echo "<li><b>" . htmlspecialchars($key) . ":</b> " . htmlspecialchars($value) . "</li>";
    }
    echo "</ul>";
    echo "<a href='?'>&larr; Back to all bookings</a>";
    exit;
}



$count = count($data);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Rentals</title>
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
    <p>No bookings found.</p>
<?php else: ?>
    <p><b>All bookings, <?= $count ?> total (click a row for details)</b></p>
    <table>
        <tr>
            <th>Email</th><th>Board ID</th><th>Board Name</th><th>Duration</th>
            <th>Start Date</th><th>Price</th><th>Approved</th>
        </tr>
        <?php foreach ($data as $id => $row): ?>
            <tr class="clickable" onclick="window.location='?row=<?= $id ?>'">
                <td><a href="?row=<?= $id ?>"><?= htmlspecialchars($row['email']) ?></a></td>
                <td><?= htmlspecialchars($row['board_id']) ?></td>
                <td><?= htmlspecialchars($row['board_name']) ?></td>
                <td><?= htmlspecialchars($row['duration']) ?></td>
                <td><?= htmlspecialchars($row['start_date']) ?></td>
                <td><?= htmlspecialchars($row['price']) ?></td>
                <td><?= htmlspecialchars($row['approved']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>