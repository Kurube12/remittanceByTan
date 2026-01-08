<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "db.php";

echo "<h2>User Accounts Status</h2>";

$result = $conn->query("SELECT id, name, email, password, LENGTH(password) as pass_len FROM users");

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Has Password?</th><th>Password Length</th></tr>";

while ($row = $result->fetch_assoc()) {
    $hasPass = (!empty($row['password']) && $row['pass_len'] > 10) ? '✓ Yes' : '❌ No';
    $color = (!empty($row['password']) && $row['pass_len'] > 10) ? 'green' : 'red';
    
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td style='color: $color;'>" . $hasPass . "</td>";
    echo "<td>" . $row['pass_len'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<br><h3>Fix Options:</h3>";
echo "<p><strong>Option 1:</strong> Delete all users and start fresh</p>";
echo "<form method='post'>";
echo "<button type='submit' name='delete_all' onclick=\"return confirm('Delete ALL users?')\">Delete All Users</button>";
echo "</form>";

if (isset($_POST['delete_all'])) {
    $conn->query("DELETE FROM users");
    echo "<p style='color: green;'>✓ All users deleted! Now you can sign up with a new account.</p>";
    echo "<p><a href='../signup.html'>Go to Sign Up</a></p>";
}

echo "<br><p><a href='../index.html'>Back to Login</a> | <a href='../signup.html'>Sign Up New Account</a></p>";

$conn->close();
?>

