<link rel="stylesheet" href="includes/style.css">
<div class="login-container">
<form class="login-form">
<button type="button" onclick="window.location.href='dashboard.php'">Back</button>
		
<?php
// delete_booking.php
$page_title = 'Delete a Booking';
include('includes/header.html');

echo '<h1>Delete a Booking</h1>';

// Check for valid booking ID via GET or POST
if ((isset($_GET['id'])) && (is_numeric($_GET['id']))) {
    $id = $_GET['id'];
} elseif ((isset($_POST['id'])) && (is_numeric($_POST['id']))) {
    $id = $_POST['id'];
} else {
    echo '<p class="error">This page has been accessed in error.</p>';
    include('includes/footer.html');
    exit();
}

require('mysql_connect.php');

// If form submitted
if (isset($_POST['submit'])) {

    if ($_POST['confirm'] == 'Yes') {

        $q = "DELETE FROM gymbooking WHERE booking_id = $id LIMIT 1";
        $r = mysqli_query($dbc, $q);

        if (mysqli_affected_rows($dbc) == 1) {
            echo '<p>The booking has been deleted.</p>';
        } else {
            echo '<p class="error">The booking could not be deleted due to a system error.</p>';
        }

    } else {
        echo '<p>The booking has NOT been deleted.</p>';
    }

} else {
    // Get booking details to confirm deletion
    $q = "SELECT start_date, work_routine, exercise_type FROM gymbooking WHERE booking_id = $id";
    $r = mysqli_query($dbc, $q);

    if (mysqli_num_rows($r) == 1) {
        $row = mysqli_fetch_array($r, MYSQLI_ASSOC);

        echo "<h3>Are you sure you want to delete this booking?</h3>";
        echo "<p><strong>Start Date:</strong> " . htmlspecialchars($row['start_date']) . "<br>";
        echo "<strong>Work Routine:</strong> " . htmlspecialchars($row['work_routine']) . "<br>";
        echo "<strong>Exercise Type:</strong> " . htmlspecialchars($row['exercise_type']) . "</p>";

        echo '<form action="delete_booking.php" method="post">
            <input type="radio" name="confirm" value="Yes" /> Yes
            <input type="radio" name="confirm" value="No" checked="checked" /> No
            <input type="submit" name="submit" value="Submit" />
            <input type="hidden" name="id" value="' . $id . '" />
            </form>';

    } else {
        echo '<p class="error">This page has been accessed in error.</p>';
    }
}

mysqli_close($dbc);

?>

