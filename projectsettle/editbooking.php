<link rel="stylesheet" href="includes/style.css">

<div class="login-container">
    <form class="login-form" method="POST" action="">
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
    echo "You are not authorized to edit this booking.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $start_date = $_POST["start_date"];
    $work_routine = isset($_POST["work_routine"]) ? implode(", ", $_POST["work_routine"]) : "";
    $exercise_type = $_POST["exercise_type"];

   
    $sql_update = "UPDATE gymbooking SET 
                   start_date = '$start_date',
                   work_routine = '$work_routine',
                   exercise_type = '$exercise_type'
                   WHERE booking_id = $booking_id AND customer_id = $customer_id";

    if ($conn->query($sql_update) === TRUE) {
        echo "Booking updated successfully.";
    } else {
        echo "Error updating booking: " . $conn->error;
    }
} else {
    // Load current booking data
    $row = $result_check->fetch_assoc();
    $selected_routines = explode(", ", $row['work_routine']);
}
?>

    Start Date: <input type="date" name="start_date" value="<?php echo htmlspecialchars($row['start_date']); ?>" required><br>

    <label>Workout Routine</label><br>
    <?php
    $routines = ['Push Ups', 'Squats', 'Leg Lifts', 'Jumping', 'Sit Ups'];
    foreach ($routines as $routine) {
        $checked = (isset($selected_routines) && in_array($routine, $selected_routines)) ? 'checked' : '';
        echo "<input type='checkbox' name='work_routine[]' value='$routine' $checked> $routine<br>";
    }
    ?><br>

    <label>Exercise Type:</label><br>
    <select name="exercise_type" required>
        <option value="">--Select--</option>
        <?php
        $types = ['Cardio', 'Strength', 'Flexibility', 'HIIT'];
        foreach ($types as $type) {
            $selected = ($row['exercise_type'] == $type) ? 'selected' : '';
            echo "<option value='$type' $selected>$type</option>";
        }
        ?>
    </select><br><br>

    <input type="submit" value="Update Booking">
    <button type="button" onclick="window.location.href='viewbooking.php'">Back</button>
    </form> <!-- close the form here -->

</div>
