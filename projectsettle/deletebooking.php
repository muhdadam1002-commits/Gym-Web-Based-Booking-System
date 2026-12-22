<?php
session_start();
$conn = new mysqli("localhost", "root", "", "gym");

if (!isset($_SESSION['customer_id'])) {
    echo "Please login first.";
    exit;
}

$customer_id = $_SESSION['customer_id'];

if (!isset($_GET['booking_id']) || !is_numeric($_GET['booking_id'])) {
    echo "Invalid booking ID.";
    exit;
}

$booking_id = intval($_GET['booking_id']);


$sql_check = "SELECT * FROM gymbooking WHERE booking_id = $booking_id AND customer_id = $customer_id";
$result_check = $conn->query($sql_check);

if ($result_check->num_rows != 1) {
    echo "You are not authorized to delete this booking.";
    exit;
}

// Delete booking
$sql_delete = "DELETE FROM gymbooking WHERE booking_id = $booking_id AND customer_id = $customer_id";

if ($conn->query($sql_delete) === TRUE) {
    echo "Booking deleted successfully.";
} else {
    echo "Error deleting booking: " . $conn->error;
}
?>
<br>
<a href="viewbooking.php">Back to Booking List</a>
