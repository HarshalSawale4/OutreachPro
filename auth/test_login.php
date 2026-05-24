<?php
// Test login script - run this in browser
include __DIR__ . '/../db.php';

echo "<h2>Login System Test</h2>";

// Test 1: Check database connection
if(isset($conn) && $conn) {
    echo "<p style='color:green'>✅ Database connected</p>";
} else {
    echo "<p style='color:red'>❌ Database connection failed</p>";
}

// Test 2: Check if users table exists
$tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if(mysqli_num_rows($tableCheck) > 0) {
    echo "<p style='color:green'>✅ Users table exists</p>";
} else {
    echo "<p style='color:red'>❌ Users table not found</p>";
}

// Test 3: List users
$users = mysqli_query($conn, "SELECT id, name, email, password FROM users LIMIT 5");
echo "<h3>Users in database:</h3>";
echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password Hash</th></tr>";
while($row = mysqli_fetch_assoc($users)) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['name']}</td>";
    echo "<td>{$row['email']}</td>";
    echo "<td>" . substr($row['password'], 0, 30) . "...</td>";
    echo "</tr>";
}
echo "</table>";

// Test 4: Test login function manually
if(isset($_GET['test_email']) && isset($_GET['test_pass'])) {
    $testEmail = $_GET['test_email'];
    $testPass = $_GET['test_pass'];
    
    $result = mysqli_query($conn, "SELECT id, name, password FROM users WHERE email = '$testEmail'");
    if(mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if(password_verify($testPass, $user['password'])) {
            echo "<p style='color:green'>✅ Login test PASSED for $testEmail</p>";
        } else {
            echo "<p style='color:red'>❌ Password verification FAILED for $testEmail</p>";
        }
    } else {
        echo "<p style='color:red'>❌ User not found: $testEmail</p>";
    }
}

echo "<hr>";
echo "<h3>Manual Login Test:</h3>";
echo "<form method='get'>";
echo "Email: <input type='email' name='test_email' required><br><br>";
echo "Password: <input type='password' name='test_pass' required><br><br>";
echo "<button type='submit'>Test Login</button>";
echo "</form>";
?>