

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


<?php
// PHP Document containing all essential code examples

// ========================
// BASIC SYNTAX
// ========================

// PHP opening and closing tags
<?php
// PHP code goes here
?>

// Short echo tag
<?= "Hello World" ?>

// ========================
// VARIABLES AND DATA TYPES
// ========================

// Variables
$txt = "Hello World";
$num = 123;
$float = 3.14;
$bool = true;
$null = null;

// Variable scope
$globalVar = "I'm global";

function testFunction() {
    $localVar = "I'm local";
    global $globalVar; // Access global variable
    static $staticVar = 0; // Static variable
    $staticVar++;
    echo $staticVar;
}

// Constants
define("CONSTANT_NAME", "constant value");
const NEW_CONSTANT = "new value";

// ========================
// OPERATORS
// ========================

// Arithmetic
$x = 10 + 5;  // 15
$y = 10 - 5;  // 5
$z = 10 * 5;  // 50
$w = 10 / 5;  // 2
$v = 10 % 3;  // 1
$u = 10 ** 2; // 100

// Assignment
$a = 10;
$a += 5; // $a = $a + 5

// Comparison
$b = (10 == "10");  // true (value comparison)
$c = (10 === "10"); // false (type comparison)

// Logical
$d = true && false; // AND
$e = true || false; // OR
$f = !true;         // NOT

// ========================
// CONTROL STRUCTURES
// ========================

// If-elseif-else
$age = 25;
if ($age < 18) {
    echo "Child";
} elseif ($age < 65) {
    echo "Adult";
} else {
    echo "Senior";
}

// Switch
$day = "Monday";
switch ($day) {
    case "Monday":
        echo "Start of work week";
        break;
    case "Friday":
        echo "Weekend is coming";
        break;
    default:
        echo "Midweek day";
}

// Ternary operator
$result = ($age >= 18) ? "Adult" : "Child";

// ========================
// LOOPS
// ========================

// While loop
$i = 1;
while ($i <= 5) {
    echo $i;
    $i++;
}

// Do-while loop
$j = 1;
do {
    echo $j;
    $j++;
} while ($j <= 5);

// For loop
for ($k = 0; $k < 5; $k++) {
    echo $k;
}

// Foreach loop (arrays)
$colors = ["red", "green", "blue"];
foreach ($colors as $color) {
    echo $color;
}

// Foreach with keys
$ages = ["Peter" => 35, "Ben" => 40];
foreach ($ages as $name => $age) {
    echo "$name is $age years old";
}

// ========================
// FUNCTIONS
// ========================

// Basic function
function greet($name) {
    return "Hello $name";
}
echo greet("John");

// Default arguments
function sayHello($name = "Guest") {
    echo "Hello $name";
}

// Variable-length arguments
function sum(...$numbers) {
    return array_sum($numbers);
}
echo sum(1, 2, 3, 4);

// Anonymous functions
$greet = function($name) {
    echo "Hello $name";
};
$greet("World");

// Arrow functions
$add = fn($a, $b) => $a + $b;
echo $add(1, 2);

// ========================
// ARRAYS
// ========================

// Indexed arrays
$fruits = ["Apple", "Banana", "Orange"];
echo $fruits[1]; // Banana

// Associative arrays
$person = [
    "name" => "John",
    "age" => 30,
    "city" => "New York"
];
echo $person["name"];

// Multidimensional arrays
$cars = [
    ["Volvo", 22, 18],
    ["BMW", 15, 13],
    ["Toyota", 5, 2]
];

// Array functions
$count = count($fruits); // 3
sort($fruits);           // Sort ascending
rsort($fruits);          // Sort descending
asort($person);          // Sort associative array by values
ksort($person);          // Sort associative array by keys

// ========================
// STRING FUNCTIONS
// ========================

$str = "Hello World";

echo strlen($str);       // 11
echo str_word_count($str); // 2
echo strrev($str);       // dlroW olleH
echo strpos($str, "World"); // 6
echo str_replace("World", "PHP", $str); // Hello PHP
echo strtoupper($str);   // HELLO WORLD
echo strtolower($str);   // hello world
echo substr($str, 6, 5); // World
echo trim(" Hello ");    // Hello

// ========================
// FORM HANDLING
// ========================

/*
<form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
  Name: <input type="text" name="fname">
  <input type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['fname'];
    if (!empty($name)) {
        echo "Hello " . htmlspecialchars($name);
    }
}
?>
*/

// ========================
// FILE HANDLING
// ========================

// Read file
$fileContent = file_get_contents("example.txt");
echo $fileContent;

// Write file
file_put_contents("example.txt", "New content");

// File operations
$file = fopen("example.txt", "r");
fread($file, filesize("example.txt"));
fclose($file);

// File upload
/*
<form action="upload.php" method="post" enctype="multipart/form-data">
  Select file: <input type="file" name="fileToUpload">
  <input type="submit" value="Upload">
</form>

<?php
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);
?>
*/

// ========================
// COOKIES AND SESSIONS
// ========================

// Cookies
setcookie("user", "John Doe", time() + (86400 * 30), "/");
if(isset($_COOKIE["user"])) {
    echo "Welcome " . $_COOKIE["user"];
}
setcookie("user", "", time() - 3600); // Delete cookie

// Sessions
session_start();
$_SESSION["username"] = "JohnDoe";
echo $_SESSION["username"];
session_unset(); // Remove all session variables
session_destroy(); // Destroy the session

// ========================
// DATABASE (MySQLi)
// ========================

/*
// Connect to database
$conn = new mysqli("localhost", "username", "password", "dbname");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create table
$sql = "CREATE TABLE users (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
firstname VARCHAR(30) NOT NULL,
lastname VARCHAR(30) NOT NULL,
email VARCHAR(50)
)";
$conn->query($sql);

// Insert data
$sql = "INSERT INTO users (firstname, lastname, email)
VALUES ('John', 'Doe', 'john@example.com')";
$conn->query($sql);

// Select data
$sql = "SELECT id, firstname, lastname FROM users";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()) {
    echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"];
}

// Update data
$sql = "UPDATE users SET lastname='Smith' WHERE id=1";
$conn->query($sql);

// Delete data
$sql = "DELETE FROM users WHERE id=1";
$conn->query($sql);

$conn->close();
*/

// ========================
// OBJECT-ORIENTED PHP
// ========================

// Class and object
class Car {
    // Properties
    public $model;
    private $color;
    
    // Constructor
    public function __construct($model, $color) {
        $this->model = $model;
        $this->color = $color;
    }
    
    // Method
    public function getDetails() {
        return "Model: $this->model, Color: $this->color";
    }
}

$myCar = new Car("Toyota", "Red");
echo $myCar->getDetails();

// Inheritance
class ElectricCar extends Car {
    public $batteryLife;
    
    public function __construct($model, $color, $batteryLife) {
        parent::__construct($model, $color);
        $this->batteryLife = $batteryLife;
    }
    
    public function getDetails() {
        return parent::getDetails() . ", Battery: $this->batteryLife kWh";
    }
}

// Interface
interface Vehicle {
    public function startEngine();
}

class Motorcycle implements Vehicle {
    public function startEngine() {
        echo "Engine started";
    }
}

// Traits
trait Loggable {
    public function log($message) {
        echo "Log: $message";
    }
}

class User {
    use Loggable;
}

$user = new User();
$user->log("User created");

// ========================
// ERROR HANDLING
// ========================

// Try-catch
try {
    // Code that may throw an exception
    if (1 !== "1") {
        throw new Exception("Type mismatch");
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
} finally {
    echo "This always runs";
}

// Custom exception
class CustomException extends Exception {
    public function errorMessage() {
        return "Custom error: " . $this->getMessage();
    }
}

try {
    throw new CustomException("Something went wrong");
} catch (CustomException $e) {
    echo $e->errorMessage();
}

// ========================
// DATE AND TIME
// ========================

$date = new DateTime();
echo $date->format('Y-m-d H:i:s'); // Current date and time

// Date functions
echo date('Y-m-d');           // 2023-05-15
echo date('H:i:s');           // 14:30:45
echo date('l jS \of F Y');    // Monday 15th of May 2023

// Date manipulation
$date = new DateTime('2023-05-15');
$date->add(new DateInterval('P10D')); // Add 10 days
echo $date->format('Y-m-d'); // 2023-05-25

// d - Represents the day of the month (01 to 31)
// m - Represents a month (01 to 12)
// Y - Represents a year (in four digits)
// l (lowercase 'L') - Represents the day of the week

echo "Today is " . date("Y/m/d") . "<br>";
echo "Today is " . date("Y.m.d") . "<br>";
echo "Today is " . date("Y-m-d") . "<br>";
echo "Today is " . date("l");

// ========================
// TIME
// ========================

<?php
// Time Format Variables in PHP's date() function

// Basic Time Formats
echo date('H:i:s');           // 24-hour format with leading zeros (14:30:45)
echo date('h:i:s A');         // 12-hour format with AM/PM (02:30:45 PM)

// Complete list of time-related format variables:
echo date('H');               // 24-hour format of hour (00 to 23)
echo date('h');               // 12-hour format of hour (01 to 12)
echo date('G');               // 24-hour format without leading zeros (0 to 23)
echo date('g');               // 12-hour format without leading zeros (1 to 12)
echo date('i');               // Minutes with leading zeros (00 to 59)
echo date('s');               // Seconds with leading zeros (00 to 59)
echo date('u');               // Microseconds (000000 to 999999)
echo date('v');               // Milliseconds (000 to 999) - PHP 7.0+
echo date('a');               // Lowercase am or pm
echo date('A');               // Uppercase AM or PM
echo date('B');               // Swatch Internet Time (000 to 999)
echo date('e');               // Timezone identifier (UTC, GMT, Atlantic/Azores)
echo date('I');               // Daylight saving time (1 if DST, 0 otherwise)
echo date('O');               // Difference to GMT in hours (+0200)
echo date('P');               // Difference to GMT with colon (+02:00)
echo date('T');               // Timezone abbreviation (EST, MDT)
echo date('Z');               // Timezone offset in seconds (-43200 to 50400)

// Example using multiple time variables:
echo date('Y-m-d H:i:s.u P'); // 2023-05-15 14:30:45.123456 +02:00

// Common time format combinations:
echo date('g:i a');           // 2:30 pm
echo date('H:i:s');           // 14:30:45
echo date('h:i:s A');         // 02:30:45 PM
echo date('H:i:s.u');         // 14:30:45.123456
echo date('D, d M Y H:i:s T'); // Mon, 15 May 2023 14:30:45 EST
?>

// ========================
// REGULAR EXPRESSIONS
// ========================

$str = "Visit W3Schools";
$pattern = "/w3schools/i";
echo preg_match($pattern, $str); // 1 (match found)

$str = "The rain in SPAIN falls mainly on the plains.";
$pattern = "/ain/i";
echo preg_match_all($pattern, $str); // 4

$str = "Visit Microsoft!";
$pattern = "/microsoft/i";
echo preg_replace($pattern, "W3Schools", $str); // Visit W3Schools!

// ========================
// JSON
// ========================

// Encode array to JSON
$arr = ["name"=>"John", "age"=>30, "city"=>"New York"];
$json = json_encode($arr);
echo $json;

// Decode JSON to array
$json = '{"name":"John","age":30,"city":"New York"}';
$arr = json_decode($json, true);
print_r($arr);

// ========================
// CURL
// ========================

/*
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://example.com/api");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
echo $response;
*/

// ========================
// SECURITY
// ========================

// Password hashing
$password = "mypassword";
$hashed = password_hash($password, PASSWORD_DEFAULT);
if (password_verify($password, $hashed)) {
    echo "Password is valid";
}

// Input sanitization
$userInput = "<script>alert('XSS')</script>";
$cleanInput = htmlspecialchars($userInput);
echo $cleanInput; // &lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;

// Prepared statements (MySQLi)
/*
$stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $firstname, $lastname, $email);
$firstname = "John";
$lastname = "Doe";
$email = "john@example.com";
$stmt->execute();
$stmt->close();
*/

// ========================
// MISCELLANEOUS
// ========================

// Include files
include 'header.php';
require 'config.php';

// Working with directories
mkdir("new_folder");
rmdir("empty_folder");

// Get all files in directory
$files = scandir(".");
print_r($files);

// Send email
/*
$to = "recipient@example.com";
$subject = "Test email";
$message = "Hello! This is a test email.";
$headers = "From: sender@example.com";
mail($to, $subject, $message, $headers);
*/

// Command line execution
$output = shell_exec('ls -la');
echo "<pre>$output</pre>";

// Get current file info
echo __FILE__;     // Current file path
echo __DIR__;      // Current directory
echo __LINE__;     // Current line number
echo __FUNCTION__; // Current function name
echo __CLASS__;    // Current class name
echo __METHOD__;   // Current method name
echo __NAMESPACE__; // Current namespace
?>

<!-- HTML with embedded PHP -->
<!DOCTYPE html>
<html>
<body>
    <h1><?php echo "Hello World"; ?></h1>
    <p>Today is <?php echo date('Y-m-d'); ?></p>
</body>
</html>