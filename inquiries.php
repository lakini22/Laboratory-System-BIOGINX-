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

    
    $delete_sql = "DELETE FROM contact_form WHERE id = $delete_id";

    if ($conn->query($delete_sql) === TRUE) {
        echo "<script>alert('Record deleted successfully.');</script>";
    } else {
        echo "Error: " . $delete_sql . "<br>" . $conn->error;
    }
}

if (isset($_POST["mark_as_read"])) {
    $mark_read_id = $_POST["mark_read_id"];

    // Update the status to "Read"
    $update_sql = "UPDATE contact_form SET status = 'Read' WHERE id = $mark_read_id";

    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Inquiry marked as Read successfully.');</script>";
    } else {
        echo "Error: " . $update_sql . "<br>" . $conn->error;
    }
}



// Fetch data from the MySQL table
$sql = "SELECT * FROM contact_form";
$result = $conn->query($sql);
?>

<?php include 'inc/inq-header.php';?>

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


$sql = "SELECT * FROM contact_form";
$result = $conn->query($sql);
?>

<div class="card">
    <h1>All Inquiries</h1>
    <table border="1">
        <tr>
        <thead>
            <th>ID</th>
            <th>Full Name</th>
            <th>Address</th>
            <th>Email</th>
            <th>Telephone Number</th>
            <th>Message</th>
            <th>Submission Time</th>
            <th>Status</th>
            <th>Action</th>
</thead>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["full_name"] . "</td>";
                echo "<td>" . $row["address"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["tel_no"] . "</td>";
                echo "<td>" . $row["message"] . "</td>";
                echo "<td>" . $row["submission_time"] . "</td>";
                echo "<td>";
                echo "<form method='post'>";
                echo "<input type='hidden' name='mark_read_id' value='" . $row["id"] . "'>";
                
                if ($row["status"] === "Unread") {
                    echo "<button type='submit' name='mark_as_read' style='padding: 10px 20px; background-color: #007bff; color: #fff; border: none; border-radius: 5px; cursor: pointer;'>Mark as Read</button>";
                } else {
                    echo "Read";
                }
                
                echo "</form>";
                echo "</td>";
                

                echo "<td>";
                echo "<form method='post'>";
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
