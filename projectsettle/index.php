<?php 
# Script 3.4 - index.php
$page_title = 'Welcome to this Site!';
include('./includes/header.html');
?>

<!-- Content start -->
<div class="container mt-5">

    <!-- Header Section -->
    <div class="text-center mb-4">
        <h1 class="display-5 fw-bold text-primary">🏋️‍♂️ 3M Gym Fitness</h1>
        <p class="lead">Your Fitness Booking Companion</p>
    </div>

    <!-- Welcome Section -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="card-title">Welcome to 3M Gym Fitness! 🏋🏼‍♂️</h2>
            <p class="card-text">This system allows you to register and book fitness classes at any of our gym branches.</p>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">✅ Register and log in</li>
                <li class="list-group-item">✅ Choose from various exercise types</li>
                <li class="list-group-item">✅ Book and manage your workout routines</li>
            </ul>
        </div>
    </div>

    <!-- Branches Section -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title">Our Gym Branches 🏢</h3>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">📍 Rawang, Selangor</li>
                <li class="list-group-item">📍 KLCC, Kuala Lumpur</li>
                <li class="list-group-item">📍 Kuala Terengganu, Terengganu</li>
                <li class="list-group-item">📍 Ipoh, Perak</li>
                <li class="list-group-item">📍 Johor Bahru, Johor</li>
            </ul>
        </div>
    </div>

</div>


<?php
include('./includes/footer.html');
?>
