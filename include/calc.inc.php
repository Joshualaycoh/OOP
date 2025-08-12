<?php

declare(strict_types=1);
include("autoloader.inc.php");

$oper = $_POST['oper'];
$num1 = $_POST['num1'];
$num2 = $_POST['num2'];

$calculate = new Calc($oper, (int) $num1, (int) $num2);

try {
    echo $calculate->calculate() . "<a href=\"../index.php\">Home</a>";
} catch (TypeError $e) {
    echo "Error" . $e->getMessage();
}
