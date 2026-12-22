<?php
session_start();
$conn = new mysqli("localhost", "root", "", "gym");

if (!isset($_SESSION['customer_id'])) {
    echo "Please login first.";
    exit;
}

$customer_id = $_SESSION['customer_id'];
$sql = "SELECT * FROM gymbooking WHERE customer_id = $customer_id ORDER BY start_date DESC";
$result = $conn->query($sql);
?>

<!-- Link Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <h2 class="text-white mb-4">Your Bookings</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover bg-white">
            <thead class="table-dark">
                <tr>
                    <th>Booking ID</th>
                    <th>Start Date</th>
                    <th>Workout Routine</th>
                    <th>Exercise Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['booking_id'] . "</td>";
                    echo "<td>" . $row['start_date'] . "</td>";
                    echo "<td>" . $row['work_routine'] . "</td>";
                    echo "<td>" . $row['exercise_type'] . "</td>";
                    echo "<td>
                            <a href='editbooking.php?booking_id=" . $row['booking_id'] . "' class='btn btn-sm btn-warning'>Edit</a>
                            <a href='deletebooking.php?booking_id=" . $row['booking_id'] . "' onclick=\"return confirm('Are you sure?')\" class='btn btn-sm btn-danger'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='text-center'>No bookings found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<style>
    body {
        background-color: #7C4DFF;
    }
    h2 {
        color: white;
    }
</style> 