<?php

session_start();


if (isset($_SESSION["user_id"])) {
    
    header("Location: index.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

   
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    require_once 'db.php';

    
    $check_query = "SELECT * FROM users WHERE email = '$email'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {

        echo '<div class="error-message">Error: Email already exists</div>';
    } else {
        
        $insert_query = "INSERT INTO users (email, password) VALUES ('$email', '$hashed_password')";
        if (mysqli_query($conn, $insert_query)) {
            echo '<div class="success-message">Registration successful!</div>';
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    
    mysqli_close($conn);
}


?>

<br>

<?php include 'inc/header.php';?>
<br><br>

<div class="container">
        <h2>Sign Up</h2>
        <form action="signup.php" method="post">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm-password">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm-password" required>
            </div>
            <button class="button" type="submit">Sign Up</button>
        </form><br>
        <div class="login-link">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>

   
<br><br>

    
    
    <!--Footer/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
    <?php include 'inc/footer.php';?>

    
<script src="./js/home.js"></script>
</body>
</html>