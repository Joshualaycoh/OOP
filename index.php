<?php

declare(strict_types=1);
include("include/autoloader.inc.php")
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Calculator</title>
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <div class="container">
        <h3>Simple Calculator</h3>
        <form action="include/calc.inc.php" method="post">
            <input type="number" name="num1" placeholder="first number">
            <select name="oper">
                <option value="add">Addition</option>
                <option value="sub">Subtraction</option>
                <option value="mul">Multiplication</option>
                <option value="div">Division</option>
            </select>
            <input type="number" name="num2" placeholder="second number">
            <button type="submut">Calculate</button>
        </form>
    </div>
</body>

</html>