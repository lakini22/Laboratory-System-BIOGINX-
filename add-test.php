<?php
    session_start();

    // Check if the user is logged in and is an admin (user_id = 1)
    $isAdmin = isset($_SESSION["user_id"]) && $_SESSION["user_id"] == 1;

    // If not an admin, redirect to home page
    if (!$isAdmin) {
        header("Location: index.php");
        exit();
    }
?>

<?php include 'inc/test-header.php';?>

<style>
    .card {
        border: 1px solid #ccc;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        margin: 20px;
        padding: 30px;
    }

   
     .form-container {
            background-color: #fff;
            padding: 30px 0px 20px 30px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
        }

        .form-group input[type="text"],
        .form-group textarea {
            width: 30%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .form-group textarea {
            height: 100px;
        }

        .submit-button {
            background-color: #007BFF;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
        }

        .submit-button:hover {
            background-color: #0056b3;
        }

</style>

<br><br>
<?php

require_once 'db.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $testTitle = $_POST["test-title"];
    $testPrice = $_POST["test-price"];
    $description = $_POST["description"];


    $sql = "INSERT INTO tests (test_title, test_price, description) VALUES ('$testTitle', '$testPrice', '$description')";

    if ($conn->query($sql) === TRUE) {
        echo '<div class="success-message">Test data added successfully!</div>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>


<br><br>
<div class="card">
    <h1>Add New Test</h1>

    <div class="form-container">
        
        <form action="add-test.php" method="post">
            <div class="form-group">
                <label for="test-title">Test Title:</label>
                <input type="text" id="test-title" name="test-title" required>
            </div>
            <div class="form-group">
                <label for="test-price">Test Price:</label>
                <input type="number" id="test-price" name="test-price" required>
            </div>
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" required></textarea>
            </div>
            <button type="submit" class="submit-button">Submit</button>
        </form>
    </div>
</div>

<br><br>


<!--Footer/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
<?php include 'inc/footer.php';?>

<script src="./js/home.js"></script>
</body>
</html>
