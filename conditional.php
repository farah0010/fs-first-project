<?php
$language = "en";
$name = "Cinta🤍 .";

if ($language == "en") {
    echo "Hi, Sayang kamu ". $name;
} elseif ($language == "my") {
    echo "Hi, Selamat PAGIIIIIII " .$name ;
} else {
    echo "Unknown Language" ;
}

echo "<hr>";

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

echo "<hr>";

$status = ($age >= 18) ? "Eligible" : "Not Eligible";
echo "Voting Status: " . $status;
?>