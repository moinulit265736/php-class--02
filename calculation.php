
<?php

// Receive Number
$num = $_POST['number'];

// Prime Number Check
$count = 0;

for ($i = 1; $i <= $num; $i++) {

    if ($num % $i == 0) {
        $count++;
    }

}

if ($count == 2) {
    $primeResult = "Prime Number";
} else {
    $primeResult = "Not Prime Number";
}


// Odd / Even Check
if ($num % 2 == 0) {
    $oddEvenResult = "Even Number";
} else {
    $oddEvenResult = "Odd Number";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculation Result</title>
    
</head>

<body>

    <div class="container">

        <h2>Number Checking Result</h2>

        <div class="output-box">

            <h3>Input Number: <?php echo $num; ?></h3>

            <p><?php echo $primeResult; ?></p>

            <p><?php echo $oddEvenResult; ?></p>

        </div>

        <a href="index.php">Check Another Number</a>

    </div>

</body>

</html>
