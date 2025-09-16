<?php
// connect to DB
$servername = "localhost";
$username = "root";   // change if needed
$password = "";       // change if you set a password
$dbname = "event_management";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// collect form data
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$date = $_POST['date'];
$address = $_POST['address'];
$services = isset($_POST['services']) ? implode(", ", $_POST['services']) : "";
$totalAmount = $_POST['totalAmount'];
$message = $_POST['message'];

// insert into DB
$sql = "INSERT INTO bookings (name, email, phone, date, address, services, total_amount, message) 
        VALUES ('$name', '$email', '$phone', '$date', '$address', '$services', '$totalAmount', '$message')";

if ($conn->query($sql) === TRUE) {
  echo "<h2>Booking Successful!</h2><p>Thank you, $name. We will contact you soon.</p>";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
