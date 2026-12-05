<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>GST Invoicing System</title>
<style>
body{font-family:Arial;background:#f4f4f4;padding:20px}
.box{background:white;padding:20px;border-radius:10px;max-width:800px;margin:auto}
input,select{width:100%;padding:10px;margin:5px 0}
button{background:#007bff;color:white;padding:10px 20px;border:none;border-radius:5px;cursor:pointer}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{border:1px solid #ddd;padding:8px;text-align:left}
th{background:#007bff;color:white}
a{color:#007bff;text-decoration:none}
</style>
</head>
<body>
<div class="box">
<h2>🧾 GST Invoicing System</h2>
<p><a href="add_customer.php"><button>Add Customer</button></a>
<a href="create_invoice.php"><button>Create Invoice</button></a></p>

<h3>All Customers</h3>
<table>
<tr><th>Name</th><th>Phone</th><th>GSTIN</th><th>State</th></tr>
<?php
$res = $conn->query("SELECT * FROM customers");
while($r = $res->fetch_assoc()){
 echo "<tr><td>{$r['name']}</td><td>{$r['phone']}</td><td>{$r['gstin']}</td><td>{$r['state']}</td></tr>";
}
?>
</table>

<h3>All Invoices</h3>
<table>
<tr><th>Invoice No</th><th>Date</th><th>Grand Total</th><th>Action</th></tr>
<?php
$res2 = $conn->query("SELECT * FROM invoices ORDER BY id DESC");
while($r = $res2->fetch_assoc()){
 echo "<tr><td>{$r['invoice_no']}</td><td>{$r['invoice_date']}</td><td>Rs. {$r['grand_total']}</td><td><a href='invoice_pdf.php?id={$r['id']}'>View / Print</a></td></tr>";
}
?>
</table>
</div>
</body>
</html>