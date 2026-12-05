<?php
include 'db.php';
$id = $_GET['id'];

// Get invoice + customer
$inv = $conn->query("SELECT invoices.*, customers.name, customers.phone, customers.gstin, customers.state 
FROM invoices 
JOIN customers ON invoices.customer_id = customers.id 
WHERE invoices.id='$id'")->fetch_assoc();

// Get items
$items = $conn->query("SELECT * FROM invoice_items WHERE invoice_id='$id'");
?>

<!DOCTYPE html>
<html>
<head><title>Invoice <?php echo $inv['invoice_no']; ?></title>
<style>
body{font-family:Arial; padding:20px;}
table{width:100%; border-collapse:collapse; margin-top:15px;}
th,td{border:1px solid #000; padding:8px; text-align:left;}
h1{margin:0;}
</style>
</head>
<body>
<h1>GST INVOICE</h1>
<p><b>Invoice No:</b> <?php echo $inv['invoice_no']; ?><br>
<b>Date:</b> <?php echo $inv['invoice_date']; ?></p>

<h3>Bill To:</h3>
<p>
<b><?php echo $inv['name']; ?></b><br>
Phone: <?php echo $inv['phone']; ?><br>
GSTIN: <?php echo $inv['gstin']; ?><br>
State: <?php echo $inv['state']; ?>
</p>

<table>
<tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr>
<?php while($row = $items->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['item_name']; ?></td>
<td><?php echo $row['qty']; ?></td>
<td>Rs. <?php echo $row['price']; ?></td>
<td>Rs. <?php echo $row['qty'] * $row['price']; ?></td>
</tr>
<?php } ?>
</table>

<h3 style="text-align:right;">Grand Total: Rs. <?php echo $inv['grand_total']; ?></h3>

<br>
<button onclick="window.print()">Print / Save as PDF</button>
<br><br>
<a href="index.php">Back to Home</a>
</body>
</html>