<?php
// ====== PHP + MySQL in a single file ======

// Database config
$host = "localhost";
$user = "root";      // change if needed
$pass = "";          // change if needed
$db   = "testdb";

// Connect to MySQL
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// If form submitted, insert into DB
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $sql   = "INSERT INTO users (name, email) VALUES ('$name','$email')";
    mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP + MySQL Single File Example</title>
</head>
<body>
    <h2>Add User</h2>
    <form method="post">
        Name: <input type="text" name="name" required>
        Email: <input type="email" name="email" required>
        <button type="submit">Save</button>
    </form>

    <h2>User List</h2>
    <table border="1" cellpadding="8">
        <tr><th>ID</th><th>Name</th><th>Email</th></tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM users");
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['email']."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No data</td></tr>";
        }
        ?>
    </table>
</body>
</html>
<?php mysqli_close($conn); ?>
CREATE DATABASE testdb;
USE testdb;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100)
);
$db_type = "mysql";   // or "pgsql"

