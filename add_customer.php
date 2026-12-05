<?php
include 'db.php';

if(isset($_POST['save'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $gstin = $_POST['gstin'];
    $state = $_POST['state'];

    $sql = "INSERT INTO customers (name, phone, gstin, state) VALUES ('$name','$phone','$gstin','$state')";
    if($conn->query($sql)){
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Add Customer</title></head>
<body>
<h2>Add Customer</h2>
<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Phone: <input type="text" name="phone" required><br><br>
    GSTIN: <input type="text" name="gstin"><br><br>
    State: <input type="text" name="state"><br><br>
    <button type="submit" name="save">Save Customer</button>
</form>
<br>
<a href="index.php">Back to Home</a>
</body>
</html>