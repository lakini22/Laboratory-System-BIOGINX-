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


if (isset($_POST["delete"])) {
    $delete_id = $_POST["delete_id"];

    
    $delete_sql = "DELETE FROM test_bookings WHERE id = $delete_id";

    if ($conn->query($delete_sql) === TRUE) {
        echo "<script>alert('Record deleted successfully.');</script>";
    } else {
        echo "Error: " . $delete_sql . "<br>" . $conn->error;
    }
}


// Fetch data from the MySQL table
$sql = "SELECT * FROM test_bookings";
$result = $conn->query($sql);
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

    table {
        width: 100%;
        border-collapse: collapse;
        padding: 10px; /* Add padding to the left and right of the table */
    }

    th, td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

 

    .action {
        text-align: center;
    }

    @media screen and (max-width: 600px) {
        table, thead, tbody, th, td, tr {
            display: block;
        }

        th {
            display: none;
        }

        tr {
            margin-bottom: 0.625em;
            box-shadow: 0 0.125em 0.125em 0 rgba(0, 0, 0, 0.05);
        }

        td {
            text-align: right;
            padding-left: 50%;
            position: relative;
        }

        td::before {
            content: attr(data-label);
            position: absolute;
            left: 0;
            width: 50%;
            padding-left: 15px;
            font-weight: bold;
        }
        
    }
</style>


<?php
require_once 'db.php';

// Select all records from test_bookings
$sql = "SELECT * FROM test_bookings";
$result = $conn->query($sql);
?>

<div class="card">
    <h1>All Test Bookings</h1>
    <table border="1">
        <tr>
            <thead>
           
                <th>Test Title</th> 
                <th>Test Price</th>
                <th>Test Time</th>
                <th>Reference Number</th>
                <th>Action</th>
            </thead>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                if ($row["id"] == 1) {
                    continue; // Skip the record with id=1
                }

                // Fetch test information based on 'test_id'
                $testId = $row["test_id"];
                $testInfoQuery = "SELECT test_title, test_price FROM tests WHERE id = $testId";
                $testInfoResult = $conn->query($testInfoQuery);
                $testInfo = $testInfoResult->fetch_assoc();

                echo "<tr>";
              
                echo "<td>" . $testInfo["test_title"] . "</td>"; // Display Test Title
                echo "<td>" . $testInfo["test_price"] . "</td>"; // Display Test Price
                echo "<td>" . $row["test_time"] . "</td>";
                echo "<td>" . $row["ref_no"] . "</td>";
                echo "<td>";
                echo "<form method='post' action=''>";
                echo "<input type='hidden' name='delete_id' value='" . $row["id"] . "'>";
                echo "<button type='submit' name='delete' style='padding: 10px 20px; background-color: #ff0000; color: #fff; border: none; border-radius: 5px; cursor: pointer;' onclick='return confirm(\"Are you sure you want to delete this record?\")'>Delete</button>";
                echo "</form>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No data found</td></tr>";
        }
        ?>
    </table>
</div>


<br><br>

<?php
// Close the database connection
$conn->close();
?>

<!--Footer/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
<?php include 'inc/footer.php';?>

<script src="./js/home.js"></script>
</body>
</html>
