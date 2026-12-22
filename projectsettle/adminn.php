<?php
$conn = new mysqli("localhost", "root", "", "gym");

if ($conn->connect_error) {
    die("<p class='text-white bg-danger p-3'>Connection failed: " . $conn->connect_error . "</p>");
}
?>

<!-- Link Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<body style="background-color: #7C4DFF;">
    <div class="container mt-5">
        <h2 class="text-white mb-4">All Bookings</h2>

        <div class="table-responsive bg-white p-3 rounded shadow">
            <?php
            $result = $conn->query("
                SELECT gymbooking.booking_id, gymbooking.start_date, gymbooking.work_routine, 
                       gymbooking.exercise_type, gymbooking.customer_id, customer.gym_branch
                FROM gymbooking
                JOIN customer ON gymbooking.customer_id = customer.customer_id
                ORDER BY gymbooking.start_date DESC
            ");

            if ($result->num_rows > 0) {
                echo "<table class='table table-bordered table-striped table-hover'>
                        <thead class='table-dark'>
                            <tr>
                                <th>Booking ID</th>
                                <th>Start Date</th>
                                <th>Work Routine</th>
                                <th>Exercise Type</th>
                                <th>Customer ID</th>
                                <th>Gym Branch</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . htmlspecialchars($row['booking_id']) . "</td>
                            <td>" . htmlspecialchars($row['start_date']) . "</td>
                            <td>" . htmlspecialchars($row['work_routine']) . "</td>
                            <td>" . htmlspecialchars($row['exercise_type']) . "</td>
                            <td>" . htmlspecialchars($row['customer_id']) . "</td>
                            <td>" . htmlspecialchars($row['gym_branch']) . "</td>
                            <td>
                                <a href='delete_booking.php?id=" . $row['booking_id'] . "' 
                                    onclick=\"return confirm('Are you sure you want to delete this booking?');\" 
                                    class='btn btn-sm btn-danger'>
                                    Delete
                                </a>
                            </td>
                          </tr>";
                }

                echo "</tbody></table>";
            } else {
                echo "<p class='text-center mt-4 text-white'>No records found.</p>";
            }

            $conn->close();
            ?>
        </div>

        <div class="mt-3">
            <button type="button" class="btn btn-secondary" onclick="window.location.href='dashboard.php'">Back</button>
        </div>
    </div>
</body>
