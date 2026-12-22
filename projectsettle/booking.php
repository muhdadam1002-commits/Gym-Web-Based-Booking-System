<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "gym");
$customer_id = $_SESSION['customer_id'];  // Pakai session, bukan hardcode

// Ambil data customer
$sql = "SELECT f_name, l_name FROM customer WHERE customer_id = $customer_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $f_name = $row['f_name'];
    $l_name = $row['l_name'];
} else {
    echo "Customer not found!";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $start_date = $_POST["start_date"];
    $work_routine = isset($_POST["work_routine"]) ? implode(", ", $_POST["work_routine"]) : "";
    $exercise_type = $_POST["exercise_type"];
    $mobilehp = $_POST["mobilehp"];

    $sql_booking = "INSERT INTO gymbooking (start_date, work_routine, exercise_type, customer_id) 
                    VALUES ('$start_date', '$work_routine', '$exercise_type', $customer_id)";

    if ($conn->query($sql_booking) === TRUE) {
        echo "Booking successful for $f_name $l_name!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<div class="login-container">
    <link rel="stylesheet" href="includes/style.css">
    <form class="login-form" method="POST" action="">

        Start Date: <input type="date" name="start_date" required><br>

        <label>Workout Routine</label><br>
        <input type="checkbox" name="work_routine[]" value="Push Ups"> Push Ups<br>
        <input type="checkbox" name="work_routine[]" value="Squats"> Squats<br>
        <input type="checkbox" name="work_routine[]" value="Leg Lifts"> Leg Lifts<br>
        <input type="checkbox" name="work_routine[]" value="Jumping"> Jumping<br>
        <input type="checkbox" name="work_routine[]" value="Sit Ups"> Sit Ups<br><br>

        <label>Exercise Type:</label><br>
        <select name="exercise_type" required>
            <option value="">--Select--</option>
            <option value="Cardio">Cardio</option>
            <option value="Strength">Strength</option>
            <option value="Flexibility">Flexibility</option>
            <option value="HIIT">HIIT</option>
        </select><br>

        <label>Name:</label><br>
        <input type="text" value="<?php echo $f_name; ?>" readonly>
        <input type="text" value="<?php echo $l_name; ?>" readonly><br><br>

        <label>Mobile No:</label><br>
        <input type="text" name="mobilehp" required><br><br>

        <input type="submit" value="Book Now">
        <button type="button" onclick="window.location.href='dashboard.php'">Back</button>
    </form>
</div>
