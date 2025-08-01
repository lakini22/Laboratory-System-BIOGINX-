<?php

session_start();


if (isset($_SESSION["user_id"])) {
    
    header("Location: index.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    require_once 'db.php';

    $email = mysqli_real_escape_string($conn, $email);

    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            $hashed_password = $row["password"];
            $user_id = $row["id"];

            if (password_verify($password, $hashed_password)) {
                session_start();
                $_SESSION["user_id"] = $user_id;

                if ($user_id == 1) {
                    
                    header("Location: admin.php");
                    exit();
                } else {
                    
                    header("Location: all-tests.php");
                    exit();
                }
            } else {
                echo '<div class="error-message">Error: Incorrect password.</div>';
            }
        } else {
            echo '<div class="error-message">Error: Email not found.</div>';
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}



?>
<br>
<?php include 'inc/header.php';?>
<br><br>




<div class="container">
        <h2>Login</h2>
        <form action="login.php" method="post">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button class="button" type="submit">Login</button>
        </form><br>
        <div class="login-link">
            Don't have an account? <a href="signup.php">Sign Up</a>
        </div>
    </div>

   
<br><br>

    
    
    <!--Footer/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
    <?php include 'inc/footer.php';?>

    
<script src="./js/home.js"></script>
</body>
</html>