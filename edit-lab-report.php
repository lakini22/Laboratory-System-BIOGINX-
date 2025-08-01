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
    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["id"])) {
        $reportId = $_GET["id"];

        require_once 'db.php';
        $sql = "SELECT * FROM reports WHERE id = $reportId";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
        } else {
            header("Location: lab-reports.php");
            exit();
        }

        $conn->close();
    } elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
        $reportId = $_POST["report_id"];
        $referenceNumber = $_POST["reference_number"];
        $reportTitle = $_POST["report_title"];
        $reportIssuedDate = $_POST["report_issued_date"];
        $reportInformation = $_POST["report_information"];

        require_once 'db.php';
        $sql = "UPDATE reports SET
                reference_number = '$referenceNumber',
                report_title = '$reportTitle',
                report_issued_date = '$reportIssuedDate',
                report_information = '$reportInformation'
                WHERE id = $reportId";

        if ($conn->query($sql) === TRUE) {
            header("Location: all-lab-reports.php");
            exit();
        } else {
            echo "Error updating record: " . $conn->error;
        }

        $conn->close();
    }
?>

<?php include 'inc/lab-header.php';?>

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
    <h1>Edit Lab Report</h1>

    <div class="form-container">

    <form method="post">
    <div class="form-group">
        <input type="hidden" name="report_id" value="<?php echo $row["id"]; ?>">
        <label for="reference_number">Reference Number:</label>
        <input type="text" id="reference_number" name="reference_number" value="<?php echo $row["reference_number"]; ?>">
    </div>

    <div class="form-group">
        <label for="report_title">Report Title:</label>
        <input type="text" id="report_title" name="report_title" value="<?php echo $row["report_title"]; ?>">
    </div> 
    <div class="form-group">   
        <label for="report_issued_date">Report Issued Date:</label>
        <input type="date" id="report_issued_date" name="report_issued_date" value="<?php echo $row["report_issued_date"]; ?>">
</div>
    <div class="form-group">   
        <label for="report_information">Report Information:</label>
        <textarea id="report_information" name="report_information"><?php echo $row["report_information"]; ?></textarea>
</div>  
        <button type="submit" name="update" style="padding: 10px 20px; background-color: #007bff; color: #fff; border: none; border-radius: 5px; cursor: pointer;">Update</button>
    </form>

</div>
</div>

<br><br>

<?php include 'inc/footer.php';?>

<script src="./js/home.js"></script>
</body>
</html>
