<?php
$name = "Minah";
$age = 19;
$Citizen = "Malaysian";
// Comparison: ($age >= 18)
// Logical: &&
if ($age >= 18 && $Citizen == "Malaysian") {
echo "Eligible to vote.";
}else{
    echo "Not eligible";
}
?>