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


<?php
require_once 'db.php';

if (isset($_GET['id'])) {
    $testId = $_GET['id'];

    $sql = "SELECT test_title, test_price, description FROM tests WHERE id = $testId";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $testTitle = $row['test_title'];
        $testPrice = $row['test_price'];
        $description = $row['description'];
    } else {
        echo "Test not found.";
        exit;
    }
} else {
    echo "Test ID not provided.";
    exit;
}

if (isset($_POST['update'])) {
   
    $newTestTitle = $_POST['test_title'];
    $newTestPrice = $_POST['test_price'];
    $newDescription = $_POST['description'];

   
    $updateSql = "UPDATE tests SET test_title = '$newTestTitle', test_price = $newTestPrice, description = '$newDescription' WHERE id = $testId";

    if ($conn->query($updateSql) === TRUE) {
        header("Location: all-tests.php");
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}


$conn->close();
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
<div class="card">
    <h1>Edit Test</h1>
    <div class="form-container">
    <form method="post">
    <div class="form-group">
        <label for="test_title">Test Title:</label>
        <input type="text" name="test_title" value="<?php echo $testTitle; ?>" required>
    </div>    

    <div class="form-group">
        <label for="test_price">Test Price (Rs.):</label>
        <input type="number" name="test_price" value="<?php echo $testPrice; ?>" step="0.01" required>
    </div>
    
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea name="description"><?php echo $description; ?></textarea>
    </div>
    <input type="submit" name="update" value="Update" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;">

    </form>
    </div>
    </div>
   
    <br><br>



<!--Footer/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
<?php include 'inc/footer.php';?>

<script src="./js/home.js"></script>
</body>
</html>
