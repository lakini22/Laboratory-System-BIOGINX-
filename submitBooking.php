<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $testId = $_POST['test_type'];
    $testType = $_POST['test_time'];

    // Generate a custom reference number (you can customize the format)
    $referenceNumber = generateReferenceNumber();

    // Insert the data into the database
    $insertSql = "INSERT INTO test_bookings (test_id, test_time, ref_no, booking_time) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($insertSql);
    $stmt->bind_param("sss", $testId, $testType, $referenceNumber);

    if ($stmt->execute()) {
        // Fetch the test_id from the database
        $selectSql = "SELECT test_id FROM test_bookings WHERE ref_no = ?";
        $selectStmt = $conn->prepare($selectSql);
        $selectStmt->bind_param("s", $referenceNumber);

        if ($selectStmt->execute()) {
            $selectStmt->bind_result($testId);
            $selectStmt->fetch();
        }
        $selectStmt->close();

        // Check if $testId is available in the 'tests' SQL table
        $testInfoSql = "SELECT test_title, test_price FROM tests WHERE id = ?";
        $testInfoStmt = $conn->prepare($testInfoSql);
        $testInfoStmt->bind_param("i", $testId);

        if ($testInfoStmt->execute()) {
            $testInfoStmt->bind_result($testTitle, $testPrice);
            $testInfoStmt->fetch();
        }
        $testInfoStmt->close();

        // Handle payment processing
        if (isset($_POST['processPayment'])) {
            $cardNumber = $_POST['cardNumber'];
            $expiryDate = $_POST['expiryDate'];
            $cvv = $_POST['cvv'];

            $hashed_cardNum= password_hash($cardNumber, PASSWORD_DEFAULT);
            $hashed_expiry= password_hash($expiryDate, PASSWORD_DEFAULT);
            $hashed_ccv= password_hash($cvv, PASSWORD_DEFAULT);

            // Insert payment data into the 'payments' table
            $insertPaymentSql = "INSERT INTO payments (reference_number, card_number, expiry_date, cvv, test_price, payment_time) VALUES (?, ?, ?, ?, ?, NOW())";
            $insertPaymentStmt = $conn->prepare($insertPaymentSql);
            $insertPaymentStmt->bind_param("ssssd", $referenceNumber, $hashed_cardNum, $hashed_expiry, $hashed_ccv, $testPrice);

            if ($insertPaymentStmt->execute()) {
                header('Location: payment-complete.php');
                exit;
            } else {
                echo "Error: " . $conn->error;
            }

            $insertPaymentStmt->close();
        }
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
}

// Function to generate a custom reference number (you can customize the format)
function generateReferenceNumber() {
    $prefix = "REF"; // Customize the prefix as needed
    $randomPart = mt_rand(10000, 99999); // Generate a random number
    return $prefix . $randomPart;
}
?>

<br>

<?php include 'inc/header.php'; ?>


<br><br>

<div class="container">
        <h2 style="color:blue;">Online Payment</h2>
        <hr>
        <h3>Your Reference Number: <span style="color:red;"><?php echo $referenceNumber; ?></span></h3>

                <?php if (isset($testTitle) && isset($testPrice)) : ?>
                    <h3>Test Name: <span style="color:red;"> <?php echo $testTitle; ?> </span> </h3>
                <?php endif; ?>
<hr>
        <!-- Include your payment form -->
    <form action="" method="post">
        <label for="cardNumber">Card Number:</label>
        <input type="text" name="cardNumber" id="cardNumber" placeholder="1234 5678 9456 2142" required><br><br>

        <label for="expiryDate">Expiry Date:</label>
        <input type="text" name="expiryDate" id="expiryDate" placeholder="06/24" required><br><br>

        <label for="cvv">CVV:</label>
        <input type="text" name="cvv" id="cvv" placeholder="123" required><br>

        <input type="hidden" name="test_type" value="<?php echo $testId; ?>">
        <input type="hidden" name="test_time" value="<?php echo $testType; ?>">
        <input type="hidden" name="referenceNumber" value="<?php echo $referenceNumber; ?>">
        <input type="hidden" name="testPrice" value="<?php echo $testPrice; ?>">

        

        <?php if (isset($testTitle) && isset($testPrice)) : ?>
            <div style ="background-color:#DCDCDC; padding: 1px; margin:20px 0px 20px 0px; text-align: center;">
                    <h3>Total Price = <span style="color:red;"> Rs. <?php echo $testPrice; ?> </span> </h3>
        </div>
        <?php endif; ?>

        <button type="submit" class="button"  name="processPayment">Pay Now</button>
    </form>
    </div>
   
<br><br>

<!-- Include your footer and JavaScript -->
<?php include 'inc/footer.php'; ?>
<script src="./js/home.js"></script>
</body>
</html>
