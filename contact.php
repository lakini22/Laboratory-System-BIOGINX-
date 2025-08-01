
<br>
<?php include 'inc/header.php';?>
<br><br>

<?php

require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST["full-name"];
    $address = $_POST["address"];
    $email = $_POST["email"];
    $tel_no = $_POST["tel-no"];
    $message = $_POST["message"];

    // SQL query to insert data into the database
    $sql = "INSERT INTO contact_form (full_name, address, email, tel_no, message)
            VALUES ('$full_name', '$address', '$email', '$tel_no', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo '<div class="success-message">Form data submitted successfully!</div>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close the database connection
    $conn->close();
}
?>


<div class="container">
        <h2>Contact Us</h2>
        <form action="contact.php" method="post">
            <div class="form-group">
                <label for="full-name">Full Name:</label>
                <input type="text" id="full-name" name="full-name" required>
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" id="address" name="address" required>
            </div>

            <div class="form-group">
                <label for="email">E-Mail:</label>
                <input type="text" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="tel-no">Telephone Number:</label>
                <input type="text" id="tel-no" name="tel-no" required>
            </div>

            <div class="form-group">
                <label for="message">Your Message:</label>
                <textarea id="message" name="message" style="width: 100%;" required></textarea>
            </div>
            
            <button class="button" type="submit">Send</button>
        </form><br>
        
    </div>

   
<br><br>

    
    
    <!--Footer/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
    <?php include 'inc/footer.php';?>

    
<script src="./js/home.js"></script>
</body>
</html>