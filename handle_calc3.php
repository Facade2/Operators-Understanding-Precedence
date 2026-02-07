<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Product Cost Calulator</title>
</head>
<body>
<?php // Script 4.2 - handle_calc.php

/* This script takes values from calculator.html and 
performs total cost and monthly payment
calculations. */

ini_set('display_errors', 1);//let me learn from my mistakes
error_reporting(E_ALL); //show me all the possible problems!


//get the values from the $_POST array:
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$discount = $_POST['discount'];
$tax = $_POST['tax'];
$shipping = $_POST['shipping'];
$payments = $_POST['payments'];

//calucalte the total
$total = (($price * $quantity) + $shipping) - $discount;

//determine the tax rate
$taxrate = ($tax /100) +1;


//factor in the tax rate with the total we don't want to go to prison.
$total = $total * $taxrate;

//calucalte the monthly payments:
$monthly = $total / $payments;

//apply the proper formatting 
$total = number_format($total, 2);
$monthly = number_format($monthly, 2);

// Print out the results:
print "<p>You have selected to purchase:<br>
<span class=\"number\">$quantity</span> widget(s) at <br>
$<span class=\"number\">$price</span> price each plus a <br>
$<span class=\"number\">$shipping</span> shipping cost and a <br>
<span class=\"number\">$tax</span> percent tax rate.<br>
After your $<span class=\"number\">$discount</span> discount, the total cost is 
$<span class=\"number\">$total</span>.<br>
Divided over <span class=\"number\">$payments</span> monthly payments, that would be $<span class=\"number\">$monthly</span> each.</p>";
?>	
</body>
</html>