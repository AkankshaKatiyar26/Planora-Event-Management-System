<?php
include("db_connect.php"); 

$sql = "INSERT INTO bookings (name, email, phone, event_date, event_address, service, amount, message) 
        VALUES ('Test User', 'test@example.com', '1234567890', '2025-09-01', 'Test Address', 'Catering', 5000.00, 'This is a test booking.')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Test record inserted successfully!";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>
