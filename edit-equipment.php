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

$eqpid = $eqpdate = $eqpname = $eqptype = $eqpqty = $eqpprice = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch the existing equipment data
    $sql = "SELECT * FROM equipment WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $eqpid = $row["equipment_id"];
        $eqpdate = $row["date"];
        $eqpname = $row["equipment_name"];
        $eqptype = $row["type"];
        $eqpqty = $row["quantity"];
        $eqpprice = $row["total_price"];
    } else {
        echo "Record not found.";
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
    $newDate = $_POST["date"];
    $newId = $_POST["id"];
    $newName = $_POST["equipment-name"];
    $newType = $_POST["type"];
    $newQty = $_POST["quantity"];
    $newPrice = $_POST["price"];

    // Update the equipment record in the database
    $sql = "UPDATE equipment 
            SET date = '$newDate', 
                equipment_id = '$newId', 
                equipment_name = '$newName', 
                type = '$newType', 
                quantity = $newQty, 
                total_price = $newPrice 
            WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: all-lab-equipments.php");
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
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
<div class="card">
    <h1>Edit Test</h1>
    <div class="form-container">

    <form method="post">
    <div class="form-group">
        <label for="date">Date</label>
        <input type="date" id="date" name="date" value="<?php echo $eqpdate; ?>" required>
    </div>
    <div class="form-group">
        <label for="id">ID</label>
        <input type="text" id="id" name="id" value="<?php echo $eqpid; ?>" required>
    </div>
    <div class="form-group">
        <label for="equipment-name">Equipment Name</label>
        <input type="text" id="equipment-name" name="equipment-name" value="<?php echo $eqpname; ?>" required>
    </div>
    <div class="form-group">
        <label for="type">Type</label>
        <input type="text" id="type" name="type" value="<?php echo $eqptype; ?>" required>
    </div>
    <div class="form-group">
        <label for="quantity">Quantity</label>
        <input type="number" id="quantity" name="quantity" value="<?php echo $eqpqty; ?>" required>
    </div>
    <div class="form-group">
        <label for="price">Total Price</label>
        <input type="number" id="price" name="price" value="<?php echo $eqpprice; ?>" step="0.01" required>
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
