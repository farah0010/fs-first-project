<?php
/*
Full Stack Web Development
Farah Damia Rosyada Binti Lokman

Activity : My First PHP project

*/

//This iline prints a message to the browser
    echo "Hello World";

# You can also include HTML tags inside echo  
    echo "<h1>Welcome to Full Stack Web Development Class</h1>";
    echo "<br>";
    echo "<h2>Selamat Datang</h2>";

    echo "<hr>";

    $nama = "Ali";
    $umur = 11;
    $berat = 30.5;
    $iStudent = true;

    //Display output
    echo $nama;
    echo "<br>$umur";
    echo "<br>$berat";
    echo "<br>$iStudent";

    echo "<hr>";
    
    $nama = "Ali";
    echo "<br>Name $nama"; // produces -- Name Ali
    echo '<br>Name $nama'; // produces -- Name $nama

    echo "<hr>";

    // Defining constant
    define("SITE_URL","https://pkt.mypolycc.edu.my"); //boleh ubah value
    // Using constant
    echo '<br>Thank you for visiting - ' . SITE_URL; // xleyh ubah value

    // 1. Defining a Constant (Fixed value)
    define("TAX_RATE", 0.06); // 6% Sales Tax

    // 2. Declaring Variables (Can change)
    $itemName = "Laptop";
    $price = 2500;

    // 3. Calculation
    $totalTax = $price * TAX_RATE;
    $totalPrice = $price + $totalTax;

    // 4. Output
    echo "<br>Item: " . $itemName . "<br>";
    echo "Base Price: RM " . $price . "<br>";
    echo "Total with Tax: RM " . $totalPrice;
?>
