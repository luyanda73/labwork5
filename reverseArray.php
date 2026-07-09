<?php
// Program: reverseArray.php
// Reverse array values entered by user

if (isset($_POST['numbers'])) {
    $numbers = explode(",", $_POST['numbers']);
    $reversed = array_reverse($numbers);

    echo "Reversed Array:<br>";
    foreach ($reversed as $num) {
        echo $num . "<br>";
    }
}
?>

<form method="post">
Enter numbers (comma separated): 
<input type="text" name="numbers">
<input type="submit">
</form>
