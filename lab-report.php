<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the user is logged in and is an admin (user_id = 1)
    $isAdmin = isset($_SESSION["user_id"]) && $_SESSION["user_id"] == 1;

    // If not an admin, redirect to home page
    if (!$isAdmin) {
        header("Location: index.php");
        exit();
    }

    require_once 'db.php';

    // Get form data
    $reference_number = $_POST["ref-no"];
    $report_title = $_POST["report-title"];
    $report_issued_date = $_POST["report-date"];
    $report_information = $_POST["report-info"];

    // Prepare and execute the SQL query to insert data
    $sql = "INSERT INTO reports (reference_number, report_title, report_issued_date, report_information) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $reference_number, $report_title, $report_issued_date, $report_information);

    if ($stmt->execute()) {
        echo '<div class="success-message">Lab report added successfully.</div>';
    } else {
        echo "Error: " . $conn->error;
    }

    // Close the database connection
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
    <h1>Add New Lab Report</h1>

    <div class="form-container">
        
        <form action="lab-report.php" method="post">
            <div class="form-group">
                <label for="ref-no">Reference Number:</label>
                <input type="text" id="ref-no" name="ref-no" required>
            </div>
            <div class="form-group">
                <label for="report-title">Report Title</label>
                <input type="text" id="report-title" name="report-title" required>
            </div>
            <div class="form-group">
                <label for="report-date">Report Issued Date</label>
                <input type="date" id="report-date" name="report-date" required>
            </div>
            <div class="form-group">
                <label for="report-info">Report Information</label>
                <textarea id="report-info" name="report-info" required></textarea>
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
