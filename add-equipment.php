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


<?php include 'inc/eqp-header.php';?>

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
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    require_once 'db.php';

    $date = $_POST["date"];
    $equipmentId = $_POST["id"];
    $equipmentName = $_POST["equipment-name"];
    $type = $_POST["type"];
    $quantity = $_POST["quantity"];
    $price = $_POST["price"];

    
    $sql = "INSERT INTO equipment (date, equipment_id, equipment_name, type, quantity, total_price)
            VALUES ('$date', '$equipmentId', '$equipmentName', '$type', $quantity, $price)";

    if ($conn->query($sql) === TRUE) {
        echo '<div class="success-message">Record added successfully.</div>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

<br><br>
<div class="card">
    <h1>Add New Equipment</h1>

    <div class="form-container">
        
        <form action="add-equipment.php" method="post">

        <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" required>
            </div>
            <div class="form-group">
                <label for="id">ID</label>
                <input type="text" id="id" name="id" required>
            </div>
            <div class="form-group">
                <label for="equipment-name">Equipment Name</label>
                <input type="text" id="equipment-name" name="equipment-name" required>
            </div>
            <div class="form-group">
                <label for="type">Type</label>
                <input type="text" id="type" name="type" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" required>
            </div>
            <div class="form-group">
                <label for="price">Total Price</label>
                <input type="number" id="price" name="price" required>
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
