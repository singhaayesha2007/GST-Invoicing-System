<?php
include 'db.php';

// Get customers for dropdown
$customers = $conn->query("SELECT * FROM customers");

if(isset($_POST['save'])){
    $customer_id = $_POST['customer_id'];
    $item = $_POST['item'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];
    $gst_percent = $_POST['gst_percent'];

    $total = $qty * $price;
    $gst_amount = $total * $gst_percent / 100;
    $grand_total = $total + $gst_amount;
    $invoice_no = "INV-" . time();
    $date = date("Y-m-d");

    $sql = "INSERT INTO invoices (customer_id, invoice_no, invoice_date, grand_total) VALUES ('$customer_id','$invoice_no','$date','$grand_total')";
    
    if($conn->query($sql)){
        // Save item also if table exists
        $invoice_id = $conn->insert_id;
       $conn->query("INSERT INTO invoice_items (invoice_id, item_name, qty, price) VALUES ('$invoice_id','$item','$qty','$price')");
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Create Invoice</title></head>
<body>
<h2>Create Invoice</h2>
<form method="POST">
    Customer:
    <select name="customer_id" required>
        <option value="">Select Customer</option>
        <?php while($c = $customers->fetch_assoc()){ ?>
            <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
        <?php } ?>
    </select><br><br>

    Item: <input type="text" name="item" required><br><br>
    Qty: <input type="number" name="qty" value="1" required><br><br>
    Price: <input type="number" name="price" required><br><br>
    GST %: <input type="number" name="gst_percent" value="18" required><br><br>

    <button type="submit" name="save">Save Invoice</button>
</form>
<br>
<a href="index.php">Back to Home</a>
</body>
</html>