

<?php
// PHP START SYNTAX
// PHP code goes here
?>


<?php
$txt1 = "Learn PHP";
$txt2 = "W3Schools.com"; // Variables
$x = 5.5;
$y = 4;

echo "<h2>" . $txt1 . "</h2>"; // echo display variable data
echo "Study PHP at " . $txt2 . "<br>";
echo $x + $y;
?>


<?php
echo(pi()); // returns 3.1415926535898
?>

<?php
echo(rand()); // random numbers
?>

<?php
echo(round(0.60));  // returns 1
?>

<?php
echo(sqrt(64));  // returns 8
?>

<?php
echo(abs(-6.7));  // returns 6.7
?>

<?php
echo(min(0, 150, 30, 20, -8, -200));  // returns -200
echo(max(0, 150, 30, 20, -8, -200));  // returns 150
?>


<?php
define("GREETING", "Welcome to W3Schools.com!", true);
echo greeting; // display Welcome to W3Schools.com!
?>

<?php
$x = 100;  
$y = "100";
var_dump($x === $y); // returns false because types are not equal
?> 

<?php
$x = 100;  
$y = "100";
var_dump($x === $y); // returns false because types are not equal
?> 


<?php             // IF  STATEMENT
$t = date("H");

if ($t < "10") {
  echo "Have a good morning!";
} elseif ($t < "20") {
  echo "Have a good day!";
} else {
  echo "Have a good night!";
}
?>

<?php
$favcolor = "red";

switch ($favcolor) {
  case "red":
    echo "Your favorite color is red!";
    break;
  case "blue":
    echo "Your favorite color is blue!";
    break;
  case "green":
    echo "Your favorite color is green!";
    break;
  default:
    echo "Your favorite color is neither red, blue, nor green!";
}
?>

<?php
for ($x = 0; $x <= 10; $x++) { // For Loop in PHP
  echo "The number is: $x <br>";
}
?>


<?php

$colors = array("red", "green", "blue", "yellow");// For EachLoop in PHP
foreach ($colors as $x) {
  echo "$x <br>";
}
?>




<?php
function familyName($fname, $year) {
  echo "$fname Refsnes. Born in $year <br>";
}

familyName("Hege","1975");
familyName("Stale","1978");
familyName("Kai Jim","1983");
?>


<?php
function addNumbers(int $a, int $b) {
  return $a + $b;
}
echo addNumbers(5, "5 days");
// since strict is NOT enabled "5 days" is changed to int(5), and it will return 10
?>

<?php
$cars = array("Volvo", "BMW", "Toyota"); // Array in PHP
echo "I like " . $cars[0] . ", " . $cars[1] . " and " . $cars[2] . ".";
?>

<?php
$cars = array("Volvo", "BMW", "Toyota");
echo count($cars); // Count Array Length
?>

sort() - sort arrays in ascending order
rsort() - sort arrays in descending order



<?php 
$x = 75;
$y = 25; 

function addition() {
  $GLOBALS['z'] = $GLOBALS['x'] + $GLOBALS['y']; //Global Variable 
}

addition();
echo $z;
?>

<?php
echo $_SERVER['PHP_SELF'];
echo "<br>";
echo $_SERVER['SERVER_NAME'];   //Supper Global Variable 
echo "<br>";
echo $_SERVER['HTTP_HOST'];
echo "<br>";
echo $_SERVER['HTTP_REFERER'];
echo "<br>";
echo $_SERVER['HTTP_USER_AGENT'];
echo "<br>";
echo $_SERVER['SCRIPT_NAME'];
?>

d - Represents the day of the month (01 to 31)
m - Represents a month (01 to 12)
Y - Represents a year (in four digits)
l (lowercase 'L') - Represents the day of the week


<?php
echo "Today is " . date("Y/m/d") . "<br>";
echo "Today is " . date("Y.m.d") . "<br>";
echo "Today is " . date("Y-m-d") . "<br>";
echo "Today is " . date("l");
?>

