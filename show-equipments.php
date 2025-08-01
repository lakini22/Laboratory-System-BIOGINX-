

<?php include 'inc/header.php';?>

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
    <h1>All Equipments</h1>
    <table>
        <thead>
            <tr>
            <th>No</th>
            <th>Date</th>
            <th>ID</th>
            <th>Equipment Name</th>
            <th>Type</th>
            <th>Quantity</th>
            <th>Total Price</th>
            
            </tr>
        </thead>
        <tbody>

        <?php
            require_once 'db.php';

        

            $sql = "SELECT * FROM equipment";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $testNo = 1; 
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td data-label='No'>" . $testNo++ . "</td>";
                    echo "<td data-label='Date'>" . $row["date"] . "</td>";
                    echo "<td data-label='ID'>" . $row["equipment_id"] . "</td>";
                    echo "<td data-label='Equipment Name'>" . $row["equipment_name"] . "</td>";
                    echo "<td data-label='Type'>" . $row["type"] . "</td>";
                    echo "<td data-label='Quantity'>" . $row["quantity"] . "</td>";
                    echo "<td data-label='Total Price'>Rs. " . number_format($row["total_price"], 2) . "</td>";
                   
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No records found</td></tr>";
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
