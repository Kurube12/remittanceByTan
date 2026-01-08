<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "db.php";

echo "<h2>Database Records - Remittance Transactions</h2>";
echo "<p>All money received is recorded here:</p>";

// Show remittance records
$result = $conn->query("SELECT r.*, u.name as user_name FROM remittances r LEFT JOIN users u ON r.added_by = u.id ORDER BY r.created_at DESC");

if ($result && $result->num_rows > 0) {
    $totalIn = 0;
    echo "<table border='1' cellpadding='5' style='width: 100%; border-collapse: collapse;'>";
    echo "<tr style='background: #2ecc71; color: white;'>";
    echo "<th>ID</th><th>Customer Name</th><th>Amount</th><th>Description</th><th>Date</th><th>Added By</th><th>Created At</th>";
    echo "</tr>";
    
    while ($row = $result->fetch_assoc()) {
        $totalIn += $row['amount'];
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td style='color: green; font-weight: bold;'>+₱" . number_format($row['amount'], 2) . "</td>";
        echo "<td>" . $row['description'] . "</td>";
        echo "<td>" . $row['date'] . "</td>";
        echo "<td>" . ($row['user_name'] ?? 'Unknown') . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    
    echo "<tr style='background: #2ecc71; color: white; font-weight: bold;'>";
    echo "<td colspan='2'>TOTAL CASH IN</td>";
    echo "<td>₱" . number_format($totalIn, 2) . "</td>";
    echo "<td colspan='4'></td>";
    echo "</tr>";
    echo "</table>";
} else {
    echo "<p style='color: red;'>No remittance records in database yet!</p>";
}

echo "<br><h2>Database Records - Cash Out Transactions</h2>";
echo "<p>All money paid out is recorded here:</p>";

// Show cash out records
$result = $conn->query("SELECT c.*, u.name as user_name FROM cash_out c LEFT JOIN users u ON c.added_by = u.id ORDER BY c.created_at DESC");

if ($result && $result->num_rows > 0) {
    $totalOut = 0;
    echo "<table border='1' cellpadding='5' style='width: 100%; border-collapse: collapse;'>";
    echo "<tr style='background: #e74c3c; color: white;'>";
    echo "<th>ID</th><th>Customer Name</th><th>Amount</th><th>Description</th><th>Date</th><th>Added By</th><th>Created At</th>";
    echo "</tr>";
    
    while ($row = $result->fetch_assoc()) {
        $totalOut += $row['amount'];
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td style='color: red; font-weight: bold;'>-₱" . number_format($row['amount'], 2) . "</td>";
        echo "<td>" . $row['description'] . "</td>";
        echo "<td>" . $row['date'] . "</td>";
        echo "<td>" . ($row['user_name'] ?? 'Unknown') . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    
    echo "<tr style='background: #e74c3c; color: white; font-weight: bold;'>";
    echo "<td colspan='2'>TOTAL CASH OUT</td>";
    echo "<td>₱" . number_format($totalOut, 2) . "</td>";
    echo "<td colspan='4'></td>";
    echo "</tr>";
    echo "</table>";
} else {
    echo "<p style='color: red;'>No cash out records in database yet!</p>";
}

echo "<br><h2>Summary</h2>";
echo "<table border='1' cellpadding='10' style='font-size: 18px;'>";
echo "<tr><td>Total Cash IN (Remittance):</td><td style='color: green; font-weight: bold;'>₱" . number_format($totalIn ?? 0, 2) . "</td></tr>";
echo "<tr><td>Total Cash OUT:</td><td style='color: red; font-weight: bold;'>₱" . number_format($totalOut ?? 0, 2) . "</td></tr>";
echo "<tr style='background: #3498db; color: white; font-weight: bold;'><td>BALANCE (Cash in Hand):</td><td>₱" . number_format(($totalIn ?? 0) - ($totalOut ?? 0), 2) . "</td></tr>";
echo "</table>";

echo "<br><p><a href='../main.html'>Go to Admin Panel</a> | <a href='../user.html'>Go to Cashier Panel</a></p>";

$conn->close();
?>
