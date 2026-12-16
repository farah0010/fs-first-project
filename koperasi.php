<?php
$quantity = 5;
$price = 4;
$discount = 2;
$taxRate = 0.06;

$subtotal = $quantity * $price;            // 20
$afterDiscount = $subtotal - $discount;    // 18
$tax = $afterDiscount * $taxRate;          // 1.08
$total = $afterDiscount + $tax;            // 19.08

echo "<h5>Koperasi PKT</h5>";
echo "Subtotal: RM " . number_format($subtotal, 2) . "<br>";
echo "Discount: RM " . number_format($discount, 2) . "<br>";
echo "SST (6%): RM " . number_format($tax, 2) . "<br>";
echo "<b>Total: RM " . number_format($total, 2) . "</b>";
?>