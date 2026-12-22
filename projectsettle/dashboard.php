<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Gym Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background-color: #7C4DFF;
    color: white;
  }
  .dashboard-header {
    background-color: #2e186a;
    color: white;
    padding: 1rem;
  }
  .card {
    border-radius: 15px;
  }
  .card a {
    text-decoration: none;
    color: white;
  }
  .logout-btn {
    margin-top: 2rem;
  }
</style>

</head>
<body>

  <!-- Header -->
  <div class="dashboard-header text-center">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 💪</h2>
    <p>Your role: <?php echo ucfirst($role); ?></p>
  </div>

  <!-- Main Content -->
  <div class="container mt-5">
    <div class="row justify-content-center">

      <?php if ($role == 'admin'): ?>
        <!-- Admin Cards -->
        <div class="col-md-4">
          <div class="card bg-primary text-white text-center p-4 mb-4">
            <a href="adminview.php">
              <h4> View All Bookings</h4>
            </a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card bg-danger text-white text-center p-4 mb-4">
            <a href="adminn.php">
              <h4> Delete Bookings</h4>
            </a>
          </div>
        </div>

      <?php elseif ($role == 'user'): ?>
        <!-- User Cards -->
        <div class="col-md-4">
          <div class="card bg-success text-white text-center p-4 mb-4">
            <a href="booking.php">
              <h4> Make Booking</h4>
            </a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card bg-info text-white text-center p-4 mb-4">
            <a href="viewbooking.php">
              <h4> View My Bookings</h4>
            </a>
          </div>
        </div>
      <?php endif; ?>

      <!-- Logout -->
      <div class="col-md-4 logout-btn">
        <a href="logout.php" class="btn btn-outline-dark w-100">🚪 Logout</a>
      </div>

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
