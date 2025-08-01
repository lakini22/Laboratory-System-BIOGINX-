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

<?php include 'inc/lab-header.php';?>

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

<br><br>
<div class="card">
    <h1>All Lab Reports(Edit or Delete Test)</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Reference Number</th>
                <th>Report Title</th>
                <th>Report Issued Date</th>
                <th>Report Information</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

        <?php
            require_once 'db.php';

            // Check if the delete button is clicked and an ID is provided
            if (isset($_POST['delete']) && isset($_POST['confirm'])) {
                $reportIdToDelete = $_POST['delete'];

                // SQL query to delete the record with the given ID
                $deleteSql = "DELETE FROM reports WHERE id = $reportIdToDelete";

                if ($conn->query($deleteSql) === TRUE) {
                    // Record deleted successfully
                } else {
                    echo "Error deleting record: " . $conn->error;
                }
            }

            $sql = "SELECT * FROM reports";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $testNo = 1; 
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td data-label='no'>" . $testNo++ . "</td>";
                    echo "<td data-label='ref-no'>" . $row["reference_number"] . "</td>";
                    echo "<td data-label='report-title'>" . $row["report_title"] . "</td>";
                    echo "<td data-label='report-date'>" . $row["report_issued_date"] . "</td>";
                    echo "<td data-label='report-info'>" . $row["report_information"] . "</td>";
                    echo "<td class='action'>";
                    echo "<div style='display: inline-block;'>";
                    echo "<a href='edit-lab-report.php?id=" . $row["id"] . "' style='padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 5px; margin-right: 10px;'>Edit</a>";
            
                    echo "<form method='post' onsubmit='return confirmDelete()' style='display: inline-block;'>";
                    echo "<input type='hidden' name='delete' value='" . $row["id"] . "'>";
                    echo "<input type='hidden' name='confirm' value='true'>";
                    echo "<button type='submit' style='padding: 10px 20px; background-color: #ff0000; color: #fff; border: none; border-radius: 5px; cursor: pointer;'><b>Delete</b></button>";

                    echo "</form>";
                    echo "</div>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No records found</td></tr>";
            }

            // Close the database connection
            $conn->close();
            ?>
            <script>
                function confirmDelete() {
                    return confirm("Are you sure you want to delete this record?");
                }
            </script>


        </tbody>
    </table>
</div>

<br><br>

<!--Footer/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
<?php include 'inc/footer.php';?>

<script src="./js/home.js"></script>
</body>
</html>
