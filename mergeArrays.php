<?php
// Program: mergeArrays.php
// Merge two arrays

if (isset($_POST['arr1']) && isset($_POST['arr2'])) {
    $arr1 = explode(",", $_POST['arr1']);
    $arr2 = explode(",", $_POST['arr2']);

    $merged = array_merge($arr1, $arr2);

    echo "Merged Array:<br>";
    foreach ($merged as $val) {
        echo $val . "<br>";
    }
}
?>

<form method="post">
Array 1 (comma separated): 
<input type="text" name="arr1"><br><br>

Array 2 (comma separated): 
<input type="text" name="arr2"><br><br>

<input type="submit">
</form>
