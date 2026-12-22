<?php include('includes/header.html'); ?>
<?php include('db.php'); ?> 

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$f_name = $_POST['f_name'];
	$l_name = $_POST['l_name'];
	$username = $_POST['username'];
	$password = $_POST['password'];
	$mobilehp = $_POST['mobilehp'];
	$gym_branch = $_POST['gym_branch'];
	
	if (empty($f_name) || empty($l_name) || empty($username) || empty($password) || empty($mobilehp) || empty($gym_branch)) {
		echo "<p class='error'>Please fill in all fields.</p>";
	} else {
		// Hash the password before storing
		$hashed_password = password_hash($password, PASSWORD_DEFAULT);
		
		$sql = "INSERT INTO customer (f_name, l_name, username, password, mobilehp, gym_branch)
				VALUES ('$f_name', '$l_name', '$username', '$hashed_password', '$mobilehp', '$gym_branch')";
				
		if ($conn->query($sql) === TRUE) {
			echo "<p class='success'>Registration successful! <a href='login.php'>Click here to login</a>.</p>";
		} else {
			echo "<p class='error'>Error: " . $conn->error . "</p>";
		}	
	}	
}		
?>

<div class="login-container">
  <form class="login-form"  method="POST" action="useregister.php">
<h2>Account Register</h2>
	<label>First Name:</label>
	<input type="text" name="f_name" required>
	<br>
	
	<label>Last Name:</label>
	<input type="text" name="l_name" required>
	<br>
	
	<label>Username:</label>
	<input type="text" name="username" required>
	<br>
	
	<label>Password:</label>
	<input type="password" name="password" id="myInput" required>
	<br>
	<div style="margin-left: 105px; margin-bottom: 10px;">
       <input type="checkbox" id="showPassword" onclick="myFunction()">
       <label for="showPassword">Show Password</label>
    </div>
	
	<label>Mobile No:</label>
	<input type="text" name="mobilehp" required>
	<br>
	
	<label>Gym Branch:</label>
	<select name="gym_branch" required>
		<option value="">--Select Branch--</option>
		<option value="Rawang, Selangor">Rawang, Selangor</option>
		<option value="KLCC, Kuala Lumpur">KLCC, Kuala Lumpur</option>
		<option value="Kuala Terengganu, Terengganu">Kuala Terengganu, Terengganu</option>
		<option value="Ipoh, Perak">Ipoh, Perak</option>
		<option value="Johor Bahru, Johor">Johor Bahru, Johor</option>
	</select><br>
	
	<input type="submit" value="Register">
</form>
</div>

<script>
function myFunction() {
  var x = document.getElementById("myInput");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}
</script>


<?php include('includes/footer.html'); ?>
