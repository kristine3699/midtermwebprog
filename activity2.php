<?php
$item = "Ballpen";
$quantity = 10;
$price_per_item = 20;
$discount_rate = 0.10;
$amount_paid = 300;

$total = $quantity * $price_per_item;
$discount = $total * $discount_rate;
$total_after_discount = $total - $discount;
$change = $amount_paid - $total_after_discount;

echo "<br><b>KRISTINE JOY ADEDOYA</b><br>";

echo "<br>Item: <b>$item</b><br>";
echo "Quantity: <b>$quantity</b><br>";
echo "Price per item: <b>₱$price_per_item</b><br>";
echo "Total before discount: <b>₱$total</b><br>";
echo "Discount (10%): <b>₱$discount</b><br>";
echo "Total after discount: <b>₱$total_after_discount</b><br>";
echo "Amount paid: <b>₱$amount_paid</b><br>";
echo "Change: <b>₱$change</b><br>";
?>