<?php
$page_title = 'Register';
include('./includes/header.html');

if (isset($_POST['submitted'])) {

    require_once('mysql_connect.php');

    $errors = array();

    if (empty($_POST['username'])) {
        $errors[] = 'You forgot to enter your username.';
    } else {
        $fn = trim($_POST['username']);
    }

    if (!empty($_POST['password1'])) {
        if ($_POST['password1'] != $_POST['password2']) {
            $errors[] = 'Your password did not match the confirmed password.';
        } else {
            $p = trim($_POST['password1']);
        }
    } else {
        $errors[] = 'You forgot to enter your password.';
    }

    if (empty($errors)) {

        // Check for existing username
        $query = "SELECT administrator_id FROM administrator WHERE username='" . mysqli_real_escape_string($dbc, $fn) . "'";
        $result = mysqli_query($dbc, $query);
        if (mysqli_num_rows($result) == 0) {

            // Insert new user using SHA1 hash for password
            $query = "INSERT INTO administrator (username, password) VALUES ('" . mysqli_real_escape_string($dbc, $fn) . "',
			SHA1('" . mysqli_real_escape_string($dbc, $p) . "'))";

            $result = mysqli_query($dbc, $query);

            if ($result) {
                echo '<div class="login-container"><h3 class="success">Registration successful! <a href="index.php">Click here to login</a>.</h3></div>';
            } else {
                echo '<h1 id="mainhead">Error:</h1>
                      <p class="error">There was a problem registering. Please try again.</p>';
            }

        } else {
            echo '<h1 id="mainhead">Error:</h1>
                  <p class="error">The username has already been registered.</p>';
        }

    } else {
        echo '<h1 id="mainhead">Error:</h1>
              <p class="error">The following error(s) occurred:<br />';
        foreach ($errors as $msg) {
            echo " - $msg<br />\n";
        }
        echo '</p><p>Please try again.</p><p><br /></p>';
    }

    mysqli_close($dbc);

}
?>

<div class="login-container">
  <form class="login-form" action="register.php" method="post">
    <h2>Register</h2>
    <input type="text" name="username" maxlength="15" placeholder="Username" value="<?php if (isset($_POST['username'])) echo htmlspecialchars($_POST['username']); ?>" required />
    <input type="password" name="password1" maxlength="20" placeholder="Password" required />
    <input type="password" name="password2" maxlength="20" placeholder="Confirm Password" required />
    <button class="btn-gym" type="submit" name="submit">Register</button>
    <input type="hidden" name="submitted" value="TRUE" />
  </form>
</div>

<?php
include('./includes/footer.html');
?>
