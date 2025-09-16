<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "event_management";  
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name         = $_POST['name'];
$email        = $_POST['email'];
$phone        = $_POST['phone'];
$event_date   = $_POST['event_date'];
$event_address= $_POST['event_address'];
$services = isset($_POST['services']) ? implode(", ", $_POST['services']) : "";
$amount       = $_POST['totalAmount'];
$message      = $_POST['message'];
$payment_id = $_POST['payment_id'] ?? 'PENDING';


$stmt = $conn->prepare("INSERT INTO bookings 
    (name, email, phone, event_date, event_address, service, amount, message, payment_id) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssssssiss", $name, $email, $phone, $event_date, $event_address, $services, $amount, $message, $payment_id);

if ($stmt->execute()) {
    echo "✅ Booking submitted successfully!";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
