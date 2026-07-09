<?php
// Program: formInput.php
// Fetching data from HTML to PHP

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];

    echo "Name: " . $name . "<br>";
    echo "Email: " . $email;
}
?>

<!DOCTYPE html>
<html>
<body>
<h3>Enter Details</h3>
<form method="post">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    <input type="submit" value="Submit">
</form>
</body>
</html>
