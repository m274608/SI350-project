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
$data = [
];

foreach ($lines as $i => $line) {
    $line = trim($line);
    if ($line === '') continue;

  
    if ($i === 0 && stripos($line, 'email') === 0) continue;

    $parts = explode("\t", $line);

 
    if (count($parts) < 7) {
        if (preg_match('/^(\S+)\s+(\d+)\s+(.+?)\s+(\d+\s+Days?)\s+(\d{4}-\d{2}-\d{2})\s+(\d+)\s+(\S+)$/i', $line, $m)) {
            $parts = array_slice($m, 1);
        } else {
            continue;
        }
    }
    if (isset($_POST['approve'])) {
    $id = (int)($_POST['row'] ?? -1);

    if (isset($data[$id])) {
        $r = $data[$id];
        $r['approved'] = trim($_POST['newStatus'] ?? 'no');

        $lines[$r['line']] =
            $r['email'] . " " . $r['board_id'] . " " . $r['board_name'] . " " .
            $r['duration'] . " " . $r['start_date'] . " " . $r['price'] . " " .
            $r['approved'];

        file_put_contents($file, implode("\n", $lines) . "\n", LOCK_EX);
    }}
if ($r['approved'] !== 'yes') {
    echo "<form method='POST'>
            <input type='hidden' name='row' value='" . $id . "'>
            Approved: <input type='text' name='newStatus' value='" . htmlspecialchars($r['approved']) . "'>
            <button type='submit' name='approve'>Save</button>
        </form>";
    header("Location: ?row=" . $id);
    exit;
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
<title>Rentals</title>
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
